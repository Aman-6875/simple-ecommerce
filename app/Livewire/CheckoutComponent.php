<?php

namespace App\Livewire;

use Livewire\Component;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutComponent extends Component
{
    public $cart = [];
    public $subtotal = 0;
    public $shipping = 0;
    public $total = 0;

    // Form fields
    public $customer_name = '';
    public $customer_phone = '';
    public $customer_email = '';
    public $customer_address = '';
    public $deliveryArea = 'inside';

    protected $listeners = [
        'cart-updated' => 'refreshCart'
    ];

    public function mount()
    {
        $this->refreshCart();

        // Load draft if exists
        $orderId = Session::get('draft_order_id');
        if ($orderId) {
            $order = Order::find($orderId);
            if ($order && $order->status === 'incomplete') {
                $this->customer_name = $order->customer_name;
                $this->customer_phone = $order->customer_phone;
                $this->customer_address = $order->customer_address;
                $this->customer_email = $order->customer_email;
                $this->deliveryArea = $order->delivery_area ?? 'inside';
            }
        }
    }

    public function refreshCart()
    {
        $this->cart = Session::get('cart', []);

        if (empty($this->cart)) {
            $this->subtotal = 0;
            $this->shipping = 0;
            $this->total = 0;
            return;
        }

        $this->subtotal = 0;
        $calculatedShipping = 0;
        $minShipping = ($this->deliveryArea === 'inside') ? 80 : 120;

        foreach ($this->cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $this->subtotal += $product->price * $item['quantity'];

                $rate = ($this->deliveryArea === 'inside')
                    ? $product->shipping_inside
                    : $product->shipping_outside;

                $calculatedShipping += $rate * $item['quantity'];

                // Update cart item with fresh details
                $this->cart[$id]['price'] = $product->price;
                $this->cart[$id]['shipping_inside'] = $product->shipping_inside;
                $this->cart[$id]['shipping_outside'] = $product->shipping_outside;
            }
        }

        $this->shipping = max($calculatedShipping, $minShipping);
        $this->total = $this->subtotal + $this->shipping;
    }

    public function updatedDeliveryArea()
    {
        $this->refreshCart(); // Recalculate shipping
        $this->saveDraft();
    }

    public function updated($propertyName)
    {
        if (in_array($propertyName, ['customer_name', 'customer_phone', 'customer_address', 'customer_email'])) {
            $this->saveDraft();
        }
    }

    public function saveDraft()
    {
        if (empty($this->cart))
            return;

        // Use transaction to ensure data integrity
        $order = DB::transaction(function () {
            $orderId = Session::get('draft_order_id');
            $order = null;
            if ($orderId) {
                $order = Order::find($orderId);
            }

            if (!$order) {
                $order = new Order();
                $order->status = 'incomplete';
            }

            $order->customer_name = $this->customer_name;
            $order->customer_phone = $this->customer_phone;
            $order->customer_email = $this->customer_email;
            $order->customer_address = $this->customer_address;
            $order->delivery_area = $this->deliveryArea;
            $order->shipping_cost = $this->shipping;
            $order->total = $this->total;
            $order->save();

            // Sync items
            $order->items()->delete();
            foreach ($this->cart as $id => $item) {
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

        Session::put('draft_order_id', $order->id);
    }

    public function render()
    {
        return view('livewire.checkout-component')
            ->extends('layouts.app')
            ->section('content');
    }
}
