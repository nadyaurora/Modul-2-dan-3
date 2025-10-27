<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Warga;

class WargaController extends Controller
{
    // Tampilkan form
    public function form() 
    {
        return view('formwarga');
    }

    // Simpan data
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:warga,nik',
            'alamat' => 'required',
            'jenis_sampah' => 'required',
            'deskripsi' => 'required'
        ]);

        Warga::create($request->only(['nama','nik','alamat','jenis_sampah','deskripsi']));

        return redirect('/daftar-warga')->with('success', 'Laporan berhasil dikirim!');
    }

    // Tampilkan daftar
    public function daftar()
    {
        $data = Warga::all();
        return view('warga', ['laporan' => $data]); // view warga.blade.php menerima $laporan
    }
}
