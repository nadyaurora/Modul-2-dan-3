<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;


class MahasiswaController extends Controller
{
    //Tampilan form input 
    public function form() 
    {
       return view('formm');
    }

    //tampilkan daftar mahasiswa 
    public function simpan(Request $request) 
    {
      Mahasiswa::create([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'jurusan' => $request->jurusan
      ]);

      return "Data Mahasiswa Berhasil di Simpan";
    }

    //tampilkan daftar mahasiswa 
    public function daftar()
    {
        $data = Mahasiswa::all();
        return view('mahasiswa', ['mahasiswa' => $data]);
    }
}
