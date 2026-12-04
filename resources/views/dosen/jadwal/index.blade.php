@extends('layouts.app')

@section('title', 'Jadwal Mengajar')
@section('page_title', 'Jadwal Mengajar')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-info{background:#f3f7fd;border-radius:11px;padding:17px;color:#43516a}
.module-table-wrap{overflow-x:auto}
.module-table{width:100%;border-collapse:collapse;min-width:800px}
.module-table th,.module-table td{padding:12px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px}
.module-table th{background:#f5f7fb;color:#53627a;white-space:nowrap}
.module-empty{padding:22px;text-align:center;color:#718096}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Jadwal Mengajar Saya</h2>
            <p>Informasi jadwal perkuliahan dan kelas yang menjadi tanggung jawab Anda.</p>
        </div>
    </section>

    <section class="module-info">
        <strong>{{ $dosen->nama_lengkap }}</strong><br>
        NIDN: {{ $dosen->nidn }}<br>
        Periode akademik: {{ $periode->kode_periode ?? 'Belum ada periode aktif' }}
    </section>

    <section class="module-card">
        <h3 style="margin-top:0">Daftar Jadwal Mengajar</h3>
        @if($jadwal->isEmpty())
            <div class="module-empty">Belum ada jadwal mengajar untuk periode akademik aktif.</div>
        @else
            <div class="module-table-wrap">
                <table class="module-table">
                    <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>Semester</th>
                        <th>SKS</th>
                        <th>Kelas</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($jadwal as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->kode_mk }}</td>
                            <td>{{ $item->nama_mk }}</td>
                            <td>{{ $item->semester_rekomendasi }}</td>
                            <td>{{ $item->sks }}</td>
                            <td>{{ $item->kode_kelas }}</td>
                            <td>{{ ucfirst($item->hari) }}</td>
                            <td>{{ substr($item->jam_mulai,0,5) }}–{{ substr($item->jam_selesai,0,5) }}</td>
                            <td>
                                <strong>{{ $item->nama_ruang ?? '-' }}</strong><br>
                                <small>{{ $item->kode_ruang ?? '-' }}</small>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
