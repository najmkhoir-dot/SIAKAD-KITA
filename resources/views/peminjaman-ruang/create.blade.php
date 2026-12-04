@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Ruangan')
@section('page_title', 'Ajukan Peminjaman Ruangan')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:15px}
.module-field{margin-bottom:15px}
.module-field label{display:block;margin-bottom:7px;color:#43516a;font-size:13px;font-weight:600}
.module-field input,.module-field select,.module-field textarea{width:100%;box-sizing:border-box;padding:11px 12px;border:1px solid #dce3ed;border-radius:9px;background:#fff;font:inherit;font-size:13px}
.module-button{border:0;border-radius:8px;padding:11px 17px;background:#315fa8;color:#fff;font-weight:600;cursor:pointer}
.module-info{padding:14px;border-radius:10px;background:#f3f7fd;color:#53627a;font-size:13px;margin-bottom:18px}
@media(max-width:650px){.module-grid{grid-template-columns:1fr;gap:0}.module-card{padding:16px}}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Form Pengajuan Peminjaman</h2>
            <p>Ajukan penggunaan ruangan untuk kegiatan akademik maupun kegiatan lainnya.</p>
        </div>
    </section>

    @if($errors->any())
        <div class="module-alert module-error">
            <strong>Pengajuan belum dapat diproses:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="module-card">
        <div class="module-info">
            Pengajuan akan berstatus menunggu sampai admin memberikan persetujuan.
            Pastikan tanggal dan waktu peminjaman sudah sesuai.
        </div>

        <form method="POST" action="{{ route('peminjaman-ruang.store') }}">
            @csrf

            <div class="module-field">
                <label for="ruang_id">Pilih Ruangan</label>
                <select name="ruang_id" id="ruang_id" required>
                    <option value="">Pilih ruangan</option>
                    @foreach($ruangan as $item)
                        <option value="{{ $item->id }}"
                            {{ old('ruang_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->kode_ruang }} - {{ $item->nama_ruang }}
                            (Kapasitas {{ $item->kapasitas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="module-grid">
                <div class="module-field">
                    <label for="tanggal_peminjaman">Tanggal Peminjaman</label>
                    <input type="date" name="tanggal_peminjaman" id="tanggal_peminjaman"
                           min="{{ now()->toDateString() }}"
                           value="{{ old('tanggal_peminjaman') }}" required>
                </div>

                <div class="module-field">
                    <label for="jumlah_peserta">Jumlah Peserta</label>
                    <input type="number" name="jumlah_peserta" id="jumlah_peserta"
                           min="1" value="{{ old('jumlah_peserta', 1) }}" required>
                </div>

                <div class="module-field">
                    <label for="jam_mulai">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai"
                           value="{{ old('jam_mulai') }}" required>
                </div>

                <div class="module-field">
                    <label for="jam_selesai">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai"
                           value="{{ old('jam_selesai') }}" required>
                </div>
            </div>

            <div class="module-field">
                <label for="keperluan">Keperluan Peminjaman</label>
                <textarea name="keperluan" id="keperluan" rows="4"
                          placeholder="Jelaskan tujuan penggunaan ruangan" required>{{ old('keperluan') }}</textarea>
            </div>

            <button type="submit" class="module-button">Kirim Permintaan Peminjaman</button>
        </form>
    </section>
</div>
@endsection
