<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\On;

class HeaderCart extends Component
{
    public $cartCount = 0;

    protected $listeners = ['cart-updated' => 'updateCount'];

    public function mount()
    {
        $this->updateCount();
    }

    #[On('cart-updated')]
    public function updateCount()
    {
        $this->cartCount = count(Session::get('cart', []));
    }

    public function render()
    {
        return view('livewire.header-cart');
    }
}
