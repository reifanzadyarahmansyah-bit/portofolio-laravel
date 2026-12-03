<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\Riwayat;
use App\Models\Pesan;
use Illuminate\Http\Request;

class PortofolioController extends Controller
{
    public function index()
    {
        $profil = Profil::first();
        return view('index', compact('profil'));
    }

    public function tentangSaya()
    {
        $pendidikans = Riwayat::where('kategori', 'pendidikan')->get();
        $pengalamans = Riwayat::where('kategori', 'pengalaman')->get();
        $skills      = Riwayat::where('kategori', 'skill')->get();

        return view('tentangsaya', compact('pendidikans', 'pengalamans', 'skills'));
    }

    public function kontak()
    {
        $daftarPesan = Pesan::latest()->get();
        return view('kontak', compact('daftarPesan'));
    }

    public function kirimPesan(Request $request)
    {
        $data = $request->validate([
            'nama'   => 'required|max:100',
            'email'  => 'required|email|max:100',
            'subjek' => 'nullable|max:150',
            'pesan'  => 'required',
        ]);

        Pesan::create($data);

        return redirect()->route('kontak')->with('success', 'Pesan berhasil dikirim dan disimpan ke database!');
    }
}