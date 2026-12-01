<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jurusan</title>
</head>
<body>
    <h1>Data Jurusan</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <p>
        <a href="{{ route('jurusan.create') }}">+ Tambah Jurusan</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Jurusan</th>
                <th>Jenjang</th>
                <th>Akreditasi</th>
                <th>Keterangan</th>
                <th>Dibuat</th>
                <th>Informasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($jurusans as $jurusan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $jurusan->kode }}</td>
                    <td>{{ $jurusan->nama }}</td>
                    <td>{{ $jurusan->jenjang ?? '-' }}</td>
                    <td>{{ $jurusan->akreditasi ?? '-' }}</td>
                    <td>{{ $jurusan->keterangan ?? '-' }}</td>
                    <td>{{ $jurusan->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        <a href="{{ route('jurusan.show', $jurusan->id) }}">Detail</a>
                    </td>
                    <td>
                        <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data jurusan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p>Jumlah data jurusan: {{ $jurusans->count() }}</p>
</body>
</html>