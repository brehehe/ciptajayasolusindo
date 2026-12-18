<?php

namespace App\Http\Livewire\Admin\Socialmedia;

use App\Models\Social;
use Livewire\Component;

class Socialmedia extends Component
{
    public $icon, $link, $data_id;

    public function view($id)
    {
        $configuration = Social::find($id);
        if ($configuration) {
            $this->data_id = $configuration->id;
            $this->icon = $configuration->icon;
            $this->link = $configuration->link;
        }
    }

    public function submit()
    {
        $this->validate([
            'icon' => 'required',
            'link' => 'required',
        ]);

        Social::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'icon' => $this->icon,
                'link' => $this->link,
            ]
        );

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Configuration Telah $message !",
        ]);

        $this->reset(['data_id', 'icon', 'link','data_id']);

    }

    public function clear()
    {
        $this->reset(['data_id', 'icon', 'link','data_id']);
    }
    
    public function delete($id)
    {
        $data = Social::find($id);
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
        return view('livewire.admin.socialmedia.socialmedia',
        [
            'social' => Social::get()
        ]
    )
    ->extends('layouts.admin.app')
    ->section('content');
    }
}
