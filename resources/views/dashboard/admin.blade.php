@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <span class="sk-eyebrow">ADMINISTRATOR</span>
            <h2>Selamat datang, {{ auth()->user()->name }}!</h2>
            <p>Kelola seluruh aktivitas akademik SIAKAD-KITA melalui satu portal.</p>
        </div>
        <div class="sk-hero-mark">SK</div>
    </section>

    <div class="sk-section-heading">
        <div>
            <h2>Manajemen Akademik</h2>
            <p>Pilih layanan yang ingin Anda kelola.</p>
        </div>
    </div>

    <div class="sk-card-grid">
        <a href="{{ route('admin.program-studi.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🏛️</span>
            <h3>Program Studi</h3>
            <p>Kelola data program studi dan informasi akademik.</p>
            <span class="sk-card-action">Kelola data →</span>
        </a>

        <a href="{{ route('admin.periode-akademik.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📅</span>
            <h3>Periode Akademik</h3>
            <p>Atur tahun akademik dan semester perkuliahan.</p>
            <span class="sk-card-action">Kelola periode →</span>
        </a>

        <a href="{{ route('admin.mata-kuliah.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">📚</span>
            <h3>Mata Kuliah</h3>
            <p>Kelola kurikulum dan data mata kuliah.</p>
            <span class="sk-card-action">Kelola mata kuliah →</span>
        </a>

        <a href="{{ route('admin.jadwal.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🗓️</span>
            <h3>Jadwal Kuliah</h3>
            <p>Kelola jadwal perkuliahan dan ruang kelas.</p>
            <span class="sk-card-action">Lihat jadwal →</span>
        </a>

        <a href="{{ route('admin.dosen.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">👨‍🏫</span>
            <h3>Data Dosen</h3>
            <p>Kelola informasi dosen dan akun pengajar.</p>
            <span class="sk-card-action">Kelola dosen →</span>
        </a>

        <a href="{{ route('admin.mahasiswa.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🎓</span>
            <h3>Data Mahasiswa</h3>
            <p>Kelola informasi mahasiswa dan data akademiknya.</p>
            <span class="sk-card-action">Kelola mahasiswa →</span>
        </a>

        <a href="{{ route('admin.pembayaran.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">💳</span>
            <h3>Keuangan</h3>
            <p>Kelola tagihan dan verifikasi pembayaran mahasiswa.</p>
            <span class="sk-card-action">Kelola pembayaran →</span>
        </a>

        <a href="{{ route('admin.ruang.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🏢</span>
            <h3>Data Ruangan</h3>
            <p>Kelola fasilitas dan informasi ruang perkuliahan.</p>
            <span class="sk-card-action">Kelola ruangan →</span>
        </a>

        <a href="{{ route('admin.peminjaman-ruang.index') }}" class="sk-feature-card">
            <span class="sk-card-icon">🔑</span>
            <h3>Peminjaman Ruang</h3>
            <p>Periksa dan proses pengajuan peminjaman ruangan.</p>
            <span class="sk-card-action">Lihat pengajuan →</span>
        </a>
    </div>
</div>
@endsection
