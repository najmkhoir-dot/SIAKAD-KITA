<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodeAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodeAkademikController extends Controller
{
    // Menampilkan seluruh periode akademik
    public function index()
    {
        $periodeAkademiks = PeriodeAkademik::latest()->get();

        return view('admin.periode-akademik.index', compact('periodeAkademiks'));
    }

    // Menampilkan formulir tambah periode akademik
    public function create()
    {
        return view('admin.periode-akademik.create');
    }

    // Menyimpan periode akademik baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_periode' => [
                'required',
                'string',
                'max:20',
                'unique:periode_akademik,kode_periode',
            ],
            'tahun_akademik' => [
                'required',
                'string',
                'max:9',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                Rule::in(['ganjil', 'genap']),
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'status' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            if ($validated['is_active']) {
                PeriodeAkademik::query()->update([
                    'is_active' => false,
                ]);
            }

            PeriodeAkademik::create($validated);
        });

        return redirect()
            ->route('admin.periode-akademik.index')
            ->with('success', 'Periode akademik berhasil ditambahkan.');
    }

    // Menampilkan detail periode akademik
    public function show(PeriodeAkademik $periodeAkademik)
    {
        return view('admin.periode-akademik.show', compact('periodeAkademik'));
    }

    // Menampilkan formulir edit periode akademik
    public function edit(PeriodeAkademik $periodeAkademik)
    {
        return view('admin.periode-akademik.edit', compact('periodeAkademik'));
    }

    // Memperbarui periode akademik
    public function update(Request $request, PeriodeAkademik $periodeAkademik)
    {
        $validated = $request->validate([
            'kode_periode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('periode_akademik', 'kode_periode')
                    ->ignore($periodeAkademik->id),
            ],
            'tahun_akademik' => [
                'required',
                'string',
                'max:9',
                'regex:/^\d{4}\/\d{4}$/',
            ],
            'semester' => [
                'required',
                Rule::in(['ganjil', 'genap']),
            ],
            'tanggal_mulai' => [
                'required',
                'date',
            ],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
            'status' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        DB::transaction(function () use ($validated, $periodeAkademik) {
            if ($validated['is_active']) {
                PeriodeAkademik::where('id', '!=', $periodeAkademik->id)
                    ->update(['is_active' => false]);
            }

            $periodeAkademik->update($validated);
        });

        return redirect()
            ->route('admin.periode-akademik.index')
            ->with('success', 'Periode akademik berhasil diperbarui.');
    }

    // Menghapus periode akademik
    public function destroy(PeriodeAkademik $periodeAkademik)
    {
        if (
            $periodeAkademik->tagihan()->exists() ||
            $periodeAkademik->jadwal()->exists() ||
            $periodeAkademik->frs()->exists()
        ) {
            return redirect()
                ->route('admin.periode-akademik.index')
                ->with(
                    'error',
                    'Periode akademik tidak dapat dihapus karena masih memiliki data tagihan, jadwal, atau FRS.'
                );
        }

        $periodeAkademik->delete();

        return redirect()
            ->route('admin.periode-akademik.index')
            ->with('success', 'Periode akademik berhasil dihapus.');
    }
}
