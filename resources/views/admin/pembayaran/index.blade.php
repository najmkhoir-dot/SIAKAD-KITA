<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Pembayaran - SIAKAD-KITA</title>
    <style>
        body{font-family:Arial;background:#f4f6fb;color:#263247;margin:0;padding:25px}
        .container{max-width:1200px;margin:auto}
        .card{background:white;padding:22px;border-radius:12px;margin-bottom:20px;box-shadow:0 2px 10px #0000000d}
        input,select,textarea{padding:10px;border:1px solid #ccd2dc;border-radius:6px;width:100%;box-sizing:border-box;margin:7px 0 14px}
        button{padding:10px 15px;border:0;border-radius:6px;color:white;cursor:pointer}
        .approve{background:#16834a}.reject{background:#c43b3b}.primary{background:#2457c5}
        table{width:100%;border-collapse:collapse}
        th,td{padding:11px;border-bottom:1px solid #e8ebf0;text-align:left}
        th{background:#f0f3f9}
        .success{background:#e5f8ed;padding:12px;color:#176b39}
        .error{background:#ffe9e9;padding:12px;color:#a32020}
        .table-wrap{overflow-x:auto}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        @media(max-width:700px){.form-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="container">
    <h2>Manajemen Pembayaran</h2>

    @if(session('success'))<p class="success">{{ session('success') }}</p>@endif
    @if(session('error'))<p class="error">{{ session('error') }}</p>@endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card">
        <h3>Buat Tagihan Mahasiswa</h3>
        <form method="POST" action="{{ route('admin.pembayaran.tagihan.store') }}">
            @csrf
            <label>Mahasiswa</label>
            <select name="mahasiswa_id" required>
                <option value="">Pilih mahasiswa</option>
                @foreach($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->nama_lengkap }}</option>
                @endforeach
            </select>

            <div class="form-grid">
                <div>
                    <label>Jenis tagihan</label>
                    <input name="jenis_tagihan" placeholder="Contoh: UKT Semester" maxlength="50" required>
                </div>
                <div>
                    <label>Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1" step="1" placeholder="3000000" required>
                </div>
                <div>
                    <label>Tanggal terbit</label>
                    <input type="date" name="tanggal_terbit" value="{{ date('Y-m-d') }}" required>
                </div>
                <div>
                    <label>Tanggal jatuh tempo</label>
                    <input type="date" name="tanggal_jatuh_tempo">
                </div>
            </div>
            <label>Keterangan</label>
            <textarea name="keterangan" rows="2"></textarea>
            <button class="primary" type="submit">Buat Tagihan</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Tagihan</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>Kode</th><th>Mahasiswa</th><th>Jenis</th><th>Nominal</th><th>Status</th></tr>
                </thead>
                <tbody>
                @forelse($tagihan as $item)
                    <tr>
                        <td>{{ $item->kode_tagihan }}</td>
                        <td>{{ $item->mahasiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->jenis_tagihan }}</td>
                        <td>Rp{{ number_format($item->nominal,0,',','.') }}</td>
                        <td>{{ strtoupper(str_replace('_',' ',$item->status)) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5">Belum ada tagihan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3>Verifikasi Transaksi Pembayaran</h3>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th>Kode transaksi</th><th>Mahasiswa</th><th>Tagihan</th>
                    <th>Nominal</th><th>Metode</th><th>Status</th><th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($pembayaran as $item)
                    <tr>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ $item->tagihan->mahasiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->tagihan->jenis_tagihan ?? '-' }}</td>
                        <td>Rp{{ number_format($item->nominal_bayar,0,',','.') }}</td>
                        <td>{{ str_replace('_',' ',$item->metode_pembayaran) }}</td>
                        <td>{{ strtoupper($item->status) }}</td>
                        <td>
                            @if($item->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.pembayaran.setujui', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="approve" type="submit">Setujui</button>
                                </form>

                                <form method="POST" action="{{ route('admin.pembayaran.tolak', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="keterangan" placeholder="Alasan penolakan" required>
                                    <button class="reject" type="submit">Tolak</button>
                                </form>
                            @else
                                Sudah diproses
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada transaksi pembayaran.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
</div>
</body>
</html>
