<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class SearchBar extends Component
{
    public $query = '';
    public $results = [];

    public function updatedQuery()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];
            return;
        }

        $this->results = Product::where('title', 'like', '%' . $this->query . '%')
            ->where('is_active', true)
            ->take(5)
            ->get();
    }

    public function render()
    {
        return view('livewire.search-bar');
    }
}
