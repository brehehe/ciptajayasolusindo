<?php

namespace App\Http\Livewire\Main\Wirecut;

use Livewire\Component;

class Wirecut extends Component
{
    public function render()
    {
        return view('livewire.main.wirecut.wirecut')
        ->extends('layouts.main.wirecut')
        ->section('content');
    }
}
