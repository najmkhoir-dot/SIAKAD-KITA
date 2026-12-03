<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketersediaan Ruangan - SIAKAD-KITA</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #263445;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .header {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        h2 {
            margin-top: 0;
        }

        .filter {
            display: flex;
            gap: 10px;
            align-items: end;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .filter label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input, button, a.button {
            padding: 10px 14px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        button, a.button {
            background: #263445;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .room-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .room-card h3 {
            margin-top: 0;
            margin-bottom: 5px;
        }

        .room-info {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            margin: 12px 0;
        }

        .available {
            background: #d1fae5;
            color: #065f46;
        }

        .occupied {
            background: #fef3c7;
            color: #92400e;
        }

        .schedule {
            border-top: 1px solid #e5e7eb;
            margin-top: 12px;
            padding-top: 12px;
        }

        .schedule h4 {
            margin: 0 0 10px;
        }

        .schedule-item {
            background: #f8fafc;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 8px;
            font-size: 13px;
            line-height: 1.6;
        }

        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            color: #64748b;
        }

        .actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Ketersediaan Ruangan</h2>

        <p>
            Lihat jadwal penggunaan ruangan dan periksa ketersediaannya
            sebelum mengajukan peminjaman.
        </p>

        <form action="{{ route('ruangan.index') }}" method="GET" class="filter">
            <div>
                <label for="tanggal">Pilih Tanggal</label>
                <input
                    type="date"
                    id="tanggal"
                    name="tanggal"
                    value="{{ $tanggal }}"
                    required
                >
            </div>

            <button type="submit">Lihat Ketersediaan</button>
        </form>

        <div class="actions">
            @if(in_array(auth()->user()->role, ['mahasiswa', 'dosen']))
                <a href="{{ route('peminjaman-ruang.create') }}" class="button">
                    Ajukan Peminjaman
                </a>

                <a href="{{ route('peminjaman-saya') }}" class="button">
                    Riwayat Peminjaman Saya
                </a>
            @endif

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.peminjaman-ruang.index') }}" class="button">
                    Kelola Pengajuan
                </a>
            @endif
        </div>
    </div>

    <div class="room-grid">

        @forelse($ruangan as $ruang)

            <div class="room-card">

                <h3>{{ $ruang->nama_ruang }}</h3>

                <div class="room-info">
                    <strong>Kode:</strong> {{ $ruang->kode_ruang }}<br>

                    <strong>Gedung:</strong> {{ $ruang->gedung ?? '-' }}<br>

                    <strong>Lokasi:</strong> {{ $ruang->lokasi ?? '-' }}<br>

                    <strong>Kapasitas:</strong> {{ $ruang->kapasitas }} orang<br>

                    <strong>Fasilitas:</strong> {{ $ruang->fasilitas ?? '-' }}
                </div>

                @if($ruang->is_available)
                    <span class="status available">
                        BELUM ADA PENGGUNAAN
                    </span>
                @else
                    <span class="status occupied">
                        ADA PENGGUNAAN TERJADWAL
                    </span>
                @endif

                <div class="schedule">
                    <h4>Jadwal Penggunaan</h4>

                    @forelse($ruang->jadwal_harian as $jadwal)

                        <div class="schedule-item">
                            <strong>
                                {{ $jadwal['mulai'] }} -
                                {{ $jadwal['selesai'] }}
                            </strong>
                            <br>

                            {{ $jadwal['sumber'] }}
                        </div>

                    @empty
                        <p class="room-info">
                            Belum ada jadwal penggunaan ruangan.
                        </p>
                    @endforelse

                </div>

            </div>

        @empty

            <div class="empty">
                Belum ada data ruangan yang aktif.
            </div>

        @endforelse

    </div>

</div>

</body>
</html>
