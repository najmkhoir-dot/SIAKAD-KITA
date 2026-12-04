@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('page_title', 'Dashboard Dosen')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero sk-hero-dosen">
        <div>
            <span class="sk-eyebrow">PORTAL DOSEN</span>
            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
            <p>Kelola aktivitas mengajar, perwalian, dan kebutuhan ruangan Anda.</p>
        </div>
        <div class="sk-hero-mark">DS</div>
    </section>

    <div class="sk-section-heading">
        <div>
            <h2>Layanan Dosen</h2>
            <p>Akses informasi dan layanan akademik dosen.</p>
        </div>
    </div>

    <div class="sk-card-grid">
        <a href="{{ route('dosen.jadwal.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📅</span>
            <h3>Jadwal Mengajar</h3>
            <p>Lihat jadwal perkuliahan dan kelas yang menjadi tanggung jawab Anda.</p>
            <span class="sk-card-action">Lihat jadwal →</span>
        </a>

        <a href="{{ route('dosen.frs.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📋</span>
            <h3>Validasi FRS</h3>
            <p>Periksa dan berikan persetujuan terhadap pengajuan FRS mahasiswa.</p>
            <span class="sk-card-action">Periksa FRS →</span>
        </a>

        <a href="{{ route('ruangan.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🏢</span>
            <h3>Daftar Ruangan</h3>
            <p>Lihat informasi ruangan dan ketersediaan fasilitas kampus.</p>
            <span class="sk-card-action">Lihat ruangan →</span>
        </a>

        <a href="{{ route('peminjaman-ruang.create') }}" class="sk-feature-card">
            <span class="sk-card-icon">🔑</span>
            <h3>Ajukan Peminjaman</h3>
            <p>Ajukan penggunaan ruangan untuk kegiatan akademik.</p>
            <span class="sk-card-action">Buat pengajuan →</span>
        </a>

        <a href="{{ route('peminjaman-saya') }}" class="sk-feature-card">
            <span class="sk-card-icon">📝</span>
            <h3>Peminjaman Saya</h3>
            <p>Pantau status pengajuan peminjaman ruangan Anda.</p>
            <span class="sk-card-action">Lihat pengajuan →</span>
        </a>
    </div>
</div>
@endsection
