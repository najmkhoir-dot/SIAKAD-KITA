@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero sk-hero-mahasiswa">
        <div>
            <span class="sk-eyebrow">PORTAL MAHASISWA</span>
            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
            <p>Pantau kegiatan perkuliahan, pembayaran, dan kebutuhan akademik Anda.</p>
        </div>
        <div class="sk-hero-mark">MH</div>
    </section>

    <div class="sk-section-heading">
        <div>
            <h2>Layanan Akademik</h2>
            <p>Semua kebutuhan perkuliahan dalam satu tempat.</p>
        </div>
    </div>

    <div class="sk-card-grid">
        <a href="{{ route('mahasiswa.jadwal.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📅</span>
            <h3>Jadwal Kuliah</h3>
            <p>Lihat jadwal perkuliahan yang berlaku untuk Anda.</p>
            <span class="sk-card-action">Lihat jadwal →</span>
        </a>

        <a href="{{ route('mahasiswa.frs.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📚</span>
            <h3>Pengisian FRS</h3>
            <p>Lakukan pengisian dan pantau status persetujuan FRS.</p>
            <span class="sk-card-action">Buka FRS →</span>
        </a>

        <a href="{{ route('mahasiswa.bimbingan.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🧑‍🏫</span>
            <h3>Pengajuan Bimbingan</h3>
            <p>Ajukan konsultasi akademik kepada dosen wali dan pantau statusnya.</p>
            <span class="sk-card-action">Ajukan bimbingan →</span>
        </a>

        <a href="{{ route('mahasiswa.pembayaran.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">💳</span>
            <h3>Pembayaran</h3>
            <p>Lihat tagihan akademik dan status pembayaran Anda.</p>
            <span class="sk-card-action">Lihat pembayaran →</span>
        </a>

        <a href="{{ route('ruangan.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🏢</span>
            <h3>Daftar Ruangan</h3>
            <p>Lihat informasi ruangan dan fasilitas kampus.</p>
            <span class="sk-card-action">Lihat ruangan →</span>
        </a>

        <a href="{{ route('peminjaman-ruang.create') }}" class="sk-feature-card">
            <span class="sk-card-icon">🔑</span>
            <h3>Ajukan Peminjaman</h3>
            <p>Ajukan penggunaan ruangan untuk kegiatan mahasiswa.</p>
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
