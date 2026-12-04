@extends('layouts.app')

@php
    $item = $jadwal ?? null;

    $hariList = [
        'senin' => 'Senin',
        'selasa' => 'Selasa',
        'rabu' => 'Rabu',
        'kamis' => 'Kamis',
        'jumat' => 'Jumat',
        'sabtu' => 'Sabtu',
        'minggu' => 'Minggu',
    ];
@endphp

@section('title', $item ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah')
@section('page_title', $item ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>{{ $item ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah' }}</h2>
            <p>Atur mata kuliah, dosen, ruangan, dan waktu perkuliahan.</p>
        </div>
        <a href="{{ route('admin.jadwal.index') }}" style="display:inline-block;padding:10px 16px;background:#e2e8f0;color:#334155;text-decoration:none;border-radius:9px;font-weight:600;">
            Kembali
        </a>
    </div>

    <div style="max-width:850px;background:white;border:1px solid #e5eaf2;border-radius:16px;padding:25px;margin-top:22px;box-shadow:0 4px 15px rgba(15,23,42,.04);">
        <form action="{{ $item ? route('admin.jadwal.update', $item->id) : route('admin.jadwal.store') }}" method="POST">
            @csrf
            @if($item)
                @method('PUT')
            @endif

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px;">
                <div>
                    <label for="mata_kuliah_id" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Mata Kuliah</label>
                    <select name="mata_kuliah_id" id="mata_kuliah_id" required style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;background:white;">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($mataKuliah as $mk)
                            <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id', $item?->mata_kuliah_id) == $mk->id)>
                                {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah_id')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="dosen_id" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Dosen Pengampu</label>
                    <select name="dosen_id" id="dosen_id" required style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;background:white;">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosen as $d)
                            <option value="{{ $d->id }}" @selected(old('dosen_id', $item?->dosen_id) == $d->id)>{{ $d->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    @error('dosen_id')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="ruang_id" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Ruangan</label>
                    <select name="ruang_id" id="ruang_id" required style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;background:white;">
                        <option value="">-- Pilih Ruangan --</option>
                        @foreach($ruangan as $r)
                            <option value="{{ $r->id }}" @selected(old('ruang_id', $item?->ruang_id) == $r->id)>
                                {{ $r->kode_ruang }} - {{ $r->nama_ruang }} (Kapasitas {{ $r->kapasitas }})
                            </option>
                        @endforeach
                    </select>
                    @error('ruang_id')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="periode_akademik_id" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Periode Akademik</label>
                    <select name="periode_akademik_id" id="periode_akademik_id" required style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;background:white;">
                        <option value="">-- Pilih Periode --</option>
                        @foreach($periode as $p)
                            <option value="{{ $p->id }}" @selected(old('periode_akademik_id', $item?->periode_akademik_id) == $p->id)>
                                {{ $p->kode_periode }} - {{ $p->tahun_akademik }} {{ ucfirst($p->semester) }} {{ $p->is_active ? '(Aktif)' : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('periode_akademik_id')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="kode_kelas" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Kode Kelas</label>
                    <input type="text" name="kode_kelas" id="kode_kelas" maxlength="50" required
                           value="{{ old('kode_kelas', $item?->kode_kelas) }}" placeholder="Contoh: IF-3A"
                           style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;">
                    @error('kode_kelas')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="hari" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Hari</label>
                    <select name="hari" id="hari" required style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;background:white;">
                        <option value="">-- Pilih Hari --</option>
                        @foreach($hariList as $key => $value)
                            <option value="{{ $key }}" @selected(old('hari', $item?->hari) == $key)>{{ $value }}</option>
                        @endforeach
                    </select>
                    @error('hari')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="jam_mulai" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" required
                           value="{{ old('jam_mulai', $item ? substr($item->jam_mulai, 0, 5) : '') }}"
                           style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;">
                    @error('jam_mulai')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="jam_selesai" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" required
                           value="{{ old('jam_selesai', $item ? substr($item->jam_selesai, 0, 5) : '') }}"
                           style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;">
                    @error('jam_selesai')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>

                <div>
                    <label for="kapasitas" style="display:block;font-weight:600;margin-bottom:7px;color:#334155;">Kapasitas Kelas</label>
                    <input type="number" name="kapasitas" id="kapasitas" min="1" max="65535" required
                           value="{{ old('kapasitas', $item?->kapasitas) }}"
                           style="width:100%;box-sizing:border-box;padding:11px;border:1px solid #cbd5e1;border-radius:9px;">
                    @error('kapasitas')<small style="color:#dc2626;">{{ $message }}</small>@enderror
                </div>
            </div>

            <div style="background:#eff6ff;border:1px solid #bfdbfe;padding:15px;border-radius:10px;margin-top:22px;color:#1e40af;">
                <strong>Integrasi otomatis ruangan</strong>
                <p style="margin:6px 0 0;font-size:13px;line-height:1.6;">
                    Ruangan akan tercatat sebagai penggunaan jadwal kuliah. Sistem memeriksa bentrok ruangan, dosen, peminjaman yang disetujui, dan kelas pengganti yang disetujui.
                </p>
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:22px;padding-top:20px;border-top:1px solid #e2e8f0;">
                <button type="submit" style="border:0;background:#2457a7;color:white;padding:12px 22px;border-radius:9px;font-weight:600;cursor:pointer;">
                    {{ $item ? 'Simpan Perubahan' : 'Simpan Jadwal' }}
                </button>
                <a href="{{ route('admin.jadwal.index') }}" style="display:inline-block;background:#e2e8f0;color:#334155;padding:12px 22px;border-radius:9px;text-decoration:none;font-weight:600;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
