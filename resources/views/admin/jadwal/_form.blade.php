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

<style>
    body { font-family: Arial, sans-serif; background: #f5f6fa; color: #222; }
    .container { max-width: 750px; margin: 30px auto; padding: 25px; background: white; border-radius: 8px; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    input, select { width: 100%; box-sizing: border-box; padding: 10px; margin-top: 6px; border: 1px solid #ccc; border-radius: 5px; }
    button, .btn { margin-top: 20px; padding: 11px 16px; background: #2457a7; color: white; border: 0; border-radius: 5px; cursor: pointer; text-decoration: none; }
    .error { color: #c0392b; font-size: 13px; }
    .info { background: #e8f1ff; padding: 12px; border-radius: 5px; margin-top: 15px; }
</style>

<div class="container">
    <h1>{{ $item ? 'Edit Jadwal Kuliah' : 'Tambah Jadwal Kuliah' }}</h1>

    @if($errors->any())
        <div class="error">
            <strong>Periksa kembali data:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $item ? route('admin.jadwal.update', $item->id) : route('admin.jadwal.store') }}" method="POST">
        @csrf
        @if($item)
            @method('PUT')
        @endif

        <label>Mata Kuliah</label>
        <select name="mata_kuliah_id" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            @foreach($mataKuliah as $mk)
                <option value="{{ $mk->id }}" @selected(old('mata_kuliah_id', $item?->mata_kuliah_id) == $mk->id)>
                    {{ $mk->kode_mk }} - {{ $mk->nama_mk }} ({{ $mk->sks }} SKS)
                </option>
            @endforeach
        </select>

        <label>Dosen Pengampu</label>
        <select name="dosen_id" required>
            <option value="">-- Pilih Dosen --</option>
            @foreach($dosen as $d)
                <option value="{{ $d->id }}" @selected(old('dosen_id', $item?->dosen_id) == $d->id)>
                    {{ $d->nama_lengkap }}
                </option>
            @endforeach
        </select>

        <label>Ruangan</label>
        <select name="ruang_id" required>
            <option value="">-- Pilih Ruangan --</option>
            @foreach($ruangan as $r)
                <option value="{{ $r->id }}" @selected(old('ruang_id', $item?->ruang_id) == $r->id)>
                    {{ $r->kode_ruang }} - {{ $r->nama_ruang }} (Kapasitas {{ $r->kapasitas }})
                </option>
            @endforeach
        </select>

        <label>Periode Akademik</label>
        <select name="periode_akademik_id" required>
            <option value="">-- Pilih Periode --</option>
            @foreach($periode as $p)
                <option value="{{ $p->id }}" @selected(old('periode_akademik_id', $item?->periode_akademik_id) == $p->id)>
                    {{ $p->kode_periode }} - {{ $p->tahun_akademik }} {{ ucfirst($p->semester) }}
                    {{ $p->is_active ? '(Aktif)' : '' }}
                </option>
            @endforeach
        </select>

        <label>Kode Kelas</label>
        <input type="text" name="kode_kelas" maxlength="50"
               value="{{ old('kode_kelas', $item?->kode_kelas) }}"
               placeholder="Contoh: IF-3A" required>

        <label>Hari</label>
        <select name="hari" required>
            <option value="">-- Pilih Hari --</option>
            @foreach($hariList as $key => $value)
                <option value="{{ $key }}" @selected(old('hari', $item?->hari) == $key)>
                    {{ $value }}
                </option>
            @endforeach
        </select>

        <label>Jam Mulai</label>
        <input type="time" name="jam_mulai"
               value="{{ old('jam_mulai', $item ? substr($item->jam_mulai, 0, 5) : '') }}" required>

        <label>Jam Selesai</label>
        <input type="time" name="jam_selesai"
               value="{{ old('jam_selesai', $item ? substr($item->jam_selesai, 0, 5) : '') }}" required>

        <label>Kapasitas Kelas</label>
        <input type="number" name="kapasitas" min="1" max="65535"
               value="{{ old('kapasitas', $item?->kapasitas) }}" required>

        <div class="info">
            <strong>Integrasi otomatis:</strong>
            Ruangan akan langsung tercatat sebagai penggunaan jadwal kuliah.
            Sistem memeriksa bentrok ruangan, dosen, peminjaman yang disetujui,
            dan kelas pengganti yang disetujui.
        </div>

        <button type="submit">{{ $item ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</button>
        <a href="{{ route('admin.jadwal.index') }}" class="btn">Kembali</a>
    </form>
</div>
