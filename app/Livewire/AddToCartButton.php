<?php

namespace App\Livewire;

use Livewire\Component;

class AddToCartButton extends Component
{
    public $productId;
    public $style = '';
    public $class = 'btn-outline';
    public $text = 'Add to Cart';
    public $icon = 'fas fa-shopping-bag';
    public $wFull = false;

    public function addToCart()
    {
        $product = \App\Models\Product::find($this->productId);
        if (!$product)
            return;

        $cart = \Illuminate\Support\Facades\Session::get('cart', []);

        if (isset($cart[$this->productId])) {
            $cart[$this->productId]['quantity']++;
        } else {
            $cart[$this->productId] = [
                "name" => $product->title,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image_url,
                "shipping_inside" => $product->shipping_inside,
                "shipping_outside" => $product->shipping_outside
            ];
        }

        \Illuminate\Support\Facades\Session::put('cart', $cart);

        // Notify other components
        $this->dispatch('cart-updated')->to(CartDrawer::class);
        $this->dispatch('cart-updated')->to(HeaderCart::class);
        $this->dispatch('cart-updated')->to(CheckoutComponent::class);
        $this->dispatch('open-cart')->to(CartDrawer::class);
        $this->dispatch('open-cart-drawer');
        $this->dispatch('notify', ['message' => 'Product added to cart!']);
    }

    public function render()
    {
        return view('livewire.add-to-cart-button');
    }
}
