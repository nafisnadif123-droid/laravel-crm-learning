<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Data Jurusan</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 24px;
            color: #111;
        }
        .container {
            max-width: 450px;
        }
        h1 {
            margin-bottom: 8px;
        }
        .subtitle {
            margin-top: 0;
            margin-bottom: 16px;
        }
        .detail-box {
            border: 1px solid #999;
            padding: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            width: 38%;
            background-color: #e5e7eb;
        }
        .btn-edit {
            display: inline-block;
            padding: 7px 14px;
            background-color: #e5e7eb;
            border: 1px solid #888;
            border-radius: 4px;
            color: #111;
            text-decoration: none;
            font-size: 14px;
            margin-right: 14px;
        }
        .btn-edit:hover {
            background-color: #d1d5db;
        }
        .btn-back {
            color: #1d4ed8;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Detail Data Jurusan</h1>
        <p class="subtitle">Informasi lengkap mengenai data jurusan yang dipilih.</p>

        <div class="detail-box">
            <table>
                <tr>
                    <th>ID Jurusan</th>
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
                    <th>Dibuat Pada</th>
                    <td>{{ $jurusan->created_at ? $jurusan->created_at->format('d-m-Y H:i') : '-' }}</td>
                </tr>
                <tr>
                    <th>Terakhir Diubah</th>
                    <td>{{ $jurusan->updated_at ? $jurusan->updated_at->format('d-m-Y H:i') : '-' }}</td>
                </tr>
            </table>

            <div>
                <a href="{{ route('jurusan.edit', $jurusan->id) }}" class="btn-edit">Ubah Data</a>
                <a href="{{ route('jurusan.index') }}" class="btn-back">Kembali</a>
            </div>
        </div>
    </div>
</body>
</html>