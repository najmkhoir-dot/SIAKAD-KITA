@extends('layouts.app')

@section('title', 'Generator Jadwal')
@section('page_title', 'Generator Jadwal Otomatis')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Generator Jadwal Kuliah Otomatis</h2>
            <p>Jalankan pembentukan jadwal berdasarkan periode akademik aktif.</p>
        </div>
    </div>

    <div class="sk-feature-card" style="padding:24px;">
        <h3>Proses Generator</h3>
        <p>
            Generator akan membaca mata kuliah, dosen, ruangan, periode akademik,
            serta bentrok pemakaian ruangan dari database.
        </p>

        <div style="background:#fff7ed;border:1px solid #fed7aa;padding:14px;border-radius:10px;margin:18px 0;">
            <strong>Perhatian:</strong>
            Generator yang tersedia tidak menimpa jadwal lama.
            Jika periode aktif sudah memiliki jadwal, proses akan dihentikan.
        </div>

        <form method="POST" action="{{ route('admin.generator-jadwal.run') }}"
              onsubmit="return confirm('Jalankan generator jadwal sekarang?')">
            @csrf
            <button type="submit" class="btn btn-primary">
                Jalankan Generator Jadwal
            </button>
        </form>
    </div>

    @if (session()->has('generator_output'))
        <div class="sk-feature-card" style="padding:24px;margin-top:20px;">
            <h3>Hasil Eksekusi</h3>
            <p>
                Status:
                <strong style="color:{{ session('generator_success') ? '#15803d' : '#b91c1c' }};">
                    {{ session('generator_success') ? 'Berhasil' : 'Gagal' }}
                </strong>
            </p>
            <pre style="white-space:pre-wrap;overflow-x:auto;background:#0f172a;color:#e2e8f0;padding:18px;border-radius:10px;">{{ session('generator_output') }}</pre>
        </div>
    @endif

    <div style="margin-top:20px;">
        <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">
            Lihat Daftar Jadwal
        </a>
    </div>
</div>
@endsection
