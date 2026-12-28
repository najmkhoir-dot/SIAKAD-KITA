@extends('layouts.app')

@section('title', 'Pengajuan Bimbingan')
@section('page_title', 'Pengajuan Bimbingan')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Pengajuan Bimbingan Akademik</h2>
            <p>Ajukan konsultasi akademik kepada dosen wali Anda.</p>
            <p>Dosen Wali:
                <strong>{{ $mahasiswa->dosenWali->nama_lengkap ?? 'Belum ditentukan' }}</strong>
            </p>
        </div>
    </div>

    <div class="sk-feature-card" style="padding:22px;margin-bottom:22px;">
        <h3>Form Pengajuan</h3>

        @if ($mahasiswa->dosen_wali_id)
            <form method="POST" action="{{ route('mahasiswa.bimbingan.store') }}">
                @csrf
                <div style="margin:14px 0;">
                    <label>Topik Bimbingan</label>
                    <input name="topik" class="form-control" required maxlength="150"
                           value="{{ old('topik') }}" placeholder="Contoh: Konsultasi KRS">
                </div>

                <div style="margin:14px 0;">
                    <label>Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="3"
                              placeholder="Jelaskan keperluan bimbingan">{{ old('keterangan') }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;">
                    <div>
                        <label>Usulan Tanggal</label>
                        <input type="date" name="tanggal_usulan" class="form-control"
                               min="{{ date('Y-m-d') }}" value="{{ old('tanggal_usulan') }}">
                    </div>
                    <div>
                        <label>Usulan Jam</label>
                        <input type="time" name="jam_usulan" class="form-control"
                               value="{{ old('jam_usulan') }}">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="margin-top:16px;">
                    Kirim Pengajuan
                </button>
            </form>
        @else
            <p>Anda belum memiliki dosen wali. Silakan hubungi admin akademik.</p>
        @endif
    </div>

    <div class="sk-feature-card" style="padding:22px;">
        <h3>Riwayat Pengajuan Bimbingan</h3>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Topik</th>
                        <th>Dosen Wali</th>
                        <th>Usulan</th>
                        <th>Jadwal</th>
                        <th>Status</th>
                        <th>Catatan Dosen</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($pengajuan as $item)
                    <tr>
                        <td>{{ $item->topik }}</td>
                        <td>{{ $item->dosen->nama_lengkap ?? '-' }}</td>
                        <td>
                            {{ $item->tanggal_usulan?->format('d-m-Y') ?? '-' }}
                            {{ $item->jam_usulan ? substr($item->jam_usulan, 0, 5) : '' }}
                        </td>
                        <td>
                            {{ $item->tanggal_bimbingan?->format('d-m-Y') ?? '-' }}
                            {{ $item->jam_mulai ? substr($item->jam_mulai, 0, 5) : '' }}
                        </td>
                        <td>{{ ucfirst($item->status) }}</td>
                        <td>{{ $item->catatan_dosen ?? '-' }}</td>
                        <td>
                            @if ($item->status === 'menunggu')
                                <form method="POST" action="{{ route('mahasiswa.bimbingan.cancel', $item) }}"
                                      onsubmit="return confirm('Batalkan pengajuan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-secondary btn-sm">Batalkan</button>
                                </form>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;">Belum ada pengajuan bimbingan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection
