<?php

namespace App\Http\Livewire\Main\Kategori;

use App\Models\Category;
use App\Models\CategoryProduct;
use App\Models\Social;
use Livewire\Component;
use Livewire\WithPagination;

class Kategori extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $type, $data_id, $nama_kategori, $deskripsi, $fotopreview, $kategori_caption, $categoryproduct;

    public function mount($type)
    {
        $this->type = $type;
        $get = Category::where('slug', $this->type)->first();
        if($get){
            $this->data_id = $get->id;
            $this->nama_kategori = $get->nama_kategori;
            $this->kategori_caption = $get->kategori_caption;
            $this->fotopreview = $get->foto;
            $this->deskripsi = $get->deskripsi;
        } else {
        }
    }

    public function view($id)
    {
        $this->categoryproduct = CategoryProduct::find($id);
    }

    public function close()
    {
        $this->reset('categoryproduct');
    }

    public function render()
    {
        return view('livewire.main.kategori.kategori',
            [
                'first' => CategoryProduct::where('category_id', $this->data_id)->skip(0)->take(4)->get(),
                'second' => CategoryProduct::where('category_id', $this->data_id)->skip(4)->take(4)->get(),
                'third' => CategoryProduct::where('category_id', $this->data_id)->skip(8)->take(4)->get(),
                'fourty' => CategoryProduct::where('category_id', $this->data_id)->skip(12)->take(4)->get(),
                'fivety' => CategoryProduct::where('category_id', $this->data_id)->skip(16)->take(4)->get(),
                'sixty' => CategoryProduct::where('category_id', $this->data_id)->skip(20)->take(4)->get(),
                'social' => Social::get(),
            ]
        )
        ->extends('layouts.main.wirecut')
        ->section('content');
    }
}
