@extends('layouts.app')

@section('title', 'Periode Akademik')
@section('page_title', 'Periode Akademik')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Periode Akademik</h2>
            <p>Kelola tahun akademik dan semester perkuliahan.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
            <h3>Daftar Periode Akademik</h3>
            <a href="{{ route('admin.periode-akademik.create') }}" class="sk-card-action">+ Tambah Periode</a>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f3f6fa;text-align:left;">
                        <th style="padding:13px;">No.</th>
                        <th style="padding:13px;">Kode Periode</th>
                        <th style="padding:13px;">Tahun Akademik</th>
                        <th style="padding:13px;">Semester</th>
                        <th style="padding:13px;">Tanggal Mulai</th>
                        <th style="padding:13px;">Tanggal Selesai</th>
                        <th style="padding:13px;">Status</th>
                        <th style="padding:13px;">Periode Aktif</th>
                        <th style="padding:13px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($periodeAkademiks as $periodeAkademik)
                    <tr style="border-bottom:1px solid #e5eaf0;">
                        <td style="padding:13px;">{{ $loop->iteration }}</td>
                        <td style="padding:13px;">{{ $periodeAkademik->kode_periode }}</td>
                        <td style="padding:13px;">{{ $periodeAkademik->tahun_akademik }}</td>
                        <td style="padding:13px;">{{ ucfirst($periodeAkademik->semester) }}</td>
                        <td style="padding:13px;">{{ $periodeAkademik->tanggal_mulai?->format('d-m-Y') }}</td>
                        <td style="padding:13px;">{{ $periodeAkademik->tanggal_selesai?->format('d-m-Y') }}</td>
                        <td style="padding:13px;">{{ ucfirst(str_replace('_', ' ', $periodeAkademik->status)) }}</td>
                        <td style="padding:13px;">{{ $periodeAkademik->is_active ? 'Ya' : 'Tidak' }}</td>
                        <td style="padding:13px;white-space:nowrap;">
                            <a href="{{ route('admin.periode-akademik.show', $periodeAkademik->id) }}">Detail</a> |
                            <a href="{{ route('admin.periode-akademik.edit', $periodeAkademik->id) }}">Edit</a> |
                            <form action="{{ route('admin.periode-akademik.destroy', $periodeAkademik->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus periode akademik ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:0;background:none;color:#dc2626;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" style="padding:20px;text-align:center;">Belum ada periode akademik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
