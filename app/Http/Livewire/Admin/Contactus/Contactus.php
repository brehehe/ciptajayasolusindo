<?php

namespace App\Http\Livewire\Admin\Contactus;

use Livewire\Component;
use App\Models\Contactus as ModelsContactus;
use File;

class Contactus extends Component
{
    public function delete($id)
    {
        $data = ModelsContactus::find($id);
        $data->delete();
        // Detailmenu::where('menu_id', $id)->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Berhasil Menghapus !",
        ]);
    }

    public function render()
    {
        return view('livewire.admin.contactus.contactus',
        [
            'crud' => ModelsContactus::get(),
        ])
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
