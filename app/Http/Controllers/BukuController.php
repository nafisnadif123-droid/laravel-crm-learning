<?php

namespace App\Http\Controllers;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderBy('judul')->get();
        return view('buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_buku' => 'required|string|max:10|unique:bukus,kode_buku',
            'judul'     => 'required|string|max:150',
            'stok'      => 'required|integer|min:0',
        ]);

        Buku::create([
            'kode_buku' => $request->kode_buku,
            'judul'     => $request->judul,
            'stok'      => $request->stok,
        ]);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
    }
}
