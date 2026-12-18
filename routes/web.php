<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['namespace' => 'App\Http\Livewire\Auth'], function(){

    // Daftar
    // Route::get('/register', \Register::class);

    // Login
    Route::get('/login', \Login::class)->name('login');

});

Route::group(['middleware' => 'auth', 'namespace' => 'App\Http\Livewire\Admin'], function () {

    // Halaman Utama
    Route::get('/admin', \Admin\Admin::class);
    Route::get('/admin/kategori', \Kategori\Kategori::class);
    Route::get('/admin/kategori_produk/{type}', \KategoriProduk\KategoriProduk::class);
    Route::get('/admin/contact_us', \Contactus\Contactus::class);
    Route::get('/admin/configuration', \Configuration\Configuration::class);
    Route::get('/admin/sosialmedia', \Socialmedia\Socialmedia::class);

});

Route::group(['namespace' => 'App\Http\Livewire\Main'], function () {

    // Halaman Utama
    Route::get('/', \Main\Index::class);
    Route::get('/produk/{type}', \Kategori\Kategori::class);
    Route::get('/contact_us', \Contactus\Contactus::class);
    Route::get('/about_us', \Aboutus\Aboutus::class);

});
