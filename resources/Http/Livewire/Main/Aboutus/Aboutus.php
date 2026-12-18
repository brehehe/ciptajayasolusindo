<?php

namespace App\Http\Livewire\Main\Aboutus;

use App\Models\Configuration;
use App\Models\Social;
use Livewire\Component;

class Aboutus extends Component
{
    public function render()
    {
        return view('livewire.main.aboutus.aboutus',
        
            [
                'about' => Configuration::find(1),
                'social' => Social::get(),
            ]
        )
        ->extends('layouts.main.wirecut')
        ->section('content');
    }
}
