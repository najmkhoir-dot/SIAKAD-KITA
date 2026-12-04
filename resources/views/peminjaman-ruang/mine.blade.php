@extends('layouts.app')

@section('title', 'Peminjaman Saya')
@section('page_title', 'Riwayat Peminjaman Saya')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-table-wrap{overflow-x:auto}
.module-table{width:100%;border-collapse:collapse;min-width:850px}
.module-table th,.module-table td{padding:12px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px;vertical-align:top}
.module-table th{background:#f5f7fb;color:#53627a;white-space:nowrap}
.module-status{display:inline-block;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700;background:#fff4dc;color:#946200}
.module-status.disetujui{background:#e5f8ed;color:#176b39}
.module-status.ditolak{background:#ffe9e9;color:#a32020}
.module-status.menunggu{background:#fff4dc;color:#946200}
.module-empty{text-align:center;padding:25px;color:#718096}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Riwayat Peminjaman Ruangan</h2>
            <p>Pantau status seluruh pengajuan peminjaman ruangan yang pernah Anda lakukan.</p>
        </div>
    </section>

    <section class="module-card">
        <div style="display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap">
            <h3 style="margin:0">Daftar Pengajuan Saya</h3>
            <a href="{{ route('peminjaman-ruang.create') }}" class="sk-card-action">Ajukan Peminjaman</a>
        </div>

        <div class="module-table-wrap" style="margin-top:18px">
            <table class="module-table">
                <thead>
                <tr>
                    <th>No.</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                    <th>Jumlah Peserta</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                </tr>
                </thead>
                <tbody>
                @forelse($peminjaman as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}</td>
                        <td>
                            {{ $item->ruang->kode_ruang ?? '-' }}<br>
                            {{ $item->ruang->nama_ruang ?? '-' }}
                        </td>
                        <td>{{ $item->tanggal_peminjaman->format('d-m-Y') }}</td>
                        <td>{{ substr($item->jam_mulai,0,5) }}–{{ substr($item->jam_selesai,0,5) }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>{{ $item->jumlah_peserta }} orang</td>
                        <td>
                            <span class="module-status {{ $item->status }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>{{ $item->catatan_admin ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="module-empty">
                            Anda belum pernah mengajukan peminjaman ruangan.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px">
            {{ $peminjaman->links() }}
        </div>
    </section>
</div>
@endsection
