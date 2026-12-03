<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Peminjaman - SIAKAD-KITA</title>
</head>
<body>
<h1>Form Pengajuan Peminjaman Ruangan</h1>

<p>
    <a href="{{ route('ruangan.index') }}">Kembali ke Daftar Ruangan</a>
</p>

@if($errors->any())
    <div style="color:red;">
        <strong>Pengajuan belum dapat diproses:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('peminjaman-ruang.store') }}">
    @csrf

    <div style="margin-bottom:15px;">
        <label for="ruang_id">Pilih Ruangan</label><br>
        <select name="ruang_id" id="ruang_id" required>
            <option value="">-- Pilih Ruangan --</option>
            @foreach($ruangan as $item)
                <option value="{{ $item->id }}"
                    {{ old('ruang_id') == $item->id ? 'selected' : '' }}>
                    {{ $item->kode_ruang }} - {{ $item->nama_ruang }}
                    (Kapasitas {{ $item->kapasitas }})
                </option>
            @endforeach
        </select>
    </div>

    <div style="margin-bottom:15px;">
        <label for="tanggal_peminjaman">Tanggal Peminjaman</label><br>
        <input type="date"
               name="tanggal_peminjaman"
               id="tanggal_peminjaman"
               min="{{ now()->toDateString() }}"
               value="{{ old('tanggal_peminjaman') }}"
               required>
    </div>

    <div style="margin-bottom:15px;">
        <label for="jam_mulai">Jam Mulai</label><br>
        <input type="time"
               name="jam_mulai"
               id="jam_mulai"
               value="{{ old('jam_mulai') }}"
               required>
    </div>

    <div style="margin-bottom:15px;">
        <label for="jam_selesai">Jam Selesai</label><br>
        <input type="time"
               name="jam_selesai"
               id="jam_selesai"
               value="{{ old('jam_selesai') }}"
               required>
    </div>

    <div style="margin-bottom:15px;">
        <label for="keperluan">Keperluan Peminjaman</label><br>
        <textarea name="keperluan"
                  id="keperluan"
                  rows="4"
                  required>{{ old('keperluan') }}</textarea>
    </div>

    <div style="margin-bottom:15px;">
        <label for="jumlah_peserta">Jumlah Peserta</label><br>
        <input type="number"
               name="jumlah_peserta"
               id="jumlah_peserta"
               min="1"
               value="{{ old('jumlah_peserta', 1) }}"
               required>
    </div>

    <p>
        <strong>Informasi:</strong>
        Pengajuan akan berstatus Menunggu sampai admin memberikan persetujuan.
    </p>

    <button type="submit">Kirim Permintaan</button>
</form>
</body>
</html>
