@extends('layouts.app')

@section('title', 'Pengisian FRS')
@section('page_title', 'Pengisian FRS / KRS')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-info{background:#f3f7fd;border-radius:11px;padding:17px;color:#43516a}
.module-table-wrap{overflow-x:auto}
.module-table{width:100%;border-collapse:collapse;min-width:800px}
.module-table th,.module-table td{padding:12px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px}
.module-table th{background:#f5f7fb;color:#53627a}
.module-alert{padding:15px;border-radius:10px;font-size:13px}
.module-warning{background:#fff4dc;color:#805b0b}
.module-success{background:#e5f8ed;color:#176b39}
.module-error{background:#ffe9e9;color:#a32020}
.module-button{border:0;border-radius:8px;padding:11px 17px;background:#315fa8;color:#fff;font-weight:600;cursor:pointer}
.module-button:disabled{background:#9ca3af;cursor:not-allowed}
.module-muted{color:#718096;font-size:13px}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Pengisian FRS / KRS</h2>
            <p>Pilih mata kuliah sesuai semester dan ajukan rencana studi kepada dosen wali.</p>
        </div>
    </section>

    <section class="module-info">
        <strong>{{ $mahasiswa->nama_lengkap }}</strong><br>
        NIM: {{ $mahasiswa->nim }}<br>
        Semester: {{ $mahasiswa->semester_aktif }}<br>
        Periode: {{ $periode->kode_periode ?? '-' }}
    </section>

    @if(session('success'))
        <div class="module-alert module-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="module-alert module-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="module-alert module-error">
            <strong>Periksa kembali pengajuan Anda:</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(!$frsDibuka)
        <section class="module-alert module-warning">
            <strong>FRS Belum Dapat Diakses</strong>
            <p>Silakan lunasi seluruh tagihan pada periode akademik aktif. FRS akan terbuka setelah pembayaran diverifikasi oleh admin.</p>
            <a href="{{ route('mahasiswa.pembayaran.index') }}">Lihat Tagihan dan Pembayaran</a>
        </section>
    @else
        <div class="module-alert module-success">
            Pembayaran sudah lunas. Pengisian FRS dapat dilakukan.
        </div>
    @endif

    @if($frs)
        <section class="module-card">
            <h3 style="margin-top:0">Status Pengajuan FRS</h3>
            <strong>{{ strtoupper($frs->status) }}</strong>
            <p>Total SKS: {{ $frs->total_sks }}</p>
            @if($frs->catatan_penolakan)
                <p>Catatan dosen wali: {{ $frs->catatan_penolakan }}</p>
            @endif
        </section>
    @endif

    @if($frsDibuka)
        <form method="POST" action="{{ route('mahasiswa.frs.store') }}">
            @csrf
            <section class="module-card">
                <h3 style="margin-top:0">Pilih Mata Kuliah</h3>
                <p class="module-muted">
                    Pilih mata kuliah sesuai semester. Maksimal 24 SKS. Jadwal yang bertabrakan akan ditolak oleh sistem.
                </p>

                <div class="module-table-wrap">
                    <table class="module-table">
                        <thead>
                        <tr>
                            <th>Pilih</th>
                            <th>Kode</th>
                            <th>Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Dosen</th>
                            <th>Hari</th>
                            <th>Waktu</th>
                            <th>Ruangan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($jadwal as $item)
                            <tr>
                                <td>
                                    <input type="checkbox" name="jadwal_ids[]" value="{{ $item->id }}"
                                        {{ in_array($item->id, old('jadwal_ids', $frs ? $frs->frsDetail->pluck('jadwal_id')->all() : [])) ? 'checked' : '' }}
                                        {{ $frs && in_array($frs->status, ['menunggu','disetujui']) ? 'disabled' : '' }}>
                                </td>
                                <td>{{ $item->kode_mk }}</td>
                                <td>{{ $item->nama_mk }}</td>
                                <td>{{ $item->sks }}</td>
                                <td>{{ $item->nama_dosen }}</td>
                                <td>{{ ucfirst($item->hari) }}</td>
                                <td>{{ substr($item->jam_mulai,0,5) }}–{{ substr($item->jam_selesai,0,5) }}</td>
                                <td>{{ $item->kode_ruang }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" style="text-align:center;padding:22px">
                                    Belum ada jadwal untuk semester Anda.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if(!$frs || !in_array($frs->status, ['menunggu','disetujui']))
                    <button class="module-button" type="submit" style="margin-top:18px">
                        Ajukan FRS ke Dosen Wali
                    </button>
                @else
                    <p class="module-muted" style="margin-top:18px">
                        FRS sedang menunggu persetujuan atau sudah disetujui dosen wali.
                    </p>
                @endif
            </section>
        </form>
    @endif
</div>
@endsection
