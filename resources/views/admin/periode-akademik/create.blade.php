<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Periode Akademik</title>
</head>
<body>

<h1>Tambah Periode Akademik</h1>

<a href="{{ route('admin.periode-akademik.index') }}">Kembali ke Daftar Periode</a>

<hr>

@if ($errors->any())
    <div style="color:red;">
        <strong>Periksa kembali input berikut:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@include('admin.periode-akademik._form')

</body>
</html>
