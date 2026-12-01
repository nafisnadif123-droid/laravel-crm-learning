@extends('layouts.buku')

@section('title', 'Daftar Buku')

@section('content')
    <h1>Daftar Buku</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><a href="{{ route('buku.create') }}">+ Tambah Buku Baru</a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $b->kode_buku }}</td>
                    <td>{{ $b->judul }}</td>
                    <td>{{ $b->stok }}</td>
                    <td>
                        @if ($b->stok > 5)
                            Tersedia
                        @elseif ($b->stok > 0)
                            Menipis
                        @else
                            Habis
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('buku.show', $b->id) }}">Detail</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection