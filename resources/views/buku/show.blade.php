@extends('layouts.buku')

@section('title', 'Detail Buku')

@section('content')
    <h1>Detail Buku</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Kode Buku</th>
            <td>{{ $buku->kode_buku }}</td>
        </tr>
        <tr>
            <th>Judul Buku</th>
            <td>{{ $buku->judul }}</td>
        </tr>
        <tr>
            <th>Jumlah Stok</th>
            <td>{{ $buku->stok }}</td>
        </tr>
        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $buku->created_at->format('d-m-Y H:i:s') }}</td>
        </tr>
    </table>

    <br>
    <a href="{{ route('buku.index') }}">&laquo; Kembali ke Daftar Buku</a>
@endsection