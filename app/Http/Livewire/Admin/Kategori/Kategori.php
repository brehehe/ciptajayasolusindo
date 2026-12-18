<?php

namespace App\Http\Livewire\Admin\Kategori;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;
use Illuminate\Support\Str;

class Kategori extends Component
{
    use WithFileUploads;

    public $foto, $type, $fotopreview, $data_id, $nama_kategori, $kategori_caption, $deskripsi;

    protected $messages = [
        'nama_kategori.required' => 'Harap isi Nama Kategori !',
        'kategori_caption.required' => 'Harap isi Kategori Caption !',
        'deskripsi.required' => 'Harap isi Deskripsi !',
        'foto.image' => 'Harus Berupa Foto',
        'foto.required' => 'Harus Berupa Foto',
    ];

    public function view($id)
    {
        $kategori = Category::find($id);

        if ($kategori) {
            $this->data_id = $kategori->id;
            $this->nama_kategori = $kategori->nama_kategori;
            $this->kategori_caption = $kategori->kategori_caption;
            $this->deskripsi = $kategori->deskripsi;
            $this->fotopreview = $kategori->foto; 
        }
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_kategori', 'kategori_caption','deskripsi','fotopreview','data_id']);
    }

    public function submit()
    {
        $this->validate([
            'nama_kategori' => 'required',
            'kategori_caption' => 'required',
            'deskripsi' => 'required',
            'foto' => !$this->data_id ? 'required|image' : 'nullable|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = Category::where('id', $this->data_id)->first();

        Category::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
                'nama_kategori' => $this->nama_kategori,
                'slug' => Str::slug($this->nama_kategori),
                'kategori_caption' => $this->kategori_caption,
                'deskripsi' => $this->deskripsi,
            ]
        );

        if ($this->foto) {
            if ($get_old != null) {
                File::delete(public_path('storage/' . $get_old->foto));
            }
        }

        $message = $get_old ? 'Diperbarui' : 'Ditambahkan';

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Foto Telah $message !",
        ]);

        $this->reset('foto','fotopreview','nama_kategori','kategori_caption','deskripsi', 'data_id');
    }

    public function delete($id)
    {
        $data = Category::find($id);
        File::delete(public_path('storage/' . $data->foto));
        $data->delete();
        // Detailmenu::where('menu_id', $id)->delete();

        $this->dispatchBrowserEvent('alert', [
            'timer' => 3000,
            'type' => 'success',
            'message' => "Kategori Produk Telah Dihapus !",
        ]);
    }

    public function render()
    {
        return view('livewire.admin.kategori.kategori',
            [
                'category' => Category::get()
            ]
        )
        ->extends('layouts.admin.app')
        ->section('content');
    }
}
