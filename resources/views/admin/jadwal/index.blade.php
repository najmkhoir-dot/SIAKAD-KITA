<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Jadwal Kuliah - SIAKAD-KITA</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f5f6fa; color: #222; }
        .container { max-width: 1200px; margin: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .btn { display: inline-block; padding: 10px 14px; background: #2457a7; color: white; text-decoration: none; border: 0; border-radius: 5px; cursor: pointer; }
        .btn-danger { background: #c0392b; }
        .alert { padding: 12px; margin: 15px 0; border-radius: 5px; background: #dff0df; }
        .alert-error { background: #f8dddd; }
        .table-wrap { overflow-x: auto; background: white; padding: 12px; border-radius: 8px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; min-width: 950px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #edf1f7; }
        .status { display: inline-block; padding: 5px 9px; border-radius: 12px; font-size: 12px; background: #e7e7e7; }
        .aktif { background: #d8f3dc; color: #176b35; }
        .berlangsung { background: #dbeafe; color: #1d4ed8; }
        .selesai { background: #e5e7eb; color: #555; }
        .aksi { display: flex; gap: 6px; align-items: center; }
        form { display: inline; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div>
            <h1>Pengelolaan Jadwal Kuliah</h1>
            <p>Jadwal kuliah dan penggunaan ruangan terintegrasi.</p>
            <p>Waktu sistem: <strong id="jam-sekarang"></strong> WIB</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn">Dashboard</a>
            <a href="{{ route('admin.jadwal.create') }}" class="btn">+ Tambah Jadwal</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th>No.</th>
                <th>Mata Kuliah</th>
                <th>Kelas</th>
                <th>Dosen</th>
                <th>Ruangan</th>
                <th>Hari</th>
                <th>Waktu</th>
                <th>Periode</th>
                <th>Status Waktu</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($jadwal as $i => $item)
                @php
                    $hariMap = [
                        'Monday' => 'senin',
                        'Tuesday' => 'selasa',
                        'Wednesday' => 'rabu',
                        'Thursday' => 'kamis',
                        'Friday' => 'jumat',
                        'Saturday' => 'sabtu',
                        'Sunday' => 'minggu',
                    ];

                    $hariSekarang = $hariMap[now()->format('l')];

                    $periode = $item->periodeAkademik;
                    $dalamPeriode = $periode
                        && $periode->is_active
                        && now()->toDateString() >= $periode->tanggal_mulai->toDateString()
                        && now()->toDateString() <= $periode->tanggal_selesai->toDateString();

                    $statusWaktu = 'Terjadwal';
                    $kelasSedangBerlangsung = false;

                    if ($dalamPeriode && $item->hari === $hariSekarang) {
                        $jamSekarang = now()->format('H:i:s');
                        $jamMulai = substr($item->jam_mulai, 0, 8);
                        $jamSelesai = substr($item->jam_selesai, 0, 8);

                        if ($jamSekarang < $jamMulai) {
                            $statusWaktu = 'Akan berlangsung';
                        } elseif ($jamSekarang < $jamSelesai) {
                            $statusWaktu = 'Sedang berlangsung';
                            $kelasSedangBerlangsung = true;
                        } else {
                            $statusWaktu = 'Selesai';
                        }
                    }

                    if ($item->status !== 'aktif') {
                        $statusWaktu = 'Tidak aktif';
                    }
                @endphp
                <tr>
                    <td>{{ $jadwal->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $item->mataKuliah->nama_mk ?? '-' }}</strong><br>
                        <small>{{ $item->mataKuliah->kode_mk ?? '-' }}</small>
                    </td>
                    <td>{{ $item->kode_kelas }}</td>
                    <td>{{ $item->dosen->nama_lengkap ?? '-' }}</td>
                    <td>
                        <strong>{{ $item->ruang->nama_ruang ?? '-' }}</strong><br>
                        <small>{{ $item->ruang->kode_ruang ?? '-' }}</small>
                    </td>
                    <td>{{ ucfirst($item->hari) }}</td>
                    <td>{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</td>
                    <td>{{ $periode->kode_periode ?? '-' }}</td>
                    <td>
                        <span class="status {{ $kelasSedangBerlangsung ? 'berlangsung' : ($statusWaktu === 'Selesai' ? 'selesai' : ($statusWaktu === 'Akan berlangsung' ? 'aktif' : '')) }}">
                            {{ $statusWaktu }}
                        </span>
                    </td>
                    <td>
                        <div class="aksi">
                            <a href="{{ route('admin.jadwal.edit', $item->id) }}" class="btn">Edit</a>
                            <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center">Belum ada jadwal kuliah.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        <div style="margin-top: 15px;">
            {{ $jadwal->links() }}
        </div>
    </div>
</div>

<script>
    function perbaruiJam() {
        const sekarang = new Date();
        document.getElementById('jam-sekarang').textContent =
            new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                dateStyle: 'full',
                timeStyle: 'medium'
            }).format(sekarang);
    }

    perbaruiJam();
    setInterval(perbaruiJam, 1000);
    setInterval(() => location.reload(), 60000);
</script>
</body>
</html>
