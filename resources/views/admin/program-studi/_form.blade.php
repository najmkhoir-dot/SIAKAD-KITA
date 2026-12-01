<form action="{{ isset($programStudi)
        ? route('admin.program-studi.update', $programStudi)
        : route('admin.program-studi.store') }}"
      method="POST">

    @csrf

    @if (isset($programStudi))
        @method('PUT')
    @endif

    <div>
        <label>Kode Program Studi</label><br>
        <input type="text"
               name="kode_prodi"
               value="{{ old('kode_prodi', $programStudi->kode_prodi ?? '') }}"
               maxlength="20"
               required>
        @error('kode_prodi')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Nama Program Studi</label><br>
        <input type="text"
               name="nama_prodi"
               value="{{ old('nama_prodi', $programStudi->nama_prodi ?? '') }}"
               maxlength="100"
               required>
        @error('nama_prodi')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Jenjang</label><br>
        <input type="text"
               name="jenjang"
               value="{{ old('jenjang', $programStudi->jenjang ?? 'S1') }}"
               maxlength="10"
               required>
        @error('jenjang')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label>Status</label><br>
        <select name="status" required>
            <option value="aktif"
                @selected(old('status', $programStudi->status ?? 'aktif') === 'aktif')>
                Aktif
            </option>

            <option value="nonaktif"
                @selected(old('status', $programStudi->status ?? '') === 'nonaktif')>
                Nonaktif
            </option>
        </select>

        @error('status')
        <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <button type="submit">
        {{ isset($programStudi) ? 'Simpan Perubahan' : 'Tambah Program Studi' }}
    </button>

    <a href="{{ route('admin.program-studi.index') }}">Batal</a>

</form>
