<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProgramStudiController extends Controller
{
    // Menampilkan seluruh program studi
    public function index()
    {
        $programStudis = ProgramStudi::latest()->get();

        return view('admin.program-studi.index', compact('programStudis'));
    }

    // Menampilkan formulir tambah program studi
    public function create()
    {
        return view('admin.program-studi.create');
    }

    // Menyimpan program studi baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_prodi' => ['required', 'string', 'max:20', 'unique:program_studi,kode_prodi'],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        ProgramStudi::create($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    // Menampilkan detail program studi
    public function show(ProgramStudi $programStudi)
    {
        return view('admin.program-studi.show', compact('programStudi'));
    }

    // Menampilkan formulir edit program studi
    public function edit(ProgramStudi $programStudi)
    {
        return view('admin.program-studi.edit', compact('programStudi'));
    }

    // Memperbarui data program studi
    public function update(Request $request, ProgramStudi $programStudi)
    {
        $validated = $request->validate([
            'kode_prodi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('program_studi', 'kode_prodi')->ignore($programStudi->id),
            ],
            'nama_prodi' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', 'string', 'max:10'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $programStudi->update($validated);

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    // Menghapus program studi
    public function destroy(ProgramStudi $programStudi)
    {
        if (
            $programStudi->mahasiswa()->exists() ||
            $programStudi->mataKuliah()->exists()
        ) {
            return redirect()
                ->route('admin.program-studi.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki data mahasiswa atau mata kuliah.');
        }

        $programStudi->delete();

        return redirect()
            ->route('admin.program-studi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
