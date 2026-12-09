<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20',
        ]);

        $mahasiswa = new Mahasiswa($data['nama'], $data['nim']);
        $mahasiswa->simpanKeSession();

        return redirect()->route('tampil');
    }

    public function tampil()
    {
        $mahasiswa = Mahasiswa::dariSession();

        if (!$mahasiswa) {
            return redirect()->route('form');
        }

        return view('tampil', compact('mahasiswa'));
    }

    public function hapus()
    {
        Mahasiswa::hapusDariSession();

        return redirect()->route('form');
    }
}
