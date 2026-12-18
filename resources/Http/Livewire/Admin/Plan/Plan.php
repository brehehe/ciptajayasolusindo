<?php

namespace App\Http\Livewire\Admin\Plan;

use Livewire\Component;

class Plan extends Component
{

    public $perPage = 10, $search, $application = 'Virtual Sistem Asisten', $title = 'Halaman Utama';

    public function render()
    {
        return view('livewire.admin.plan.plan')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
