<?php

namespace App\Http\Livewire\Main\Contactus;

use App\Models\Contactus as ModelsContactus;
use App\Models\Social;
use Livewire\Component;

class Contactus extends Component
{
    public $first_name,$last_name, $email, $no_hp, $deskripsi, $data_id;

    public function simpan()
    {

        ModelsContactus::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'first_name' => $this->first_name,
                'last_name' => $this->last_name,
                'email' => $this->email,
                'no_hp' => $this->no_hp,
                'deskripsi' => $this->deskripsi,
            ]
        );

        session()->flash('message', 'Post successfully updated.');

        $this->reset('first_name','last_name','email','deskripsi','no_hp', 'data_id');
    }


    public function render()
    {
        return view('livewire.main.contactus.contactus',
            [
                'social' => Social::get(),

            ]
        )->extends('layouts.main.wirecut')
        ->section('content');
    }
}
