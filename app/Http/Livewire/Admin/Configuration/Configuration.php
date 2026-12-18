<?php

namespace App\Http\Livewire\Admin\Configuration;

use App\Models\Configuration as ModelsConfiguration;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;

class Configuration extends Component
{
    use WithFileUploads;

    public $alamat, $no_hp, $email, $deskripsi, $nama_cv, $data_id, $foto, $fotopreview;

    public function mount()
    {
        $configuration = ModelsConfiguration::find(1);
        if ($configuration) {
            $this->data_id = $configuration->id;
        $this->alamat = $configuration->alamat;
        $this->no_hp = $configuration->no_hp;
        $this->email = $configuration->email;
        $this->deskripsi = $configuration->deskripsi;
        $this->nama_cv = $configuration->nama_cv;
        $this->fotopreview = $configuration->foto;
        }
    }

    public function submit()
    {
        $this->validate([
            'alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
            'deskripsi' => 'required',
            'nama_cv' => 'required',
            'foto' => !$this->data_id ? 'required|image' : 'nullable|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = ModelsConfiguration::where('id', $this->data_id)->first();

        ModelsConfiguration::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'alamat' => $this->alamat,
                'no_hp' => $this->no_hp,
                'email' => $this->email,
                'deskripsi' => $this->deskripsi,
                'nama_cv' => $this->nama_cv,
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $this->data_id ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Configuration Telah $message !",
        ]);

        $this->reset('foto');

    }

    public function render()
    {
        return view('livewire.admin.configuration.configuration')
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
