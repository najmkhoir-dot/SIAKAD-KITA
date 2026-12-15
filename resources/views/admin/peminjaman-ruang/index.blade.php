@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman Ruang')
@section('page_title', 'Persetujuan Peminjaman Ruang')

@push('head')
<style>
    .booking-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .booking-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .04);
    }

    .booking-card h3 {
        margin: 0 0 7px;
        color: #24334d;
        font-size: 17px;
        font-weight: 700;
    }

    .booking-description {
        color: #718096;
        font-size: 13px;
        margin: 0 0 20px;
        line-height: 1.6;
    }

    .booking-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 18px;
    }

    .booking-count {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        background: #eef4fb;
        color: #315fa8;
        font-size: 12px;
        font-weight: 700;
    }

    .booking-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .booking-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .booking-table th {
        padding: 13px 12px;
        background: #f5f7fb;
        color: #53627a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e6ebf2;
    }

    .booking-table td {
        padding: 14px 12px;
        color: #43516a;
        font-size: 13px;
        border-bottom: 1px solid #edf0f5;
        vertical-align: top;
    }

    .booking-table tbody tr:hover {
        background: #fafbfd;
    }

    .booking-primary-text {
        color: #293b58;
        font-weight: 700;
    }

    .booking-secondary-text {
        display: block;
        margin-top: 4px;
        color: #8994a6;
        font-size: 11px;
    }

    .booking-room-code {
        color: #315fa8;
        font-weight: 700;
        white-space: nowrap;
    }

    .booking-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .booking-status.status-menunggu {
        background: #fff4dc;
        color: #946200;
    }

    .booking-status.status-disetujui {
        background: #e5f8ed;
        color: #176b39;
    }

    .booking-status.status-ditolak {
        background: #ffe9e9;
        color: #a32020;
    }

    .booking-status.status-lainnya {
        background: #eef2f8;
        color: #53627a;
    }

    .booking-action {
        min-width: 180px;
    }

    .booking-action-form {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        margin-bottom: 12px;
    }

    .booking-action-form input {
        width: 100%;
        box-sizing: border-box;
        padding: 9px 10px;
        border: 1px solid #dce3ed;
        border-radius: 8px;
        background: #fff;
        color: #29364d;
        font: inherit;
        font-size: 12px;
        outline: none;
    }

    .booking-action-form input:focus {
        border-color: #4776c8;
        box-shadow: 0 0 0 3px rgba(71, 118, 200, .10);
    }

    .booking-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 9px 13px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease;
    }

    .booking-approve {
        background: #16834a;
    }

    .booking-approve:hover {
        background: #126b3c;
    }

    .booking-reject {
        background: #c43b3b;
    }

    .booking-reject:hover {
        background: #a72c2c;
    }

    .booking-action-divider {
        border: 0;
        border-top: 1px solid #edf0f5;
        margin: 12px 0;
    }

    .booking-processed {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 8px;
        background: #f5f7fb;
        color: #718096;
        font-size: 11px;
        font-weight: 600;
    }

    .booking-empty {
        padding: 35px 20px !important;
        color: #8994a6 !important;
        text-align: center;
    }

    .booking-pagination {
        margin-top: 20px;
    }

    .booking-alert {
        padding: 12px 15px;
        border-radius: 9px;
        font-size: 13px;
        line-height: 1.6;
    }

    .booking-alert-success {
        color: #176b39;
        background: #e5f8ed;
        border: 1px solid #c5ebd3;
    }

    .booking-alert-error {
        color: #a32020;
        background: #ffe9e9;
        border: 1px solid #f5cccc;
    }

    @media (max-width: 700px) {
        .booking-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="sk-dashboard booking-page">

    <section class="sk-hero">
        <div>
            <h2>Persetujuan Peminjaman Ruang</h2>
            <p>
                Kelola pengajuan peminjaman ruangan dari mahasiswa dan dosen,
                serta lakukan verifikasi sebelum penggunaan ruangan.
            </p>
        </div>
    </section>

    @if(session('success'))
        <div class="booking-alert booking-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="booking-alert booking-alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="booking-alert booking-alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="booking-card">

        <div class="booking-summary">
            <div>
                <h3>Daftar Pengajuan Peminjaman</h3>
                <p class="booking-description">
                    Informasi pemohon, ruangan, jadwal, dan status pengajuan peminjaman.
                </p>
            </div>

            <span class="booking-count">
                {{ $peminjaman->total() }} Pengajuan
            </span>
        </div>

        <div class="booking-table-wrap">
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pemohon</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Peserta</th>
                        <th>Status</th>
                        <th>Catatan Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman as $item)
                        @php
                            $statusPeminjaman = strtolower($item->status ?? '');
                        @endphp

                        <tr>
                            <td>
                                {{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}
                            </td>

                            <td>
                                <span class="booking-primary-text">
                                    {{ $item->pemohon->name ?? '-' }}
                                </span>
                                <span class="booking-secondary-text">
                                    {{ $item->pemohon->email ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="booking-room-code">
                                    {{ $item->ruang->kode_ruang ?? '-' }}
                                </span>
                                <span class="booking-secondary-text">
                                    {{ $item->ruang->nama_ruang ?? '-' }}
                                </span>
                            </td>

                            <td style="white-space:nowrap;">
                                {{ $item->tanggal_peminjaman ? $item->tanggal_peminjaman->format('d-m-Y') : '-' }}
                            </td>

                            <td style="white-space:nowrap;">
                                {{ substr($item->jam_mulai, 0, 5) }}
                                -
                                {{ substr($item->jam_selesai, 0, 5) }}
                            </td>

                            <td>
                                {{ $item->keperluan }}
                            </td>

                            <td style="white-space:nowrap;">
                                {{ $item->jumlah_peserta }} orang
                            </td>

                            <td>
                                <span class="booking-status
                                    @if($statusPeminjaman === 'menunggu')
                                        status-menunggu
                                    @elseif($statusPeminjaman === 'disetujui')
                                        status-disetujui
                                    @elseif($statusPeminjaman === 'ditolak')
                                        status-ditolak
                                    @else
                                        status-lainnya
                                    @endif
                                ">
                                    {{ ucfirst($statusPeminjaman) }}
                                </span>
                            </td>

                            <td>
                                {{ $item->catatan_admin ?: '-' }}
                            </td>

                            <td class="booking-action">
                                @if($item->status === 'menunggu')

                                    <form
                                        method="POST"
                                        action="{{ route('admin.peminjaman-ruang.approve', $item->id) }}"
                                        class="booking-action-form"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menyetujui peminjaman ruang ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="catatan_admin"
                                            placeholder="Catatan (opsional)"
                                        >

                                        <button type="submit" class="booking-button booking-approve">
                                            Setujui Pengajuan
                                        </button>
                                    </form>

                                    <hr class="booking-action-divider">

                                    <form
                                        method="POST"
                                        action="{{ route('admin.peminjaman-ruang.reject', $item->id) }}"
                                        class="booking-action-form"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menolak peminjaman ruang ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="catatan_admin"
                                            placeholder="Alasan penolakan"
                                            required
                                        >

                                        <button type="submit" class="booking-button booking-reject">
                                            Tolak Pengajuan
                                        </button>
                                    </form>

                                @else
                                    <span class="booking-processed">
                                        Sudah diproses
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="booking-empty">
                                <strong>Belum ada pengajuan peminjaman ruang.</strong>
                                <br>
                                <span class="booking-secondary-text">
                                    Pengajuan dari mahasiswa dan dosen akan ditampilkan di sini.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="booking-pagination">
            {{ $peminjaman->links() }}
        </div>

    </section>
</div>
@endsection
