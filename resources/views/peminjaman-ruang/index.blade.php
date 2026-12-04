@extends('layouts.app')

@section('title', 'Ketersediaan Ruangan')

@section('content')
    <div class="sk-dashboard">

        <div class="sk-hero">
            <div>
                <h1>Ketersediaan Ruangan</h1>
                <p>
                    Lihat jadwal penggunaan ruangan dan periksa ketersediaannya
                    sebelum mengajukan peminjaman.
                </p>
            </div>
        </div>

        <div class="sk-card" style="margin-bottom: 24px;">
            <form action="{{ route('ruangan.index') }}" method="GET"
                  style="display:flex; gap:12px; align-items:end; flex-wrap:wrap;">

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

                <button type="submit" class="sk-button">
                    Lihat Ketersediaan
                </button>
            </form>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:18px;">
                @if(in_array(auth()->user()->role, ['mahasiswa', 'dosen']))
                    <a href="{{ route('peminjaman-ruang.create') }}" class="sk-button">
                        Ajukan Peminjaman
                    </a>

                    <a href="{{ route('peminjaman-saya') }}" class="sk-button">
                        Riwayat Peminjaman Saya
                    </a>
                @endif

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.peminjaman-ruang.index') }}" class="sk-button">
                        Kelola Pengajuan
                    </a>
                @endif
            </div>
        </div>

        <div class="sk-card-grid">

            @forelse($ruangan as $ruang)

                <div class="sk-feature-card">

                    <h3>{{ $ruang->nama_ruang }}</h3>

                    <p>
                        <strong>Kode:</strong> {{ $ruang->kode_ruang }}<br>
                        <strong>Gedung:</strong> {{ $ruang->gedung ?? '-' }}<br>
                        <strong>Lokasi:</strong> {{ $ruang->lokasi ?? '-' }}<br>
                        <strong>Kapasitas:</strong> {{ $ruang->kapasitas }} orang<br>
                        <strong>Fasilitas:</strong> {{ $ruang->fasilitas ?? '-' }}
                    </p>

                    @if($ruang->is_available)
                        <span class="sk-badge sk-badge-success">
                        Belum Ada Penggunaan
                    </span>
                    @else
                        <span class="sk-badge sk-badge-warning">
                        Ada Penggunaan Terjadwal
                    </span>
                    @endif

                    <div style="margin-top:18px;">
                        <h4>Jadwal Penggunaan</h4>

                        @forelse($ruang->jadwal_harian as $jadwal)
                            <div style="padding:10px; margin-bottom:8px; background:#f8fafc; border-radius:8px;">
                                <strong>
                                    {{ $jadwal['mulai'] }} -
                                    {{ $jadwal['selesai'] }}
                                </strong>
                                <br>
                                {{ $jadwal['keperluan'] ?? 'Penggunaan Ruangan' }}
                            </div>
                        @empty
                            <p>Belum ada jadwal penggunaan ruangan.</p>
                        @endforelse
                    </div>

                </div>

            @empty

                <div class="sk-card">
                    <p>Belum ada data ruangan yang aktif.</p>
                </div>

            @endforelse

        </div>

    </div>
@endsection
