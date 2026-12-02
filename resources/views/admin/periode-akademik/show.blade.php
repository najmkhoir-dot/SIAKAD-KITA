<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Periode Akademik</title>
</head>
<body>

<h1>Detail Periode Akademik</h1>

<a href="{{ route('admin.periode-akademik.index') }}">Kembali ke Daftar Periode</a>
|
<a href="{{ route('admin.periode-akademik.edit', $periodeAkademik) }}">Edit Periode</a>

<hr>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>Kode Periode</th>
        <td>{{ $periodeAkademik->kode_periode }}</td>
    </tr>
    <tr>
        <th>Tahun Akademik</th>
        <td>{{ $periodeAkademik->tahun_akademik }}</td>
    </tr>
    <tr>
        <th>Semester</th>
        <td>{{ ucfirst($periodeAkademik->semester) }}</td>
    </tr>
    <tr>
        <th>Tanggal Mulai</th>
        <td>{{ $periodeAkademik->tanggal_mulai->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <th>Tanggal Selesai</th>
        <td>{{ $periodeAkademik->tanggal_selesai->format('d-m-Y') }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ str_replace('_', ' ', ucfirst($periodeAkademik->status)) }}</td>
    </tr>
    <tr>
        <th>Periode Aktif</th>
        <td>{{ $periodeAkademik->is_active ? 'Aktif' : 'Tidak Aktif' }}</td>
    </tr>
    <tr>
        <th>Dibuat</th>
        <td>{{ $periodeAkademik->created_at->format('d-m-Y H:i') }}</td>
    </tr>
    <tr>
        <th>Terakhir Diperbarui</th>
        <td>{{ $periodeAkademik->updated_at->format('d-m-Y H:i') }}</td>
    </tr>
</table>

</body>
</html>
