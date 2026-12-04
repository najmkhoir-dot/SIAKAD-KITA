@extends('layouts.app')

@section('title', 'Detail Periode Akademik')
@section('page_title', 'Detail Periode Akademik')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Detail Periode Akademik</h2>
            <p>Informasi lengkap periode akademik.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <table style="width:100%;border-collapse:collapse;">
            <tr><th style="padding:14px;text-align:left;width:220px;">Kode Periode</th><td style="padding:14px;">{{ $periodeAkademik->kode_periode }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Tahun Akademik</th><td style="padding:14px;">{{ $periodeAkademik->tahun_akademik }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Semester</th><td style="padding:14px;">{{ ucfirst($periodeAkademik->semester) }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Tanggal Mulai</th><td style="padding:14px;">{{ $periodeAkademik->tanggal_mulai?->format('d-m-Y') }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Tanggal Selesai</th><td style="padding:14px;">{{ $periodeAkademik->tanggal_selesai?->format('d-m-Y') }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Status</th><td style="padding:14px;">{{ ucfirst(str_replace('_', ' ', $periodeAkademik->status)) }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Periode Aktif</th><td style="padding:14px;">{{ $periodeAkademik->is_active ? 'Ya' : 'Tidak' }}</td></tr>
        </table>
        <div style="display:flex;gap:12px;margin-top:24px;">
            <a href="{{ route('admin.periode-akademik.edit', $periodeAkademik->id) }}" class="sk-card-action">Edit Data</a>
            <a href="{{ route('admin.periode-akademik.index') }}">Kembali</a>
        </div>
    </section>
</div>
@endsection
