<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;

class HomeProductFeed extends Component
{
    public $perPage = 8;

    #[url]
    public $search = '';

    public function mount()
    {
        $this->search = request()->query('search', $this->search);
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product)
            return;

        $cart = Session::get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                "name" => $product->title,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image_url,
                "shipping_inside" => $product->shipping_inside,
                "shipping_outside" => $product->shipping_outside
            ];
        }

        Session::put('cart', $cart);

        // Notify other components
        $this->dispatch('cart-updated')->to(CartDrawer::class);
        $this->dispatch('cart-updated')->to(HeaderCart::class);
        $this->dispatch('cart-updated')->to(CheckoutComponent::class);
        $this->dispatch('open-cart')->to(CartDrawer::class);
        $this->dispatch('open-cart-drawer');
        $this->dispatch('notify', ['message' => 'Product added to cart!']);
    }

    public function loadMore()
    {
        $this->perPage += 4;
    }

    public function render()
    {
        $query = Product::where('is_active', true);

        if (!empty($this->search)) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        $products = $query->take($this->perPage)->get();
        $totalProducts = $query->count(); // Count filtered products

        return view('livewire.home-product-feed', [
            'products' => $products,
            'hasMore' => $products->count() < $totalProducts
        ]);
    }
}
