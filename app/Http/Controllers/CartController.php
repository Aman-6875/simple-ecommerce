<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }


    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);

        $id = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $product->title,
                'price' => $product->price,
                'image_url' => $product->image_url,
                'quantity' => 1,
                'shipping_inside' => $product->shipping_inside,
                'shipping_outside' => $product->shipping_outside
            ];
        }

        session()->put('cart', $cart);

        if ($request->has('quick_order')) {
            return redirect()->route('checkout.page')->with('success', 'Proceed to checkout!');
        }

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Product removed from cart.');
    }

    public function update(Request $request, $id)
    {
        if ($id && $request->quantity) {
            $cart = session()->get('cart');
            $cart[$id]["quantity"] = $request->quantity;
            session()->put('cart', $cart);
            return redirect()->back()->with('success', 'Cart updated successfully');
        }
    }

    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty!');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'delivery_area' => 'required|in:inside,outside',
        ]);

        $deliveryArea = $request->delivery_area;
        $subtotal = 0;
        $calculatedShipping = 0;
        $minShipping = ($deliveryArea === 'inside') ? 80 : 120;

        // Calculate Subtotal and Shipping
        foreach ($cart as $id => $item) {
            $product = Product::find($id); // Fetch fresh to be safe
            if ($product) {
                $subtotal += $product->price * $item['quantity'];

                $rate = ($deliveryArea === 'inside') ? $product->shipping_inside : $product->shipping_outside;
                $calculatedShipping += $rate * $item['quantity'];
            }
        }

        // Apply minimum shipping rule
        $finalShipping = max($calculatedShipping, $minShipping);
        $total = $subtotal + $finalShipping;

        $order = DB::transaction(function () use ($request, $cart, $total, $finalShipping, $deliveryArea) {
            // Check for existing draft to convert
            $orderId = session()->get('draft_order_id');
            $order = null;
            if ($orderId) {
                $order = Order::find($orderId);
            }

            if (!$order) {
                $order = new Order();
            }

            $order->customer_name = $request->customer_name;
            $order->customer_phone = $request->customer_phone;
            $order->customer_email = $request->customer_email;
            $order->customer_address = $request->customer_address;
            $order->total = $total;
            $order->status = 'pending'; // Convert to pending
            $order->shipping_cost = $finalShipping;
            $order->delivery_area = $deliveryArea;
            $order->save();

            // Sync items (clear old drafts items if any)
            $order->items()->delete();
            foreach ($cart as $id => $item) {
                // Ensure price consistency one last time
                $product = Product::find($id);
                if ($product) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $id,
                        'quantity' => $item['quantity'],
                        'unit_price' => $product->price,
                    ]);
                }
            }

            return $order;
        });

        session()->forget('cart');
        session()->forget('draft_order_id'); // Clear draft session

        return redirect()->route('checkout.success', $order->id);
    }
    public function saveDraft(Request $request)
    {
        $request->validate([
            'customer_phone' => 'nullable|string',
            'customer_name' => 'nullable|string',
            'customer_address' => 'nullable|string',
            'delivery_area' => 'nullable|in:inside,outside',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['message' => 'Cart empty'], 400);
        }

        // Calculate totals
        $subtotal = 0;
        $calculatedShipping = 0;
        $deliveryArea = $request->input('delivery_area', 'inside'); // Default to inside if not set
        $minShipping = ($deliveryArea === 'inside') ? 80 : 120;

        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $subtotal += $product->price * $item['quantity'];
                $rate = ($deliveryArea === 'inside') ? $product->shipping_inside : $product->shipping_outside;
                $calculatedShipping += $rate * $item['quantity'];
            }
        }

        $finalShipping = max($calculatedShipping, $minShipping);
        $total = $subtotal + $finalShipping;

        // Check if we already have a draft order in session
        $orderId = session()->get('draft_order_id');
        $order = null;

        if ($orderId) {
            $order = Order::find($orderId);
        }

        if (!$order) {
            $order = new Order();
            $order->status = 'incomplete'; // Set initial status
        }

        // Update fields
        $order->customer_phone = $request->customer_phone;
        $order->customer_name = $request->customer_name;
        $order->customer_address = $request->customer_address;
        $order->customer_email = $request->customer_email;
        $order->delivery_area = $deliveryArea;
        $order->shipping_cost = $finalShipping;
        $order->total = $total;
        $order->save();

        session()->put('draft_order_id', $order->id);

        // Sync items
        $order->items()->delete(); // Simple re-sync
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);
            }
        }

        return response()->json(['status' => 'success', 'order_id' => $order->id]);
    }
    public function thankYou(Order $order)
    {
        // Optional: security check if needed (e.g. check session flash or simple ID obfuscation logic if required)
        return view('cart.thank-you', compact('order'));
    }

    public function downloadInvoice(Order $order)
    {
        // Reusing the admin invoice view for public access
        return view('admin.orders.invoice', compact('order'));
    }
}
