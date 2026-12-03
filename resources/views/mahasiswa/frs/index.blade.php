
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FRS Mahasiswa - SIAKAD-KITA</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f4f6fb;margin:0;padding:25px;color:#263247}
        .container{max-width:1100px;margin:auto}
        .card{background:white;padding:22px;border-radius:12px;margin-bottom:20px;box-shadow:0 2px 10px #0000000d}
        table{width:100%;border-collapse:collapse;background:white}
        th,td{padding:12px;border-bottom:1px solid #e8ebf0;text-align:left}
        th{background:#f0f3f9}
        button{background:#2457c5;color:white;border:0;padding:11px 18px;border-radius:7px;cursor:pointer}
        button:disabled{background:#9ca3af;cursor:not-allowed}
        .success{background:#e5f8ed;padding:12px;border-radius:7px;color:#176b39;margin-bottom:15px}
        .error{background:#ffe9e9;padding:12px;border-radius:7px;color:#a32020;margin-bottom:15px}
        .warning{background:#fff3cd;padding:15px;border-radius:8px;color:#856404;margin-bottom:20px}
        .paid{background:#e5f8ed;padding:12px;border-radius:8px;color:#176b39;margin-bottom:20px}
        .muted{color:#697586}
        a{color:#2457c5}
        @media(max-width:700px){.table-wrap{overflow-x:auto}}
    </style>
</head>
<body>
<div class="container">
    <h2>Pengisian FRS / KRS</h2>

    <div class="card">
        <strong>{{ $mahasiswa->nama_lengkap }}</strong>
        <p>NIM: {{ $mahasiswa->nim }}</p>
        <p>Semester: {{ $mahasiswa->semester_aktif }}</p>
        <p>Periode: {{ $periode->kode_periode }}</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- STATUS PEMBAYARAN --}}
    @if(!$frsDibuka)
        <div class="warning">
            <strong>FRS Belum Dapat Diakses</strong>
            <p>
                Silakan lunasi seluruh tagihan pada periode akademik aktif.
                FRS akan terbuka otomatis setelah pembayaran diverifikasi oleh admin.
            </p>
            <a href="{{ route('mahasiswa.pembayaran.index') }}">
                Lihat Tagihan dan Pembayaran
            </a>
        </div>
    @else
        <div class="paid">
            Pembayaran sudah lunas. Pengisian FRS dapat dilakukan.
        </div>
    @endif

    @if($frs)
        <div class="card">
            <strong>Status FRS:</strong> {{ strtoupper($frs->status) }}
            <p>Total SKS: {{ $frs->total_sks }}</p>

            @if($frs->catatan_penolakan)
                <p>Catatan dosen wali: {{ $frs->catatan_penolakan }}</p>
            @endif
        </div>
    @endif

    {{-- FORM FRS HANYA MUNCUL JIKA PEMBAYARAN LUNAS --}}
    @if($frsDibuka)
        <form method="POST" action="{{ route('mahasiswa.frs.store') }}">
            @csrf

            <div class="card">
                <h3>Pilih Mata Kuliah</h3>

                <p class="muted">
                    Pilih mata kuliah sesuai semester.
                    Maksimal 24 SKS. Jadwal yang bertabrakan akan ditolak oleh sistem.
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Ruangan</th>
                        </tr>
                        </thead>

                        <tbody>
                        @forelse($jadwal as $item)
                            <tr>
                                <td>
                                    <input
                                        type="checkbox"
                                        name="jadwal_ids[]"
                                        value="{{ $item->id }}"
                                        {{ in_array($item->id, old('jadwal_ids', $frs ? $frs->frsDetail->pluck('jadwal_id')->all() : [])) ? 'checked' : '' }}
                                        {{ $frs && in_array($frs->status, ['menunggu','disetujui']) ? 'disabled' : '' }}
                                    >
                                </td>

                                <td>{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>{{ $item->sks }}</td>
                                <td>{{ $item->nama_dosen }}</td>
                                <td>{{ ucfirst($item->hari) }}</td>
                                <td>
                                    {{ substr($item->jam_mulai,0,5) }}–{{ substr($item->jam_selesai,0,5) }}
                                </td>
                                <td>{{ $item->kode_ruang }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    Belum ada jadwal untuk semester Anda.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(!$frs || !in_array($frs->status, ['menunggu','disetujui']))
                    <p>
                        <button type="submit">
                            Ajukan FRS ke Dosen Wali
                        </button>
                    </p>
                @else
                    <p class="muted">
                        FRS sedang menunggu persetujuan atau sudah disetujui dosen wali.
                    </p>
                @endif
            </div>
        </form>
    @endif

    <a href="{{ route('mahasiswa.dashboard') }}">Kembali ke Dashboard</a>
</div>
</body>
</html>
