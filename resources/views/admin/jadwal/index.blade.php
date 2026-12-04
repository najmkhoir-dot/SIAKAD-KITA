@extends('layouts.app')

@section('title', 'Jadwal Kuliah')
@section('page_title', 'Pengelolaan Jadwal Kuliah')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Pengelolaan Jadwal Kuliah</h2>
            <p>Jadwal kuliah dan penggunaan ruangan terintegrasi.</p>
            <p style="margin-top:10px;">Waktu sistem: <strong id="jam-sekarang">Memuat waktu...</strong> WIB</p>
        </div>
        <a href="{{ route('admin.jadwal.create') }}" style="display:inline-block;padding:11px 18px;background:#2457a7;color:white;text-decoration:none;border-radius:9px;font-weight:600;">
            + Tambah Jadwal
        </a>
    </div>

    <div style="background:white;border:1px solid #e5eaf2;border-radius:16px;padding:20px;margin-top:22px;box-shadow:0 4px 15px rgba(15,23,42,.04);">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
            <div>
                <h3 style="margin:0;color:#172554;">Daftar Jadwal Kuliah</h3>
                <p style="margin:5px 0 0;color:#64748b;font-size:13px;">Informasi mata kuliah, dosen, ruangan, dan waktu perkuliahan.</p>
            </div>
            <span style="padding:7px 12px;border-radius:20px;background:#eff6ff;color:#1d4ed8;font-size:12px;font-weight:600;">
                {{ $jadwal->total() }} Jadwal
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:1050px;">
                <thead>
                <tr style="background:#f1f5f9;color:#475569;">
                    <th style="padding:12px;text-align:left;">No.</th>
                    <th style="padding:12px;text-align:left;">Mata Kuliah</th>
                    <th style="padding:12px;text-align:left;">Kelas</th>
                    <th style="padding:12px;text-align:left;">Dosen</th>
                    <th style="padding:12px;text-align:left;">Ruangan</th>
                    <th style="padding:12px;text-align:left;">Hari</th>
                    <th style="padding:12px;text-align:left;">Waktu</th>
                    <th style="padding:12px;text-align:left;">Periode</th>
                    <th style="padding:12px;text-align:left;">Status Waktu</th>
                    <th style="padding:12px;text-align:left;">Aksi</th>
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

                        $warnaStatus = match($statusWaktu) {
                            'Sedang berlangsung' => ['#dbeafe', '#1d4ed8'],
                            'Akan berlangsung' => ['#dcfce7', '#166534'],
                            'Selesai' => ['#e2e8f0', '#475569'],
                            'Tidak aktif' => ['#fee2e2', '#991b1b'],
                            default => ['#f1f5f9', '#475569'],
                        };
                    @endphp
                    <tr style="border-bottom:1px solid #e2e8f0;">
                        <td style="padding:12px;">{{ $jadwal->firstItem() + $i }}</td>
                        <td style="padding:12px;">
                            <strong>{{ $item->mataKuliah->nama_mk ?? '-' }}</strong><br>
                            <small style="color:#64748b;">{{ $item->mataKuliah->kode_mk ?? '-' }}</small>
                        </td>
                        <td style="padding:12px;">{{ $item->kode_kelas }}</td>
                        <td style="padding:12px;">{{ $item->dosen->nama_lengkap ?? '-' }}</td>
                        <td style="padding:12px;">
                            <strong>{{ $item->ruang->nama_ruang ?? '-' }}</strong><br>
                            <small style="color:#64748b;">{{ $item->ruang->kode_ruang ?? '-' }}</small>
                        </td>
                        <td style="padding:12px;">{{ ucfirst($item->hari) }}</td>
                        <td style="padding:12px;white-space:nowrap;">{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</td>
                        <td style="padding:12px;">{{ $periode->kode_periode ?? '-' }}</td>
                        <td style="padding:12px;">
                            <span style="display:inline-block;padding:5px 9px;border-radius:20px;font-size:11px;font-weight:600;background:{{ $warnaStatus[0] }};color:{{ $warnaStatus[1] }};">
                                {{ $statusWaktu }}
                            </span>
                        </td>
                        <td style="padding:12px;white-space:nowrap;">
                            <a href="{{ route('admin.jadwal.edit', $item->id) }}" style="color:#2563eb;text-decoration:none;font-weight:600;margin-right:8px;">Edit</a>
                            <form action="{{ route('admin.jadwal.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:0;background:none;color:#dc2626;font-weight:600;cursor:pointer;padding:0;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="padding:30px;text-align:center;color:#64748b;">Belum ada jadwal kuliah.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $jadwal->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function perbaruiJam() {
        const sekarang = new Date();
        const elemenJam = document.getElementById('jam-sekarang');

        if (elemenJam) {
            elemenJam.textContent = new Intl.DateTimeFormat('id-ID', {
                timeZone: 'Asia/Jakarta',
                dateStyle: 'full',
                timeStyle: 'medium'
            }).format(sekarang);
        }
    }

    perbaruiJam();
    setInterval(perbaruiJam, 1000);
    setInterval(() => location.reload(), 60000);
</script>
@endpush
