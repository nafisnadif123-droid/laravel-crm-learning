<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>
    <h1>Detail Data Jurusan</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <td>{{ $jurusan->id }}</td>
        </tr>
        <tr>
            <th>Kode Jurusan</th>
            <td>{{ $jurusan->kode }}</td>
        </tr>
        <tr>
            <th>Nama Jurusan</th>
            <td>{{ $jurusan->nama }}</td>
        </tr>
        <tr>
            <th>Dibuat</th>
            <td>{{ $jurusan->created_at ? $jurusan->created_at->format('d-m-Y H:i') : '-' }}</td>
        </tr>
        <tr>
            <th>Diubah</th>
            <td>{{ $jurusan->updated_at ? $jurusan->updated_at->format('d-m-Y H:i') : '-' }}</td>
        </tr>
    </table>

    <p>
        <a href="{{ route('jurusan.edit', $jurusan->id) }}">Ubah</a> |
        <a href="{{ route('jurusan.index') }}">Kembali</a>
    </p>
</body>
</html>