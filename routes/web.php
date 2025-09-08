<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa-route', function () {
    $mahasiswa = [
        ['nama' => 'Harry Potter', 'nim' => '12345'],
        ['nama' => 'Hermione Granger', 'nim' => '67890'],
        ['nama' => 'Ron Weasley', 'nim' => '54321'],
    ];

    // kirim data ke view
    return view('mahasiswa_route', compact('mahasiswa'));
});

Route::get('/mahasiswa-controller', [MahasiswaController::class, 'index']);
