@extends('layouts.app')

@section('title', 'Validasi FRS')
@section('page_title', 'Validasi FRS Mahasiswa')

@push('head')
<style>
.module-page{display:flex;flex-direction:column;gap:20px}
.module-card{background:#fff;border:1px solid #e8edf5;border-radius:16px;padding:22px;box-shadow:0 3px 12px rgba(25,45,80,.04)}
.module-card h3{margin-top:0;color:#263751}
.module-info{background:#f3f7fd;border-radius:11px;padding:16px;color:#43516a}
.module-table-wrap{overflow-x:auto}
.module-table{width:100%;border-collapse:collapse;min-width:600px}
.module-table th,.module-table td{padding:12px;text-align:left;border-bottom:1px solid #edf0f5;font-size:13px}
.module-table th{background:#f5f7fb;color:#53627a}
.module-button{border:0;border-radius:8px;padding:10px 15px;color:white;font-weight:600;font-size:12px;cursor:pointer}
.module-approve{background:#16834a}.module-reject{background:#c43b3b}
.module-input{width:100%;box-sizing:border-box;padding:10px;border:1px solid #dce3ed;border-radius:8px;margin:7px 0 10px}
.module-status{display:inline-block;padding:5px 10px;border-radius:20px;background:#fff4dc;color:#946200;font-size:11px;font-weight:700}
.module-muted{color:#718096;font-size:13px}
@media(max-width:650px){.module-card{padding:16px}}
</style>
@endpush

@section('content')
<div class="sk-dashboard module-page">
    <section class="sk-hero">
        <div>
            <h2>Persetujuan FRS Mahasiswa</h2>
            <p>Periksa pengajuan rencana studi mahasiswa bimbingan dan berikan persetujuan.</p>
        </div>
    </section>

    <section class="module-info">
        <strong>{{ $dosen->nama_lengkap }}</strong>
        <p style="margin:7px 0 0">NIDN: {{ $dosen->nidn }}</p>
    </section>

    @forelse($frs as $item)
        <section class="module-card">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:center">
                <h3 style="margin:0">{{ $item->mahasiswa->nama_lengkap ?? 'Mahasiswa' }}</h3>
                <span class="module-status">{{ strtoupper($item->status) }}</span>
            </div>

            <p class="module-muted">
                NIM: {{ $item->mahasiswa->nim ?? '-' }}<br>
                Periode: {{ $item->periodeAkademik->kode_periode ?? '-' }}<br>
                Total SKS: {{ $item->total_sks }}
            </p>

            <div class="module-table-wrap">
                <table class="module-table">
                    <thead>
                    <tr>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($item->frsDetail as $detail)
                        @php($jadwalItem = $detail->jadwal)
                        @if($jadwalItem)
                            <tr>
                                <td>{{ $jadwalItem->mataKuliah->nama_mk ?? '-' }}</td>
                                <td>{{ $jadwalItem->mataKuliah->sks ?? '-' }}</td>
                                <td>{{ ucfirst($jadwalItem->hari) }}</td>
                                <td>{{ substr($jadwalItem->jam_mulai,0,5) }}–{{ substr($jadwalItem->jam_selesai,0,5) }}</td>
                                <td>{{ $jadwalItem->ruang->kode_ruang ?? '-' }}</td>
                            </tr>
                        @endif
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if($item->status === 'menunggu')
                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;align-items:flex-start">
                    <form method="POST" action="{{ route('dosen.frs.setujui', $item->id) }}"
                          onsubmit="return confirm('Setujui pengajuan FRS mahasiswa ini?')">
                        @csrf
                        @method('PATCH')
                        <button class="module-button module-approve" type="submit">Setujui FRS</button>
                    </form>

                    <form method="POST" action="{{ route('dosen.frs.tolak', $item->id) }}"
                          style="flex:1;min-width:220px">
                        @csrf
                        @method('PATCH')
                        <textarea class="module-input" name="catatan_penolakan"
                                  placeholder="Tuliskan alasan penolakan" required rows="2"></textarea>
                        <button class="module-button module-reject" type="submit">Tolak FRS</button>
                    </form>
                </div>
            @elseif($item->catatan_penolakan)
                <p class="module-muted" style="margin-top:15px">
                    Catatan penolakan: {{ $item->catatan_penolakan }}
                </p>
            @endif
        </section>
    @empty
        <section class="module-card">
            <p class="module-muted">Belum ada pengajuan FRS dari mahasiswa bimbingan.</p>
        </section>
    @endforelse
</div>
@endsection
