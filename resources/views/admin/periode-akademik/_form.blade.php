<div style="display:grid;gap:18px;">
    <div>
        <label>Kode Periode</label>
        <input type="text" name="kode_periode" value="{{ old('kode_periode', $periodeAkademik->kode_periode ?? '') }}" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('kode_periode') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Tahun Akademik</label>
        <input type="text" name="tahun_akademik" value="{{ old('tahun_akademik', $periodeAkademik->tahun_akademik ?? '') }}" placeholder="2026/2027" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('tahun_akademik') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Semester</label>
        <select name="semester" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
            <option value="ganjil" @selected(old('semester', $periodeAkademik->semester ?? '') == 'ganjil')>Ganjil</option>
            <option value="genap" @selected(old('semester', $periodeAkademik->semester ?? '') == 'genap')>Genap</option>
        </select>
        @error('semester') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($periodeAkademik) && $periodeAkademik->tanggal_mulai ? $periodeAkademik->tanggal_mulai->format('Y-m-d') : '') }}" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('tanggal_mulai') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($periodeAkademik) && $periodeAkademik->tanggal_selesai ? $periodeAkademik->tanggal_selesai->format('Y-m-d') : '') }}" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
        @error('tanggal_selesai') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <label>Status Periode</label>
        <select name="status" required style="display:block;width:100%;padding:12px;margin-top:7px;border:1px solid #cbd5e1;border-radius:8px;">
            <option value="akan_datang" @selected(old('status', $periodeAkademik->status ?? '') == 'akan_datang')>Akan Datang</option>
            <option value="berlangsung" @selected(old('status', $periodeAkademik->status ?? '') == 'berlangsung')>Berlangsung</option>
            <option value="selesai" @selected(old('status', $periodeAkademik->status ?? '') == 'selesai')>Selesai</option>
        </select>
        @error('status') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
    <div>
        <input type="hidden" name="is_active" value="0">
        <label style="display:flex;align-items:center;gap:10px;">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $periodeAkademik->is_active ?? false))>
            Jadikan periode akademik aktif
        </label>
        @error('is_active') <small style="color:red;">{{ $message }}</small> @enderror
    </div>
</div>
<div style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap;">
    <button type="submit" class="sk-card-action">Simpan</button>
    <a href="{{ route('admin.periode-akademik.index') }}" style="padding:10px 18px;border:1px solid #cbd5e1;border-radius:8px;text-decoration:none;">Kembali</a>
</div>
