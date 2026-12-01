<?php

namespace App\Http\Controllers;
use App\Models\Berita;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->get();
        return view('berita.index', compact('berita'));
    }

    public function create()
    {
        return view('berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_berita'    => 'required|string',
            'isi_berita'      => 'required|string',
            'kategori_berita' => 'required|in:Politik,Ekonomi,Olahraga,Teknologi,Pendidikan',
        ]);

        Berita::create([
            'judul_berita'    => $request->judul_berita,
            'isi_berita'      => $request->isi_berita,
            'kategori_berita' => $request->kategori_berita,
        ]);

        return redirect()->route('berita.index')
            ->with('success', 'Data berhasil ditambahkan');
    }
}
