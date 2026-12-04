@extends('layouts.app')

@section('title', 'Manajemen Pembayaran')
@section('page_title', 'Manajemen Pembayaran')

@push('head')
<style>
    .payment-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(25, 45, 80, .04);
    }

    .payment-card h3 {
        margin: 0 0 18px;
        color: #24334d;
        font-size: 17px;
        font-weight: 700;
    }

    .payment-description {
        color: #718096;
        font-size: 13px;
        margin: -10px 0 18px;
    }

    .payment-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .payment-field {
        margin-bottom: 15px;
    }

    .payment-field label {
        display: block;
        margin-bottom: 7px;
        color: #43516a;
        font-size: 13px;
        font-weight: 600;
    }

    .payment-field input,
    .payment-field select,
    .payment-field textarea {
        width: 100%;
        box-sizing: border-box;
        padding: 11px 12px;
        border: 1px solid #dce3ed;
        border-radius: 9px;
        background: #fff;
        color: #29364d;
        font: inherit;
        font-size: 13px;
    }

    .payment-field input:focus,
    .payment-field select:focus,
    .payment-field textarea:focus {
        outline: none;
        border-color: #4776c8;
        box-shadow: 0 0 0 3px rgba(71, 118, 200, .10);
    }

    .payment-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
    }

    .payment-table th {
        padding: 13px 12px;
        background: #f5f7fb;
        color: #53627a;
        font-size: 12px;
        font-weight: 700;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #e6ebf2;
    }

    .payment-table td {
        padding: 13px 12px;
        color: #43516a;
        font-size: 13px;
        border-bottom: 1px solid #edf0f5;
        vertical-align: middle;
    }

    .payment-table tbody tr:hover {
        background: #fafbfd;
    }

    .payment-button {
        display: inline-block;
        padding: 9px 14px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .payment-primary {
        background: #315fa8;
    }

    .payment-primary:hover {
        background: #254d8b;
    }

    .payment-approve {
        background: #16834a;
    }

    .payment-reject {
        background: #c43b3b;
    }

    .payment-action-form {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 9px;
    }

    .payment-action-form input {
        width: 160px;
        max-width: 100%;
        padding: 8px 9px;
        border: 1px solid #dce3ed;
        border-radius: 7px;
        font-size: 12px;
    }

    .payment-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eef2f8;
        color: #53627a;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-status.status-lunas,
    .payment-status.status-disetujui {
        background: #e5f8ed;
        color: #176b39;
    }

    .payment-status.status-menunggu {
        background: #fff4dc;
        color: #946200;
    }

    .payment-status.status-ditolak {
        background: #ffe9e9;
        color: #a32020;
    }

    .payment-empty {
        padding: 25px !important;
        color: #8994a6 !important;
        text-align: center;
    }

    .payment-code {
        color: #315fa8;
        font-weight: 700;
        white-space: nowrap;
    }

    @media (max-width: 700px) {
        .payment-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .payment-card {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')
<div class="sk-dashboard payment-page">

    <section class="sk-hero">
        <div>
            <h2>Manajemen Pembayaran</h2>
            <p>Kelola tagihan mahasiswa dan verifikasi transaksi pembayaran akademik.</p>
        </div>
    </section>

    <section class="payment-card">
        <h3>Buat Tagihan Mahasiswa</h3>
        <p class="payment-description">
            Buat tagihan baru untuk mahasiswa yang terdaftar di SIAKAD-KITA.
        </p>

        <form method="POST" action="{{ route('admin.pembayaran.tagihan.store') }}">
            @csrf

            <div class="payment-field">
                <label for="mahasiswa_id">Mahasiswa</label>
                <select name="mahasiswa_id" id="mahasiswa_id" required>
                    <option value="">Pilih mahasiswa</option>
                    @foreach($mahasiswa as $mhs)
                        <option value="{{ $mhs->id }}"
                            {{ old('mahasiswa_id') == $mhs->id ? 'selected' : '' }}>
                            {{ $mhs->nim }} - {{ $mhs->nama_lengkap }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="payment-grid">
                <div class="payment-field">
                    <label for="jenis_tagihan">Jenis Tagihan</label>
                    <input
                        type="text"
                        name="jenis_tagihan"
                        id="jenis_tagihan"
                        maxlength="50"
                        placeholder="Contoh: UKT Semester"
                        value="{{ old('jenis_tagihan') }}"
                        required
                    >
                </div>

                <div class="payment-field">
                    <label for="nominal">Nominal (Rp)</label>
                    <input
                        type="number"
                        name="nominal"
                        id="nominal"
                        min="1"
                        step="1"
                        placeholder="3000000"
                        value="{{ old('nominal') }}"
                        required
                    >
                </div>

                <div class="payment-field">
                    <label for="tanggal_terbit">Tanggal Terbit</label>
                    <input
                        type="date"
                        name="tanggal_terbit"
                        id="tanggal_terbit"
                        value="{{ old('tanggal_terbit', date('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="payment-field">
                    <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
                    <input
                        type="date"
                        name="tanggal_jatuh_tempo"
                        id="tanggal_jatuh_tempo"
                        value="{{ old('tanggal_jatuh_tempo') }}"
                    >
                </div>
            </div>

            <div class="payment-field">
                <label for="keterangan">Keterangan</label>
                <textarea
                    name="keterangan"
                    id="keterangan"
                    rows="3"
                    placeholder="Tambahkan keterangan tagihan jika diperlukan"
                >{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="payment-button payment-primary">
                Buat Tagihan
            </button>
        </form>
    </section>

    <section class="payment-card">
        <h3>Daftar Tagihan</h3>
        <p class="payment-description">
            Informasi seluruh tagihan yang telah dibuat oleh admin.
        </p>

        <div class="payment-table-wrap">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Kode Tagihan</th>
                        <th>Mahasiswa</th>
                        <th>Jenis Tagihan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tagihan as $item)
                        @php
                            $statusTagihan = strtolower($item->status ?? '');
                        @endphp
                        <tr>
                            <td>
                                <span class="payment-code">{{ $item->kode_tagihan }}</span>
                            </td>
                            <td>{{ $item->mahasiswa->nama_lengkap ?? '-' }}</td>
                            <td>{{ $item->jenis_tagihan }}</td>
                            <td>Rp{{ number_format($item->nominal, 0, ',', '.') }}</td>
                            <td>
                                <span class="payment-status status-{{ $statusTagihan }}">
                                    {{ strtoupper(str_replace('_', ' ', $statusTagihan)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="payment-empty">
                                Belum ada tagihan yang dibuat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="payment-card">
        <h3>Verifikasi Transaksi Pembayaran</h3>
        <p class="payment-description">
            Periksa transaksi mahasiswa dan lakukan persetujuan atau penolakan pembayaran.
        </p>

        <div class="payment-table-wrap">
            <table class="payment-table">
                <thead>
                    <tr>
                        <th>Kode Transaksi</th>
                        <th>Mahasiswa</th>
                        <th>Tagihan</th>
                        <th>Nominal</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayaran as $item)
                        @php
                            $statusPembayaran = strtolower($item->status ?? '');
                        @endphp
                        <tr>
                            <td>
                                <span class="payment-code">{{ $item->kode_transaksi }}</span>
                            </td>
                            <td>{{ $item->tagihan->mahasiswa->nama_lengkap ?? '-' }}</td>
                            <td>{{ $item->tagihan->jenis_tagihan ?? '-' }}</td>
                            <td>Rp{{ number_format($item->nominal_bayar, 0, ',', '.') }}</td>
                            <td>{{ str_replace('_', ' ', $item->metode_pembayaran) }}</td>
                            <td>
                                <span class="payment-status status-{{ $statusPembayaran }}">
                                    {{ strtoupper(str_replace('_', ' ', $statusPembayaran)) }}
                                </span>
                            </td>
                            <td>
                                @if($item->status === 'menunggu')
                                    <form
                                        method="POST"
                                        action="{{ route('admin.pembayaran.setujui', $item->id) }}"
                                        class="payment-action-form"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="payment-button payment-approve">
                                            Setujui
                                        </button>
                                    </form>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.pembayaran.tolak', $item->id) }}"
                                        class="payment-action-form"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menolak pembayaran ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="text"
                                            name="keterangan"
                                            placeholder="Alasan penolakan"
                                            required
                                        >
                                        <button type="submit" class="payment-button payment-reject">
                                            Tolak
                                        </button>
                                    </form>
                                @else
                                    <span class="payment-status">Sudah diproses</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="payment-empty">
                                Belum ada transaksi pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
