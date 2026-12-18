<?php

namespace App\Http\Livewire\Main\Cncmilling4axis;

use Livewire\Component;

class Cncmilling4axis extends Component
{
    public function render()
    {
        return view('livewire.main.cncmilling4axis.cncmilling4axis')->extends('layouts.main.app')
        ->section('content');
    }
}
