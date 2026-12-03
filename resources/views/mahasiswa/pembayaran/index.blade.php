<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran - SIAKAD-KITA</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;color:#263247;margin:0;padding:25px}
        .container{max-width:1100px;margin:auto}
        .card{background:white;padding:22px;border-radius:12px;margin-bottom:18px;box-shadow:0 2px 10px #0000000d}
        table{width:100%;border-collapse:collapse}
        th,td{padding:12px;border-bottom:1px solid #e8ebf0;text-align:left}
        th{background:#f0f3f9}
        button{background:#2457c5;color:white;border:0;border-radius:7px;padding:10px 15px;cursor:pointer}
        select{padding:9px;border:1px solid #ccd2dc;border-radius:6px}
        .success{background:#e5f8ed;padding:12px;color:#176b39;border-radius:7px}
        .warning{color:#9a6700}.green{color:#16834a}.red{color:#c43b3b}
        @media(max-width:700px){.table-wrap{overflow-x:auto}}
    </style>
</head>
<body>
<div class="container">
    <h2>Tagihan dan Pembayaran</h2>

    <div class="card">
        <strong>{{ $mahasiswa->nama_lengkap }}</strong>
        <p>NIM: {{ $mahasiswa->nim }}</p>
    </div>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div class="card">
            @foreach($errors->all() as $error)
                <p class="red">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @forelse($tagihan as $item)
        <div class="card">
            <h3>{{ $item->jenis_tagihan }}</h3>
            <p>Kode tagihan: {{ $item->kode_tagihan }}</p>
            <h2>Rp{{ number_format($item->nominal, 0, ',', '.') }}</h2>
            <p>Periode: {{ $item->periodeAkademik->kode_periode ?? '-' }}</p>
            <p>Jatuh tempo: {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}</p>

            <p>Status tagihan:
                <strong class="{{ $item->status === 'lunas' ? 'green' : 'warning' }}">
                    {{ strtoupper(str_replace('_', ' ', $item->status)) }}
                </strong>
            </p>

            @if($item->keterangan)
                <p>{{ $item->keterangan }}</p>
            @endif

            @foreach($item->pembayaran as $transaksi)
                <hr>
                <p>Kode transaksi: {{ $transaksi->kode_transaksi }}</p>
                <p>Metode: {{ str_replace('_', ' ', $transaksi->metode_pembayaran) }}</p>
                <p>Status transaksi: <strong>{{ strtoupper($transaksi->status) }}</strong></p>
                @if($transaksi->keterangan)
                    <p>Catatan: {{ $transaksi->keterangan }}</p>
                @endif
            @endforeach

            @php
                $menunggu = $item->pembayaran->contains('status', 'menunggu');
            @endphp

            @if($item->status === 'belum_lunas' && !$menunggu)
                <form method="POST" action="{{ route('mahasiswa.pembayaran.store', $item->id) }}">
                    @csrf
                    <label>Metode pembayaran simulasi:</label>
                    <select name="metode_pembayaran" required>
                        <option value="transfer_simulasi">Transfer bank (simulasi)</option>
                        <option value="qr_simulasi">QR pembayaran (simulasi)</option>
                        <option value="tunai_simulasi">Tunai (simulasi)</option>
                    </select>
                    <button type="submit">Ajukan Pembayaran</button>
                </form>
            @elseif($menunggu)
                <p class="warning">Pembayaran sedang menunggu verifikasi admin.</p>
            @else
                <p class="green"><strong>Tagihan sudah lunas.</strong></p>
            @endif
        </div>
    @empty
        <div class="card">Belum ada tagihan untuk akun mahasiswa ini.</div>
    @endforelse

    <a href="{{ route('mahasiswa.dashboard') }}">Kembali ke Dashboard</a>
</div>
</body>
</html>
