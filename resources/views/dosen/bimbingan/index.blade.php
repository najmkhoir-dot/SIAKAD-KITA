@extends('layouts.app')

@section('title', 'Pengajuan Bimbingan')
@section('page_title', 'Pengajuan Bimbingan Mahasiswa')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <h2>Pengajuan Bimbingan Mahasiswa</h2>
        <p>Kelola permohonan konsultasi dari mahasiswa bimbingan Anda.</p>
    </div>

    @forelse ($pengajuan as $item)
        <div class="sk-feature-card" style="padding:22px;margin-bottom:18px;">
            <div style="display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;">
                <div>
                    <h3 style="margin:0;">{{ $item->mahasiswa->nama_lengkap }}</h3>
                    <p style="margin:5px 0;color:#64748b;">NIM: {{ $item->mahasiswa->nim }}</p>
                    <p><strong>Topik:</strong> {{ $item->topik }}</p>
                    <p><strong>Keterangan:</strong> {{ $item->keterangan ?? '-' }}</p>
                    <p><strong>Usulan waktu:</strong>
                        {{ $item->tanggal_usulan?->format('d-m-Y') ?? '-' }}
                        {{ $item->jam_usulan ? substr($item->jam_usulan, 0, 5) : '' }}
                    </p>
                    <p><strong>Status:</strong> {{ ucfirst($item->status) }}</p>
                </div>

                @if ($item->status === 'menunggu')
                    <form method="POST" action="{{ route('dosen.bimbingan.update', $item) }}"
                          style="min-width:260px;flex:1;max-width:420px;">
                        @csrf
                        @method('PATCH')

                        <label>Keputusan</label>
                        <select name="status" class="form-control" required>
                            <option value="disetujui">Setujui</option>
                            <option value="ditolak">Tolak</option>
                        </select>

                        <label style="display:block;margin-top:10px;">Tanggal Bimbingan</label>
                        <input type="date" name="tanggal_bimbingan" class="form-control">

                        <label style="display:block;margin-top:10px;">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control">

                        <label style="display:block;margin-top:10px;">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control">

                        <label style="display:block;margin-top:10px;">Catatan Dosen</label>
                        <textarea name="catatan_dosen" class="form-control" rows="2"></textarea>

                        <button class="btn btn-primary" style="margin-top:12px;">Simpan Keputusan</button>
                    </form>
                @elseif ($item->status === 'disetujui')
                    <form method="POST" action="{{ route('dosen.bimbingan.update', $item) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <input type="hidden" name="catatan_dosen" value="{{ $item->catatan_dosen }}">
                        <button class="btn btn-primary">Tandai Selesai</button>
                    </form>
                @endif
            </div>

            @if ($item->catatan_dosen)
                <p><strong>Catatan dosen:</strong> {{ $item->catatan_dosen }}</p>
            @endif
        </div>
    @empty
        <div class="sk-feature-card" style="padding:25px;text-align:center;">
            Belum ada pengajuan bimbingan mahasiswa.
        </div>
    @endforelse

    {{ $pengajuan->links() }}
</div>
@endsection
