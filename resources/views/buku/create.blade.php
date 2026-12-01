@extends('layouts.buku')

@section('title', 'Tambah Buku')

@section('content')
    <h1>Tambah Data Buku</h1>

    <form action="{{ route('buku.store') }}" method="POST">
        @csrf
        <div>
            <label>Kode Buku</label><br>
            <input type="text" name="kode_buku" value="{{ old('kode_buku') }}">
            @error('kode_buku')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <div>
            <label>Judul Buku</label><br>
            <input type="text" name="judul" value="{{ old('judul') }}">
            @error('judul')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <div>
            <label>Jumlah Stok</label><br>
            <input type="number" name="stok" value="{{ old('stok') }}">
            @error('stok')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>
        <br>
        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}"><button type="button">Kembali</button></a>
    </form>
@endsection