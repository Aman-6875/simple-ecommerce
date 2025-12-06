<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class CartDrawer extends Component
{
    public $cart = [];
    public $total = 0;
    public $isOpen = false;

    public function mount()
    {
        $this->isOpen = false;

        // Ensure strictly closed on checkout page unless explicitly triggered
        if (request()->routeIs('checkout.page')) {
            $this->isOpen = false;
        }

        $this->refreshCart();
    }

    #[\Livewire\Attributes\On('cart-updated')]
    public function refreshCart()
    {
        $this->cart = Session::get('cart', []);
        $this->calculateTotal();
    }

    #[\Livewire\Attributes\On('open-cart')]
    public function openCart()
    {
        $this->isOpen = true;
    }

    public function closeCart()
    {
        $this->isOpen = false;
    }

    public function calculateTotal()
    {
        $this->total = 0;
        foreach ($this->cart as $id => $details) {
            $this->total += $details['price'] * $details['quantity'];
        }
    }

    public function removeFromCart($id)
    {
        if (isset($this->cart[$id])) {
            unset($this->cart[$id]);
            Session::put('cart', $this->cart);
            $this->refreshCart();
            $this->dispatchEvents();
        }
    }

    public function increment($id)
    {
        if (isset($this->cart[$id])) {
            $this->cart[$id]['quantity']++;
            Session::put('cart', $this->cart);
            $this->refreshCart();
            $this->dispatchEvents();
        }
    }

    public function decrement($id)
    {
        if (isset($this->cart[$id])) {
            if ($this->cart[$id]['quantity'] > 1) {
                $this->cart[$id]['quantity']--;
                Session::put('cart', $this->cart);
                $this->refreshCart();
            } else {
                $this->removeFromCart($id);
                return; // removeFromCart handles dispatch
            }
            $this->dispatchEvents();
        }
    }

    protected function dispatchEvents()
    {
        $this->dispatch('cart-updated')->to(HeaderCart::class);
        $this->dispatch('cart-updated')->to(CheckoutComponent::class);
    }

    public function render()
    {
        return view('livewire.cart-drawer');
    }
}
