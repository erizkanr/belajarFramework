<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
   
    public function index()
    {
        $mahasiswa = [
            ['nama' => 'Dewi', 'nim' => '11223'],
            ['nama' => 'Eka', 'nim' => '44556'],
            ['nama' => 'Fajar', 'nim' => '77889'],
        ];

        return view('mahasiswa_controller', compact('mahasiswa'));
    }
}
