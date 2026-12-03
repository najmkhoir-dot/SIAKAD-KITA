<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Persetujuan FRS - SIAKAD-KITA</title>
    <style>
        body{font-family:Arial,sans-serif;background:#f4f6fb;margin:0;padding:25px;color:#263247}
        .container{max-width:1100px;margin:auto}
        .card{background:white;padding:22px;border-radius:12px;margin-bottom:20px;box-shadow:0 2px 10px #0000000d}
        table{width:100%;border-collapse:collapse}
        th,td{padding:11px;border-bottom:1px solid #e8ebf0;text-align:left}
        th{background:#f0f3f9}
        button{padding:9px 14px;border:0;border-radius:6px;cursor:pointer;color:white}
        .approve{background:#16834a}.reject{background:#c43b3b}
        textarea{width:95%;padding:9px;margin:6px 0;border:1px solid #ccd2dc;border-radius:6px}
        .success{background:#e5f8ed;padding:12px;color:#176b39}
        .error{background:#ffe9e9;padding:12px;color:#a32020}
        @media(max-width:700px){.table-wrap{overflow-x:auto}}
    </style>
</head>
<body>
<div class="container">
    <h2>Persetujuan FRS Mahasiswa</h2>
    <div class="card">
        <strong>{{ $dosen->nama_lengkap }}</strong>
        <p>NIDN: {{ $dosen->nidn }}</p>
    </div>

    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if(session('error'))<p class="error">{{ session('error') }}</p>@endif

    @foreach($frs as $item)
        <div class="card">
            <h3>{{ $item->mahasiswa->nama_lengkap ?? 'Mahasiswa' }}</h3>
            <p>NIM: {{ $item->mahasiswa->nim ?? '-' }}</p>
            <p>Periode: {{ $item->periodeAkademik->kode_periode ?? '-' }}</p>
            <p>Total SKS: {{ $item->total_sks }}</p>
            <p>Status: <strong>{{ strtoupper($item->status) }}</strong></p>

            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($item->frsDetail as $detail)
                        @php
                            $jadwalItem = $detail->jadwal;
                        @endphp
                        @if($jadwalItem)
                            <tr>
                                <td>{{ $jadwalItem->mataKuliah->nama_mk ?? '-' }}</td>
                                <td>{{ $jadwalItem->mataKuliah->sks ?? '-' }}</td>
                                <td>{{ ucfirst($jadwalItem->hari) }}</td>
                                <td>{{ substr($jadwalItem->jam_mulai,0,5) }}–{{ substr($jadwalItem->jam_selesai,0,5) }}</td>
                                <td>{{ $jadwalItem->ruang->kode_ruang ?? '-' }}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if($item->status === 'menunggu')
                <form method="POST" action="{{ route('dosen.frs.setujui', $item->id) }}" style="display:inline">
                    @csrf
                    @method('PATCH')
                    <button class="approve" type="submit">Setujui FRS</button>
                </form>

                <form method="POST" action="{{ route('dosen.frs.tolak', $item->id) }}">
                    @csrf
                    @method('PATCH')
                    <textarea name="catatan_penolakan" placeholder="Alasan penolakan wajib diisi" required></textarea>
                    <br>
                    <button class="reject" type="submit">Tolak FRS</button>
                </form>
            @elseif($item->catatan_penolakan)
                <p>Catatan penolakan: {{ $item->catatan_penolakan }}</p>
            @endif
        </div>
    @endforeach

    @if($frs->isEmpty())
        <div class="card">Belum ada pengajuan FRS dari mahasiswa bimbingan.</div>
    @endif

    <a href="{{ route('dosen.dashboard') }}">Kembali ke Dashboard</a>
</div>
</body>
</html>
