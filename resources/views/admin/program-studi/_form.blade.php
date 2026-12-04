<div style="display:grid;gap:18px;">
    <div>
        <label>Kode Program Studi</label>
        <input type="text" name="kode_prodi" value="{{ old('kode_prodi', $programStudi->kode_prodi ?? '') }}" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('kode_prodi') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Nama Program Studi</label>
        <input type="text" name="nama_prodi" value="{{ old('nama_prodi', $programStudi->nama_prodi ?? '') }}" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('nama_prodi') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Jenjang</label>
        <select name="jenjang" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
            <option value="">Pilih Jenjang</option>
            @foreach (['D3', 'D4', 'S1', 'S2', 'S3'] as $jenjang)
                <option value="{{ $jenjang }}" @selected(old('jenjang', $programStudi->jenjang ?? '') == $jenjang)>{{ $jenjang }}</option>
            @endforeach
        </select>
        @error('jenjang') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Status</label>
        <select name="status" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
            <option value="aktif" @selected(old('status', $programStudi->status ?? 'aktif') == 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $programStudi->status ?? '') == 'nonaktif')>Nonaktif</option>
        </select>
        @error('status') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
</div>
<div style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap;">
    <button type="submit" class="sk-card-action">Simpan</button>
    <a href="{{ route('admin.program-studi.index') }}" style="padding:10px 18px;border:1px solid #cbd5e1;border-radius:8px;text-decoration:none;">Kembali</a>
</div>
