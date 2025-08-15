<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\HomeController::class, 'home']);

Route::get('/about', [\App\Http\Controllers\AboutContoller::class, 'about']);

Route::get('/artikel/berita', [\App\Http\Controllers\ArtikelController::class, 'artikel']);

Route::get('/user', function () {
    return "Halaman User | GET";
});

Route::get('/product/{id}', function ($id) {
    return "Halaman Product :" . $id;
});

Route::get('/product/{id}/item/{item}', function ($id, $item) {
    return "Halaman Product :" . $id . "Item :" . $item;
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/siswa', [\App\Http\Controllers\SiswaController::class, 'index'])->name('siswa.index');

Route::get('/siswa/create', [\App\Http\Controllers\SiswaController::class, 'create'])->name('siswa.create');

Route::post('/siswa', [\App\Http\Controllers\SiswaController::class, 'store'])->name('siswa.store');

Route::get('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'show'])->name('siswa.show');

Route::get('/siswa/{id}/edit', [\App\Http\Controllers\SiswaController::class, 'edit'])->name('siswa.edit');

Route::put('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'update'])->name('siswa.update');

Route::delete('/siswa/{id}', [\App\Http\Controllers\SiswaController::class, 'destroy'])->name('siswa.destroy');

Route::resource('/category', \App\Http\Controllers\CategoryController::class);

Route::resource('/articles', \App\Http\Controllers\ArticleController::class);

Route::resource('/buku', \App\Http\Controllers\BukuController::class);

Route::resource('/guru', \App\Http\Controllers\GuruController::class);

Route::resource('/mobil', \App\Http\Controllers\MobilController::class);

Route::resource('/suppliers', \App\Http\Controllers\SupplierController::class);

Route::resource('/products', \App\Http\Controllers\ProductController::class);

Route::resource('/customers', \App\Http\Controllers\CustomerController::class);
