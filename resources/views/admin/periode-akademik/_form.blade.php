<form action="{{ isset($periodeAkademik)
        ? route('admin.periode-akademik.update', $periodeAkademik)
        : route('admin.periode-akademik.store') }}"
      method="POST">

    @csrf

    @if (isset($periodeAkademik))
        @method('PUT')
    @endif

    <div>
        <label>Kode Periode</label><br>
        <input type="text"
               name="kode_periode"
               value="{{ old('kode_periode', $periodeAkademik->kode_periode ?? '') }}"
               maxlength="20"
               required>

        @error('kode_periode')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Tahun Akademik</label><br>
        <input type="text"
               name="tahun_akademik"
               placeholder="Contoh: 2026/2027"
               value="{{ old('tahun_akademik', $periodeAkademik->tahun_akademik ?? '') }}"
               maxlength="9"
               required>

        @error('tahun_akademik')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Semester</label><br>
        <select name="semester" required>
            <option value="">-- Pilih Semester --</option>

            <option value="ganjil"
                @selected(old('semester', $periodeAkademik->semester ?? '') === 'ganjil')>
                Ganjil
            </option>

            <option value="genap"
                @selected(old('semester', $periodeAkademik->semester ?? '') === 'genap')>
                Genap
            </option>
        </select>

        @error('semester')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Tanggal Mulai</label><br>
        <input type="date"
               name="tanggal_mulai"
               value="{{ old('tanggal_mulai', isset($periodeAkademik) ? $periodeAkademik->tanggal_mulai->format('Y-m-d') : '') }}"
               required>

        @error('tanggal_mulai')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Tanggal Selesai</label><br>
        <input type="date"
               name="tanggal_selesai"
               value="{{ old('tanggal_selesai', isset($periodeAkademik) ? $periodeAkademik->tanggal_selesai->format('Y-m-d') : '') }}"
               required>

        @error('tanggal_selesai')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Status Periode</label><br>
        <select name="status" required>
            <option value="akan_datang"
                @selected(old('status', $periodeAkademik->status ?? 'akan_datang') === 'akan_datang')>
                Akan Datang
            </option>

            <option value="berlangsung"
                @selected(old('status', $periodeAkademik->status ?? '') === 'berlangsung')>
                Berlangsung
            </option>

            <option value="selesai"
                @selected(old('status', $periodeAkademik->status ?? '') === 'selesai')>
                Selesai
            </option>
        </select>

        @error('status')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <input type="hidden" name="is_active" value="0">

        <label>
            <input type="checkbox"
                   name="is_active"
                   value="1"
                @checked(old('is_active', $periodeAkademik->is_active ?? false))>
            Jadikan periode akademik aktif
        </label>

        @error('is_active')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <button type="submit">
        {{ isset($periodeAkademik) ? 'Simpan Perubahan' : 'Tambah Periode Akademik' }}
    </button>

    <a href="{{ route('admin.periode-akademik.index') }}">Batal</a>

</form>
