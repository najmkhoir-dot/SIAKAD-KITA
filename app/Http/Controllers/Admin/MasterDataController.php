<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Ruang;
use App\Models\User;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MasterDataController extends Controller
{
    private function module(Request $request): string
    {
        return $request->segment(2);
    }

    private function config(string $module): array
    {
        $configs = [
            'dosen' => [
                'title' => 'Data Dosen',
                'model' => Dosen::class,
                'relations' => ['user', 'mahasiswaBimbingan'],
                'columns' => [
                    'nidn' => 'NIDN',
                    'nama_lengkap' => 'Nama Dosen',
                    'user.email' => 'Email',
                    'status' => 'Status',
                ],
                'fields' => [
                    ['name' => 'nidn', 'label' => 'NIDN'],
                    ['name' => 'nama_lengkap', 'label' => 'Nama Lengkap'],
                    ['name' => 'gelar_depan', 'label' => 'Gelar Depan'],
                    ['name' => 'gelar_belakang', 'label' => 'Gelar Belakang'],
                    ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
                    ['name' => 'no_telepon', 'label' => 'Nomor Telepon'],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
                    ['name' => 'email', 'label' => 'Email Login', 'type' => 'email', 'user' => true],
                    ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'user' => true, 'create_only' => true],
                    ['name' => 'password_confirmation', 'label' => 'Konfirmasi Password', 'type' => 'password', 'user' => true, 'create_only' => true],
                ],
            ],

            'mahasiswa' => [
                'title' => 'Data Mahasiswa',
                'model' => Mahasiswa::class,
                'relations' => ['user', 'programStudi', 'dosenWali'],
                'columns' => [
                    'nim' => 'NIM',
                    'nama_lengkap' => 'Nama Mahasiswa',
                    'programStudi.nama_prodi' => 'Program Studi',
                    'user.email' => 'Email',
                    'status' => 'Status',
                ],
                'fields' => [
                    ['name' => 'nim', 'label' => 'NIM'],
                    ['name' => 'nama_lengkap', 'label' => 'Nama Lengkap'],
                    ['name' => 'program_studi_id', 'label' => 'Program Studi', 'type' => 'select', 'source' => 'program_studi'],
                    ['name' => 'dosen_wali_id', 'label' => 'Dosen Wali', 'type' => 'select', 'source' => 'dosen', 'nullable' => true],
                    ['name' => 'jenis_kelamin', 'label' => 'Jenis Kelamin', 'type' => 'select', 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
                    ['name' => 'tempat_lahir', 'label' => 'Tempat Lahir'],
                    ['name' => 'tanggal_lahir', 'label' => 'Tanggal Lahir', 'type' => 'date'],
                    ['name' => 'alamat', 'label' => 'Alamat', 'type' => 'textarea'],
                    ['name' => 'no_telepon', 'label' => 'Nomor Telepon'],
                    ['name' => 'angkatan', 'label' => 'Tahun Angkatan'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
                    ['name' => 'email', 'label' => 'Email Login', 'type' => 'email', 'user' => true],
                    ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'user' => true, 'create_only' => true],
                    ['name' => 'password_confirmation', 'label' => 'Konfirmasi Password', 'type' => 'password', 'user' => true, 'create_only' => true],
                ],
            ],

            'mata-kuliah' => [
                'title' => 'Data Mata Kuliah',
                'model' => MataKuliah::class,
                'relations' => ['programStudi'],
                'columns' => [
                    'kode_mk' => 'Kode MK',
                    'nama_mk' => 'Nama Mata Kuliah',
                    'programStudi.nama_prodi' => 'Program Studi',
                    'sks' => 'SKS',
                    'semester_rekomendasi' => 'Semester',
                    'status' => 'Status',
                ],
                'fields' => [
                    ['name' => 'program_studi_id', 'label' => 'Program Studi', 'type' => 'select', 'source' => 'program_studi'],
                    ['name' => 'kode_mk', 'label' => 'Kode Mata Kuliah'],
                    ['name' => 'nama_mk', 'label' => 'Nama Mata Kuliah'],
                    ['name' => 'sks', 'label' => 'Jumlah SKS', 'type' => 'number'],
                    ['name' => 'semester_rekomendasi', 'label' => 'Semester Rekomendasi', 'type' => 'number'],
                    ['name' => 'deskripsi', 'label' => 'Deskripsi', 'type' => 'textarea'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
                ],
            ],

            'ruang' => [
                'title' => 'Data Ruang',
                'model' => Ruang::class,
                'relations' => [],
                'columns' => [
                    'kode_ruang' => 'Kode Ruang',
                    'nama_ruang' => 'Nama Ruang',
                    'gedung' => 'Gedung',
                    'kapasitas' => 'Kapasitas',
                    'status' => 'Status',
                ],
                'fields' => [
                    ['name' => 'kode_ruang', 'label' => 'Kode Ruang'],
                    ['name' => 'nama_ruang', 'label' => 'Nama Ruang'],
                    ['name' => 'gedung', 'label' => 'Gedung'],
                    ['name' => 'lokasi', 'label' => 'Lokasi'],
                    ['name' => 'kapasitas', 'label' => 'Kapasitas', 'type' => 'number'],
                    ['name' => 'fasilitas', 'label' => 'Fasilitas', 'type' => 'textarea'],
                    ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']],
                ],
            ],
        ];

        abort_unless(isset($configs[$module]), 404);

        return $configs[$module];
    }

    private function rules(string $module, $record = null): array
    {
        $ignore = $record?->id;
        $userIgnore = $record?->user_id;

        $rules = [
            'dosen' => [
                'nidn' => ['required', 'string', 'max:20', Rule::unique('dosen', 'nidn')->ignore($ignore)],
                'nama_lengkap' => ['required', 'string', 'max:100'],
                'gelar_depan' => ['nullable', 'string', 'max:30'],
                'gelar_belakang' => ['nullable', 'string', 'max:50'],
                'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
                'no_telepon' => ['nullable', 'string', 'max:20'],
                'alamat' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],

            'mahasiswa' => [
                'nim' => ['required', 'string', 'max:20', Rule::unique('mahasiswa', 'nim')->ignore($ignore)],
                'nama_lengkap' => ['required', 'string', 'max:100'],
                'program_studi_id' => ['required', 'exists:program_studi,id'],
                'dosen_wali_id' => ['nullable', 'exists:dosen,id'],
                'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
                'tempat_lahir' => ['nullable', 'string', 'max:100'],
                'tanggal_lahir' => ['nullable', 'date'],
                'alamat' => ['nullable', 'string'],
                'no_telepon' => ['nullable', 'string', 'max:20'],
                'angkatan' => ['required', 'digits:4'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],

            'mata-kuliah' => [
                'program_studi_id' => ['required', 'exists:program_studi,id'],
                'kode_mk' => ['required', 'string', 'max:20', Rule::unique('mata_kuliah', 'kode_mk')->ignore($ignore)],
                'nama_mk' => ['required', 'string', 'max:100'],
                'sks' => ['required', 'integer', 'min:1', 'max:6'],
                'semester_rekomendasi' => ['required', 'integer', 'min:1', 'max:14'],
                'deskripsi' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],

            'ruang' => [
                'kode_ruang' => ['required', 'string', 'max:20', Rule::unique('ruang', 'kode_ruang')->ignore($ignore)],
                'nama_ruang' => ['required', 'string', 'max:100'],
                'gedung' => ['nullable', 'string', 'max:100'],
                'lokasi' => ['nullable', 'string', 'max:150'],
                'kapasitas' => ['required', 'integer', 'min:1', 'max:65535'],
                'fasilitas' => ['nullable', 'string'],
                'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            ],
        ];

        $result = $rules[$module];

        if (in_array($module, ['dosen', 'mahasiswa'])) {
            $result['email'] = [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userIgnore),
            ];

            if ($record) {
                $result['password'] = ['nullable', 'string', 'min:8', 'confirmed'];
            } else {
                $result['password'] = ['required', 'string', 'min:8', 'confirmed'];
            }
        }

        return $result;
    }

    private function formData(string $module, array $config): array
    {
        $options = [];

        if (in_array($module, ['mahasiswa', 'mata-kuliah'])) {
            $options['program_studi'] = ProgramStudi::where('status', 'aktif')
                ->orderBy('nama_prodi')->pluck('nama_prodi', 'id')->toArray();
        }

        if ($module === 'mahasiswa') {
            $options['dosen'] = Dosen::where('status', 'aktif')
                ->orderBy('nama_lengkap')->pluck('nama_lengkap', 'id')->toArray();
        }

        return [
            'module' => $module,
            'config' => $config,
            'options' => $options,
        ];
    }

    public function index(Request $request)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $model = $config['model'];

        $records = $model::with($config['relations'])
            ->latest()
            ->paginate(10);

        return view('admin.master-data.index', compact(
            'module', 'config', 'records'
        ));
    }

    public function create(Request $request)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $data = $this->formData($module, $config);

        return view('admin.master-data.form', $data + [
                'record' => null,
                'pageTitle' => 'Tambah ' . $config['title'],
            ]);

    }

    public function store(Request $request)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $validated = $request->validate($this->rules($module));

        if (in_array($module, ['dosen', 'mahasiswa'])) {
            DB::transaction(function () use ($module, $validated, $config) {
                $user = User::create([
                    'name' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => $validated['password'],
                ]);

                $user->role = $module;
                $user->save();

                unset(
                    $validated['email'],
                    $validated['password'],
                    $validated['password_confirmation']
                );

                $validated['user_id'] = $user->id;
                $config['model']::create($validated);
            });
        } else {
            $config['model']::create($validated);
        }

        return redirect()
            ->route('admin.' . $module . '.index')
            ->with('success', $config['title'] . ' berhasil ditambahkan.');
    }

    public function show(Request $request, string $record)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $item = $config['model']::with($config['relations'])->findOrFail($record);

        return view('admin.master-data.show', [
            'module' => $module,
            'config' => $config,
            'record' => $item,
        ]);
    }

    public function edit(Request $request, string $record)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $item = $config['model']::with($config['relations'])->findOrFail($record);
        $data = $this->formData($module, $config);

        return view('admin.master-data.form', $data + [
                'record' => $item,
                'pageTitle' => 'Edit ' . $config['title'],
            ]);
    }

    public function update(Request $request, string $record)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $item = $config['model']::findOrFail($record);
        $validated = $request->validate($this->rules($module, $item));

        if (in_array($module, ['dosen', 'mahasiswa'])) {
            DB::transaction(function () use ($item, $validated) {
                $item->update(collect($validated)->except([
                    'email', 'password', 'password_confirmation',
                ])->toArray());

                $userData = ['email' => $validated['email']];

                if (!empty($validated['password'])) {
                    $userData['password'] = $validated['password'];
                }

                $item->user->update($userData);
            });
        } else {
            $item->update($validated);
        }

        return redirect()
            ->route('admin.' . $module . '.index')
            ->with('success', $config['title'] . ' berhasil diperbarui.');
    }

    public function destroy(Request $request, string $record)
    {
        $module = $this->module($request);
        $config = $this->config($module);
        $item = $config['model']::findOrFail($record);

        $hasRelatedData = match ($module) {
            'dosen' => $item->jadwal()->exists()
                || $item->kelasPengganti()->exists()
                || $item->frsDisetujui()->exists()
                || $item->mahasiswaBimbingan()->exists(),

            'mahasiswa' => $item->tagihan()->exists()
                || $item->frs()->exists(),

            'mata-kuliah' => $item->jadwal()->exists(),

            'ruang' => $item->jadwal()->exists()
                || $item->kelasPengganti()->exists(),

            default => false,
        };

        if ($hasRelatedData) {
            return back()->with(
                'error',
                'Data tidak dapat dihapus karena masih digunakan oleh data akademik lain.'
            );
        }

        DB::transaction(function () use ($module, $item) {
            if (in_array($module, ['dosen', 'mahasiswa'])) {
                $user = $item->user;
                $item->delete();
                $user?->delete();
            } else {
                $item->delete();
            }
        });

        return redirect()
            ->route('admin.' . $module . '.index')
            ->with('success', $config['title'] . ' berhasil dihapus.');
    }
}
