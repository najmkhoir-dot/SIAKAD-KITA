@extends('layouts.app')

@section('title', 'Jadwal Kuliah')
@section('page_title', 'Jadwal Kuliah')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-info{background:#f3f7fd;border-radius:11px;padding:17px;color:#43516a}
.module-table-wrap{overflow-x:auto}
.module-table{width:100%;border-collapse:collapse;min-width:750px}
.module-table th,.module-table td{padding:12px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px}
.module-table th{background:#f5f7fb;color:#53627a;white-space:nowrap}
.module-empty{padding:22px;text-align:center;color:#718096}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Jadwal Kuliah Saya</h2>
            <p>Lihat jadwal perkuliahan berdasarkan FRS yang telah disetujui.</p>
        </div>
    </section>

    <section class="module-info">
        <strong>{{ $mahasiswa->nama_lengkap }}</strong><br>
        NIM: {{ $mahasiswa->nim }}<br>
        Semester aktif: {{ $mahasiswa->semester_aktif }}<br>
        Periode akademik: {{ $periode->kode_periode ?? 'Belum ada periode aktif' }}
    </section>

    <section class="module-card">
        <h3 style="margin-top:0">Daftar Jadwal Kuliah</h3>
        @if($jadwal->isEmpty())
            <div class="module-empty">Belum ada jadwal kuliah untuk semester dan periode akademik Anda.</div>
        @else
            <div class="module-table-wrap">
                <table class="module-table">
                    <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode MK</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen</th>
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
                            <td>{{ $item->sks }}</td>
                            <td>{{ $item->nama_dosen }}</td>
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
