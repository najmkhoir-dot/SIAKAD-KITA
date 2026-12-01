<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Program Studi</title>
</head>
<body>

<h1>Data Program Studi</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

<a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
|
<a href="{{ route('admin.program-studi.create') }}">Tambah Program Studi</a>

<hr>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
    <tr>
        <th>No.</th>
        <th>Kode Prodi</th>
        <th>Nama Program Studi</th>
        <th>Jenjang</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
    </thead>

    <tbody>
    @forelse ($programStudis as $programStudi)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $programStudi->kode_prodi }}</td>
            <td>{{ $programStudi->nama_prodi }}</td>
            <td>{{ $programStudi->jenjang }}</td>
            <td>{{ $programStudi->status }}</td>
            <td>
                <a href="{{ route('admin.program-studi.show', $programStudi) }}">Detail</a>
                |
                <a href="{{ route('admin.program-studi.edit', $programStudi) }}">Edit</a>
                |
                <form action="{{ route('admin.program-studi.destroy', $programStudi) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus program studi ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="6">Belum ada data program studi.</td>
        </tr>
    @endforelse
    </tbody>
</table>

<br>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

</body>
</html>
