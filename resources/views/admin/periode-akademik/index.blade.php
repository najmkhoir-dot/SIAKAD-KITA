<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Periode Akademik</title>
</head>
<body>

<h1>Data Periode Akademik</h1>

<p>Selamat datang, {{ auth()->user()->name }}</p>

<a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
|
<a href="{{ route('admin.periode-akademik.create') }}">Tambah Periode Akademik</a>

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
        <th>Kode Periode</th>
        <th>Tahun Akademik</th>
        <th>Semester</th>
        <th>Tanggal Mulai</th>
        <th>Tanggal Selesai</th>
        <th>Status</th>
        <th>Periode Aktif</th>
        <th>Aksi</th>
    </tr>
    </thead>

    <tbody>
    @forelse ($periodeAkademiks as $periodeAkademik)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $periodeAkademik->kode_periode }}</td>
            <td>{{ $periodeAkademik->tahun_akademik }}</td>
            <td>{{ ucfirst($periodeAkademik->semester) }}</td>
            <td>{{ $periodeAkademik->tanggal_mulai->format('d-m-Y') }}</td>
            <td>{{ $periodeAkademik->tanggal_selesai->format('d-m-Y') }}</td>
            <td>{{ str_replace('_', ' ', ucfirst($periodeAkademik->status)) }}</td>
            <td>
                {{ $periodeAkademik->is_active ? 'Aktif' : 'Tidak Aktif' }}
            </td>
            <td>
                <a href="{{ route('admin.periode-akademik.show', $periodeAkademik) }}">
                    Detail
                </a>
                |
                <a href="{{ route('admin.periode-akademik.edit', $periodeAkademik) }}">
                    Edit
                </a>
                |
                <form action="{{ route('admin.periode-akademik.destroy', $periodeAkademik) }}"
                      method="POST"
                      style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            onclick="return confirm('Yakin ingin menghapus periode akademik ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9">Belum ada data periode akademik.</td>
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
