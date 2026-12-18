<?php

namespace App\Http\Livewire\Admin\KategoriProduk;

use App\Models\Category;
use App\Models\CategoryProduct;
use Livewire\Component;
use Livewire\WithFileUploads;
use File;
use Illuminate\Support\Str;

class KategoriProduk extends Component
{
    use WithFileUploads;

    public $foto, $type, $fotopreview, $data_id, $nama_produk, $deskripsi, $category_id;

    protected $messages = [
        'nama_produk.required' => 'Harap isi Nama Kategori !',
        'deskripsi.required' => 'Harap isi Deskripsi !',
        'category_id.required' => 'Harap isi Kategori !',
        'foto.image' => 'Harus Berupa Foto',
        'foto.required' => 'Harus Berupa Foto',
    ];

    public function mount($type)
    {
        $this->type = $type;

        if (is_numeric($this->type)) {
            $kategori = CategoryProduct::find($type);

            $this->data_id = $kategori->id;
            $this->nama_produk = $kategori->nama_produk;
            $this->deskripsi = $kategori->deskripsi;
            $this->category_id = $kategori->category_id;
            $this->fotopreview = $kategori->foto;
        }
    }

    public function view($id)
    {
        $kategori = CategoryProduct::find($id);

        if ($kategori) {
            $this->data_id = $kategori->id;
            $this->nama_produk = $kategori->nama_produk;
            $this->deskripsi = $kategori->deskripsi;
            $this->category_id = $kategori->category_id;
            $this->fotopreview = $kategori->foto;
        }
    }

    public function clear()
    {
        $this->reset(['data_id', 'nama_produk','deskripsi','fotopreview','category_id','data_id']);
    }

    public function submit()
    {
        $this->validate([
            'nama_produk' => 'required',
            'deskripsi' => 'required',
            'category_id' => 'required',
            'foto' => !$this->data_id ? 'required|image' : 'nullable|image',
        ]);

        if ($this->foto) {
            $filepath = $this->foto->store('upload');
        }

        $get_old = CategoryProduct::where('id', $this->data_id)->first();

        CategoryProduct::updateOrCreate(
            [
                'id' => $this->data_id,
            ],
            [
                'foto' => $this->foto != null ? $filepath : ($get_old != null ? $get_old->foto : null),
                'nama_produk' => $this->nama_produk,
                'slug' => Str::slug($this->nama_produk),
                'category_id' => $this->category_id,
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

        $this->reset('foto','fotopreview','nama_produk','deskripsi','category_id', 'data_id');

        if ($this->type == 'tambah' || is_numeric($this->type)) {
            $this->changemount('data');
        }
    }

    public function changemount($type)
    {
        $this->mount($type);
    }

    public function delete($id)
    {
        $data = CategoryProduct::find($id);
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
        return view('livewire.admin.kategori-produk.kategori-produk',
        [
            'categoryproduct' => CategoryProduct::get(),
            'category' => Category::get()
        ]
    )
    ->extends('layouts.admin.app')
    ->section('content');
    }
}
