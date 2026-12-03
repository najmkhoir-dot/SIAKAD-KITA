<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar Dosen - SIAKAD-KITA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 30px; color: #263238; }
        .container { max-width: 1100px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        h2 { margin-top: 0; }
        .info { background: #eef4ff; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background: #f0f2f5; }
        .back { display: inline-block; margin-bottom: 20px; color: #2457a7; text-decoration: none; }
        .empty { padding: 20px; background: #fff7e6; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="{{ route('dosen.dashboard') }}">← Kembali ke Dashboard</a>

    <h2>Jadwal Mengajar Saya</h2>

    <div class="info">
        <strong>Nama dosen:</strong> {{ $dosen->nama_lengkap }}<br>
        <strong>NIDN:</strong> {{ $dosen->nidn }}<br>
        <strong>Periode akademik:</strong>
        {{ $periode->kode_periode ?? 'Belum ada periode aktif' }}
    </div>

    @if($jadwal->isEmpty())
        <div class="empty">
            Belum ada jadwal mengajar untuk periode akademik aktif.
        </div>
    @else
        <table>
            <thead>
            <tr>
                <th>No.</th>
                <th>Kode MK</th>
                <th>Mata Kuliah</th>
                <th>Semester</th>
                <th>SKS</th>
                <th>Kelas</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Ruangan</th>
            </tr>
            </thead>
            <tbody>
            @foreach($jadwal as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->kode_mk }}</td>
                    <td>{{ $item->nama_mk }}</td>
                    <td>{{ $item->semester_rekomendasi }}</td>
                    <td>{{ $item->sks }}</td>
                    <td>{{ $item->kode_kelas }}</td>
                    <td>{{ ucfirst($item->hari) }}</td>
                    <td>{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</td>
                    <td>
                        <strong>{{ $item->nama_ruang ?? '-' }}</strong><br>
                        <small>{{ $item->kode_ruang ?? '-' }}</small>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
</body>
</html>
