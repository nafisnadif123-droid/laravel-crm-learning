<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Kode Jurusan</label><br>
            <input type="text" name="kode" value="{{ old('kode', $jurusan->kode) }}">
            @error('kode')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <div>
            <label>Nama Jurusan</label><br>
            <input type="text" name="nama" value="{{ old('nama', $jurusan->nama) }}">
            @error('nama')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>
        <br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>