@extends('layouts.app')

@section('title', 'Tagihan dan Pembayaran')
@section('page_title', 'Tagihan dan Pembayaran')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-info{background:#f3f7fd;border-radius:11px;padding:17px;color:#43516a}
.module-button{border:0;border-radius:8px;padding:10px 16px;background:#315fa8;color:#fff;font-weight:600;font-size:12px;cursor:pointer}
.module-field{padding:10px 12px;border:1px solid #dce3ed;border-radius:8px;background:#fff;font-size:13px}
.module-status{display:inline-block;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700;background:#fff4dc;color:#946200}
.module-paid{background:#e5f8ed;color:#176b39}
.module-rejected{background:#ffe9e9;color:#a32020}
.module-muted{color:#718096;font-size:13px}
.module-divider{border:0;border-top:1px solid #edf0f5;margin:17px 0}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Tagihan dan Pembayaran</h2>
            <p>Periksa tagihan akademik dan ajukan pembayaran melalui metode simulasi.</p>
        </div>
    </section>

    <section class="module-info">
        <strong>{{ $mahasiswa->nama_lengkap }}</strong><br>
        NIM: {{ $mahasiswa->nim }}
    </section>

    @if(session('success'))
        <div class="module-alert module-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="module-alert module-error">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="module-alert module-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @forelse($tagihan as $item)
        <section class="module-card">
            <div style="display:flex;justify-content:space-between;gap:12px;align-items:flex-start;flex-wrap:wrap">
                <div>
                    <h3 style="margin:0 0 8px">{{ $item->jenis_tagihan }}</h3>
                    <p class="module-muted" style="margin:0">Kode tagihan: {{ $item->kode_tagihan }}</p>
                </div>
                <span class="module-status {{ $item->status === 'lunas' ? 'module-paid' : '' }}">
                    {{ strtoupper(str_replace('_',' ',$item->status)) }}
                </span>
            </div>

            <h2 style="color:#315fa8;margin:18px 0">
                Rp{{ number_format($item->nominal,0,',','.') }}
            </h2>

            <p class="module-muted">
                Periode: {{ $item->periodeAkademik->kode_periode ?? '-' }}<br>
                Jatuh tempo: {{ $item->tanggal_jatuh_tempo?->format('d-m-Y') ?? '-' }}
            </p>

            @if($item->keterangan)
                <p>{{ $item->keterangan }}</p>
            @endif

            @foreach($item->pembayaran as $transaksi)
                <hr class="module-divider">
                <p><strong>Riwayat Transaksi</strong></p>
                <p class="module-muted">
                    Kode transaksi: {{ $transaksi->kode_transaksi }}<br>
                    Metode: {{ str_replace('_',' ',$transaksi->metode_pembayaran) }}<br>
                    Status: {{ strtoupper($transaksi->status) }}
                </p>
                @if($transaksi->keterangan)
                    <p class="module-muted">Catatan: {{ $transaksi->keterangan }}</p>
                @endif
            @endforeach

            @php
                $menunggu = $item->pembayaran->contains('status', 'menunggu');
            @endphp

            <hr class="module-divider">

            @if($item->status === 'belum_lunas' && !$menunggu)
                <form method="POST" action="{{ route('mahasiswa.pembayaran.store', $item->id) }}"
                      style="display:flex;gap:12px;align-items:end;flex-wrap:wrap">
                    @csrf
                    <div>
                        <label for="metode_pembayaran_{{ $item->id }}"
                               style="display:block;margin-bottom:7px;font-size:13px;font-weight:600">
                            Metode pembayaran simulasi
                        </label>
                        <select class="module-field" name="metode_pembayaran"
                                id="metode_pembayaran_{{ $item->id }}" required>
                            <option value="transfer_simulasi">Transfer bank (simulasi)</option>
                            <option value="qr_simulasi">QR pembayaran (simulasi)</option>
                            <option value="tunai_simulasi">Tunai (simulasi)</option>
                        </select>
                    </div>
                    <button type="submit" class="module-button">Ajukan Pembayaran</button>
                </form>
            @elseif($menunggu)
                <span class="module-status">Pembayaran menunggu verifikasi admin</span>
            @else
                <span class="module-status module-paid">Tagihan sudah lunas</span>
            @endif
        </section>
    @empty
        <section class="module-card">
            <p class="module-muted">Belum ada tagihan untuk akun mahasiswa ini.</p>
        </section>
    @endforelse
</div>
@endsection
