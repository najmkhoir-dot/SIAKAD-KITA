@extends('layouts.app')

@section('title', 'Mode Simulasi Admin')
@section('page_title', 'Mode Simulasi Admin')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Mode Simulasi Admin</h2>
            <p>Pilih akun mahasiswa atau dosen untuk mencoba seluruh fitur tanpa login ulang.</p>
        </div>
    </section>

    <div class="sk-card-grid">
        <section class="sk-feature-card">
            <div class="sk-card-icon">🎓</div>
            <h3>Simulasi Mahasiswa</h3>
            <p>Mencoba pembayaran, pengajuan FRS, jadwal kuliah, dan peminjaman ruangan.</p>

            <form method="POST" action="{{ route('admin.mode-simulasi.aktifkan') }}">
                @csrf
                <input type="hidden" name="role" value="mahasiswa">

                <label for="sim-mahasiswa">Pilih mahasiswa</label>
                <select id="sim-mahasiswa" name="profile_id" required
                    style="width:100%;padding:10px;margin:8px 0 14px;border:1px solid #cbd5e1;border-radius:8px">
                    <option value="">-- Pilih mahasiswa --</option>
                    @foreach ($mahasiswa as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nim }} - {{ $item->nama_lengkap }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Masuk Mode Mahasiswa</button>
            </form>
        </section>

        <section class="sk-feature-card">
            <div class="sk-card-icon">👨‍🏫</div>
            <h3>Simulasi Dosen</h3>
            <p>Mencoba validasi FRS, penolakan FRS, dan jadwal mengajar.</p>

            <form method="POST" action="{{ route('admin.mode-simulasi.aktifkan') }}">
                @csrf
                <input type="hidden" name="role" value="dosen">

                <label for="sim-dosen">Pilih dosen</label>
                <select id="sim-dosen" name="profile_id" required
                    style="width:100%;padding:10px;margin:8px 0 14px;border:1px solid #cbd5e1;border-radius:8px">
                    <option value="">-- Pilih dosen --</option>
                    @foreach ($dosen as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nidn }} - {{ $item->nama_lengkap }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary">Masuk Mode Dosen</button>
            </form>
        </section>
    </div>

    <p style="margin-top:18px;color:#64748b;font-size:13px">
        Data simulasi menggunakan identitas akun yang dipilih. Akun admin tetap tidak berubah.
    </p>
</div>
@endsection
