<?php

namespace App\Http\Livewire\Main\Components;

use App\Models\Category;
use Livewire\Component;

class Portfolio extends Component
{
    public function render()
    {
        return view('livewire.main.components.portfolio',
        [
            'produk' => Category::get()
        ]
    );
    }
}
