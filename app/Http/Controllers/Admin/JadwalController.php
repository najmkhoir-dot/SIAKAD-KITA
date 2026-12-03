<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Ruang;
use App\Models\PeriodeAkademik;
use App\Models\PeminjamanRuang;
use App\Models\KelasPengganti;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JadwalController extends Controller
{
    private function dataForm(): array
    {
        return [
            'mataKuliah' => MataKuliah::orderBy('nama_mk')->get(),
            'dosen' => Dosen::where('status', 'aktif')
                ->orderBy('nama_lengkap')->get(),
            'ruangan' => Ruang::where('status', 'aktif')
                ->orderBy('kode_ruang')->get(),
            'periode' => PeriodeAkademik::orderByDesc('is_active')
                ->orderByDesc('tanggal_mulai')->get(),
        ];
    }

    private function cekBentrok(array $data, ?int $abaikanId = null): void
    {
        $bentrok = Jadwal::where(
            'periode_akademik_id',
            $data['periode_akademik_id']
        )
            ->where('hari', $data['hari'])
            ->where('status', 'aktif')
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->where(function ($q) use ($data) {
                $q->where('ruang_id', $data['ruang_id'])
                    ->orWhere('dosen_id', $data['dosen_id']);
            })
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jadwal bentrok. Ruangan atau dosen sudah memiliki jadwal pada waktu tersebut.',
            ]);
        }

        $periode = PeriodeAkademik::findOrFail(
            $data['periode_akademik_id']
        );

        $hariAngka = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ][$data['hari']];

        // Periksa peminjaman ruangan yang telah disetujui.
        $peminjaman = PeminjamanRuang::where(
            'ruang_id',
            $data['ruang_id']
        )
            ->where('status', 'disetujui')
            ->whereBetween('tanggal_peminjaman', [
                $periode->tanggal_mulai,
                $periode->tanggal_selesai,
            ])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->get();

        foreach ($peminjaman as $pinjam) {
            if ($pinjam->tanggal_peminjaman->dayOfWeekIso === $hariAngka) {
                throw ValidationException::withMessages([
                    'ruang_id' => 'Ruangan berbenturan dengan peminjaman yang sudah disetujui pada tanggal ' .
                        $pinjam->tanggal_peminjaman->format('d-m-Y') . '.',
                ]);
            }
        }

        // Periksa kelas pengganti yang sudah disetujui.
        $kelasPengganti = KelasPengganti::where(
            'ruang_id',
            $data['ruang_id']
        )
            ->where('status', 'disetujui')
            ->whereBetween('tanggal_pengganti', [
                $periode->tanggal_mulai,
                $periode->tanggal_selesai,
            ])
            ->where('jam_mulai', '<', $data['jam_selesai'])
            ->where('jam_selesai', '>', $data['jam_mulai'])
            ->get();

        foreach ($kelasPengganti as $kelas) {
            if (Carbon::parse($kelas->tanggal_pengganti)->dayOfWeekIso === $hariAngka) {
                throw ValidationException::withMessages([
                    'ruang_id' => 'Ruangan berbenturan dengan jadwal kelas pengganti pada tanggal ' .
                        Carbon::parse($kelas->tanggal_pengganti)->format('d-m-Y') . '.',
                ]);
            }
        }
    }

    public function index()
    {
        $jadwal = Jadwal::with([
            'mataKuliah',
            'dosen',
            'ruang',
            'periodeAkademik',
        ])
            ->orderByRaw("
            FIELD(hari,
            'senin','selasa','rabu','kamis','jumat','sabtu','minggu')
        ")
            ->orderBy('jam_mulai')
            ->paginate(100);

        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        return view(
            'admin.jadwal.create',
            $this->dataForm()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'ruang_id' => ['required', 'exists:ruang,id'],
            'periode_akademik_id' => ['required', 'exists:periode_akademik,id'],
            'kode_kelas' => ['required', 'string', 'max:50'],
            'hari' => [
                'required',
                Rule::in([
                    'senin', 'selasa', 'rabu', 'kamis',
                    'jumat', 'sabtu', 'minggu',
                ]),
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
            ],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);

        $ruang = Ruang::findOrFail($data['ruang_id']);

        if ($ruang->status !== 'aktif') {
            throw ValidationException::withMessages([
                'ruang_id' => 'Ruangan tidak aktif.',
            ]);
        }

        if ($data['kapasitas'] > $ruang->kapasitas) {
            throw ValidationException::withMessages([
                'kapasitas' => 'Kapasitas kelas melebihi kapasitas ruangan.',
            ]);
        }

        $this->cekBentrok($data);

        DB::transaction(function () use ($data) {
            Jadwal::create([
                ...$data,
                'status' => 'aktif',
            ]);
        });

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kuliah berhasil dibuat. Penggunaan ruangan otomatis tercatat.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view(
            'admin.jadwal.edit',
            array_merge(
                $this->dataForm(),
                compact('jadwal')
            )
        );
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $data = $request->validate([
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'dosen_id' => ['required', 'exists:dosen,id'],
            'ruang_id' => ['required', 'exists:ruang,id'],
            'periode_akademik_id' => ['required', 'exists:periode_akademik,id'],
            'kode_kelas' => ['required', 'string', 'max:50'],
            'hari' => [
                'required',
                Rule::in([
                    'senin', 'selasa', 'rabu', 'kamis',
                    'jumat', 'sabtu', 'minggu',
                ]),
            ],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => [
                'required',
                'date_format:H:i',
                'after:jam_mulai',
            ],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:65535'],
        ]);

        $ruang = Ruang::findOrFail($data['ruang_id']);

        if ($ruang->status !== 'aktif') {
            throw ValidationException::withMessages([
                'ruang_id' => 'Ruangan tidak aktif.',
            ]);
        }

        if ($data['kapasitas'] > $ruang->kapasitas) {
            throw ValidationException::withMessages([
                'kapasitas' => 'Kapasitas kelas melebihi kapasitas ruangan.',
            ]);
        }

        $this->cekBentrok($data, $jadwal->id);

        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal kuliah berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        if ($jadwal->frsDetail()->exists() || $jadwal->kelasPengganti()->exists()) {
            return back()->with(
                'error',
                'Jadwal tidak dapat dihapus karena sudah digunakan pada FRS atau kelas pengganti.'
            );
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
