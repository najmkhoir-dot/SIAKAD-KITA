@extends('layouts.app')

@section('title', 'Kelas Pengganti')
@section('page_title', 'Pengajuan Kelas Pengganti')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Pengajuan Kelas Pengganti</h2>
            <p>Ajukan perubahan jadwal perkuliahan kepada admin akademik.</p>
        </div>
    </div>

    <div class="sk-feature-card" style="padding:22px;margin-bottom:20px;">
        <h3>Form Pengajuan</h3>
        <form method="POST" action="{{ route('dosen.kelas-pengganti.store') }}">
            @csrf

            <label>Jadwal Mata Kuliah</label>
            <select name="jadwal_id" class="form-control" required>
                <option value="">Pilih jadwal</option>
                @foreach ($jadwal as $item)
                    <option value="{{ $item->id }}"
                        @selected(old('jadwal_id') == $item->id)>
                        {{ $item->mataKuliah->nama ?? 'Mata Kuliah' }}
                        ({{ $item->hari }})
                        ({{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }})
                    </option>
                @endforeach
            </select>

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-top:14px;">
                <div>
                    <label>Tanggal Pengganti</label>
                    <input type="date" name="tanggal_pengganti" class="form-control"
                           min="{{ date('Y-m-d') }}" value="{{ old('tanggal_pengganti') }}" required>
                </div>
                <div>
                    <label>Ruangan</label>
                    <select name="ruang_id" class="form-control" required>
                        <option value="">Pilih ruangan</option>
                        @foreach ($ruangan as $ruang)
                            <option value="{{ $ruang->id }}" @selected(old('ruang_id') == $ruang->id)>
                                {{ $ruang->kode_ruang }} - {{ $ruang->nama_ruang }}
                                ({{ $ruang->kapasitas }} orang)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" class="form-control" value="{{ old('jam_mulai') }}" required>
                </div>
                <div>
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" class="form-control" value="{{ old('jam_selesai') }}" required>
                </div>
            </div>

            <div style="margin-top:14px;">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan') }}</textarea>
            </div>

            <button class="btn btn-primary" style="margin-top:16px;">Kirim Pengajuan</button>
        </form>
    </div>

    <div class="sk-feature-card" style="padding:22px;">
        <h3>Riwayat Pengajuan</h3>
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Mata Kuliah</th><th>Tanggal</th><th>Waktu</th>
                        <th>Ruangan</th><th>Status</th><th>Keterangan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan as $item)
                        <tr>
                            <td>{{ $item->jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                            <td>{{ $item->tanggal_pengganti->format('d-m-Y') }}</td>
                            <td>{{ substr($item->jam_mulai, 0, 5) }}–{{ substr($item->jam_selesai, 0, 5) }}</td>
                            <td>{{ $item->ruang->nama_ruang ?? '-' }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                            <td>
                                @if ($item->status === 'menunggu')
                                    <form method="POST" action="{{ route('dosen.kelas-pengganti.cancel', $item) }}"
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
                        <tr><td colspan="7" style="text-align:center;">Belum ada pengajuan kelas pengganti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pengajuan->links() }}
    </div>
</div>
@endsection
