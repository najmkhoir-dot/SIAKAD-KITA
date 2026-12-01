<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Program Studi</title>
</head>
<body>

<h1>Detail Program Studi</h1>

<p><strong>Kode Prodi:</strong> {{ $programStudi->kode_prodi }}</p>
<p><strong>Nama Prodi:</strong> {{ $programStudi->nama_prodi }}</p>
<p><strong>Jenjang:</strong> {{ $programStudi->jenjang }}</p>
<p><strong>Status:</strong> {{ $programStudi->status }}</p>

<a href="{{ route('admin.program-studi.index') }}">Kembali</a>

<a href="{{ route('admin.program-studi.edit', $programStudi) }}">Edit</a>

</body>
</html>
