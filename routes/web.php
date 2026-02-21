<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User;

Route::get('/login', function () {
    return view('login');
});

Route::post('/proses-login', [User::class, 'login'])->name('login');
Route::get('/peminjam/dashboard', function () {
    return view('peminjam.dashboard');
})->name('peminjam.dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/petugas/dashboard', function () {
    return view('petugas.dashboard');
})->name('petugas.dashboard');


Route::get('/logout', [User::class, 'logout'])->name('logout');