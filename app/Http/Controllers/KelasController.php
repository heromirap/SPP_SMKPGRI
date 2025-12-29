<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function showDaftarForm()
    {
        $kelas = Kelas::all(); 
        return view('siswa.daftar', compact('kelas'));
    }
}
