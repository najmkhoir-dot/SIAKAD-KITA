@extends('layouts.app')

@section('title', 'Program Studi')
@section('page_title', 'Data Program Studi')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Data Program Studi</h2>
            <p>Kelola data program studi yang terdaftar di SIAKAD-KITA.</p>
        </div>
    </section>

    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
            <h3>Daftar Program Studi</h3>
            <a href="{{ route('admin.program-studi.create') }}" class="sk-card-action">+ Tambah Program Studi</a>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f3f6fa;text-align:left;">
                        <th style="padding:13px;">No.</th>
                        <th style="padding:13px;">Kode Prodi</th>
                        <th style="padding:13px;">Nama Program Studi</th>
                        <th style="padding:13px;">Jenjang</th>
                        <th style="padding:13px;">Status</th>
                        <th style="padding:13px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programStudis as $programStudi)
                    <tr style="border-bottom:1px solid #e5eaf0;">
                        <td style="padding:13px;">{{ $loop->iteration }}</td>
                        <td style="padding:13px;">{{ $programStudi->kode_prodi }}</td>
                        <td style="padding:13px;">{{ $programStudi->nama_prodi }}</td>
                        <td style="padding:13px;">{{ $programStudi->jenjang }}</td>
                        <td style="padding:13px;">{{ ucfirst($programStudi->status) }}</td>
                        <td style="padding:13px;white-space:nowrap;">
                            <a href="{{ route('admin.program-studi.show', $programStudi->id) }}">Detail</a> |
                            <a href="{{ route('admin.program-studi.edit', $programStudi->id) }}">Edit</a> |
                            <form action="{{ route('admin.program-studi.destroy', $programStudi->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus program studi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:0;background:none;color:#dc2626;cursor:pointer;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" style="padding:20px;text-align:center;">Belum ada data program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
