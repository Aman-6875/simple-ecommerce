<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class TrackOrder extends Component
{
    public $phone;
    public $orders = [];
    public $hasSearched = false;

    public function trackOrder()
    {
        $this->validate([
            'phone' => 'required|numeric|digits_between:10,15',
        ]);

        $this->orders = Order::where('customer_phone', 'like', '%' . $this->phone . '%')
            ->where('status', '!=', 'incomplete')
            ->orderBy('id', 'desc')
            ->get();

        $this->hasSearched = true;
    }

    public function render()
    {
        return view('livewire.track-order')->layout('layouts.app');
    }
}
