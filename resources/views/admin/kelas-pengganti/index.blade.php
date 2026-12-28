@extends('layouts.app')

@section('title', 'Kelola Kelas Pengganti')
@section('page_title', 'Persetujuan Kelas Pengganti')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <h2>Kelola Pengajuan Kelas Pengganti</h2>
        <p>Periksa dan proses pengajuan kelas pengganti dari dosen.</p>
    </div>

    <div class="sk-feature-card" style="padding:22px;">
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Dosen</th><th>Mata Kuliah</th><th>Tanggal</th>
                        <th>Waktu</th><th>Ruangan</th><th>Keterangan</th>
                        <th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pengajuan as $item)
                    <tr>
                        <td>{{ $item->dosen->nama_lengkap ?? '-' }}</td>
                        <td>{{ $item->jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                        <td>{{ $item->tanggal_pengganti->format('d-m-Y') }}</td>
                        <td>{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</td>
                        <td>{{ $item->ruang->nama_ruang ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>
                            @if ($item->status === 'menunggu')
                                <form method="POST" action="{{ route('admin.kelas-pengganti.approve', $item) }}" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-primary btn-sm">Setujui</button>
                                </form>

                                <form method="POST" action="{{ route('admin.kelas-pengganti.reject', $item) }}"
                                      style="display:inline;" onsubmit="return confirm('Tolak pengajuan ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="catatan_admin" value="Ditolak oleh admin akademik.">
                                    <button class="btn btn-secondary btn-sm">Tolak</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;">Belum ada pengajuan kelas pengganti.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection
