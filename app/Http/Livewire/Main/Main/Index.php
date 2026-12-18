<?php

namespace App\Http\Livewire\Main\Main;

use App\Models\Category;
use App\Models\CategoryProduct;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.main.main.index'
        ,
        [
            'category' => Category::get(),
            'limit' => Category::offset(0)->limit(4)->get(),
            'categoryproduct' => CategoryProduct::get(),
            'kat' => Category::get(),
        ]
        )
        ->extends('layouts.main.app')
        ->section('content');
    }
}
