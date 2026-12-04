@extends('layouts.app')

@section('title', 'Detail Program Studi')
@section('page_title', 'Detail Program Studi')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Detail Program Studi</h2>
            <p>Informasi lengkap program studi.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <table style="width:100%;border-collapse:collapse;">
            <tr><th style="padding:14px;text-align:left;width:220px;">Kode Prodi</th><td style="padding:14px;">{{ $programStudi->kode_prodi }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Nama Prodi</th><td style="padding:14px;">{{ $programStudi->nama_prodi }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Jenjang</th><td style="padding:14px;">{{ $programStudi->jenjang }}</td></tr>
            <tr><th style="padding:14px;text-align:left;">Status</th><td style="padding:14px;">{{ ucfirst($programStudi->status) }}</td></tr>
        </table>
        <div style="display:flex;gap:12px;margin-top:24px;">
            <a href="{{ route('admin.program-studi.edit', $programStudi->id) }}" class="sk-card-action">Edit Data</a>
            <a href="{{ route('admin.program-studi.index') }}">Kembali</a>
        </div>
    </section>
</div>
@endsection
