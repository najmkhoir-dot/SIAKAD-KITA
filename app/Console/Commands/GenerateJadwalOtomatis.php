<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class GenerateJadwalOtomatis extends Command
{
    protected $signature = 'jadwal:generate';

    protected $description = 'Membuat jadwal kuliah otomatis berdasarkan periode akademik aktif';

    private function menit(string $jam): int
    {
        [$hour, $minute] = array_map('intval', explode(':', substr($jam, 0, 5)));

        return ($hour * 60) + $minute;
    }

    private function bentrok(int $mulai, int $selesai, int $mulaiLain, int $selesaiLain): bool
    {
        return $mulai < $selesaiLain && $selesai > $mulaiLain;
    }

    public function handle(): int
    {
        $periode = DB::table('periode_akademik')
            ->where('is_active', 1)
            ->first();

        if (!$periode) {
            $this->error('Tidak ada periode akademik yang aktif.');
            return self::FAILURE;
        }

        $semesterDiambil = $periode->semester === 'ganjil'
            ? [1, 3, 5]
            : [2, 4];

        $mataKuliah = DB::table('mata_kuliah')
            ->where('status', 'aktif')
            ->whereIn('semester_rekomendasi', $semesterDiambil)
            ->orderBy('semester_rekomendasi')
            ->orderBy('kode_mk')
            ->get();

        $dosen = DB::table('dosen')
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        $ruangan = DB::table('ruang')
            ->where('status', 'aktif')
            ->where('kapasitas', '>', 0)
            ->orderBy('kapasitas')
            ->get();

        if ($mataKuliah->isEmpty()) {
            $this->error('Tidak ada mata kuliah aktif untuk semester periode ini.');
            return self::FAILURE;
        }

        if ($dosen->isEmpty() || $ruangan->isEmpty()) {
            $this->error('Data dosen aktif atau ruangan aktif belum tersedia.');
            return self::FAILURE;
        }

        $this->info('Periode: ' . $periode->kode_periode);
        $this->info('Semester: ' . implode(', ', $semesterDiambil));
        $this->info('Mata kuliah yang akan dijadwalkan: ' . $mataKuliah->count());

        try {
            $jumlah = DB::transaction(function () use (
                $periode,
                $mataKuliah,
                $dosen,
                $ruangan
            ) {
                // Mengunci periode agar dua proses generator tidak berjalan bersamaan.
                DB::table('periode_akademik')
                    ->where('id', $periode->id)
                    ->lockForUpdate()
                    ->first();

                // Tidak menimpa jadwal yang sudah ada.
                $sudahAda = DB::table('jadwal')
                    ->where('periode_akademik_id', $periode->id)
                    ->lockForUpdate()
                    ->exists();

                if ($sudahAda) {
                    throw new RuntimeException(
                        'Periode ini sudah memiliki jadwal. Generator dihentikan agar data lama tidak tertimpa.'
                    );
                }

                $peminjaman = DB::table('peminjaman_ruang')
                    ->where('status', 'disetujui')
                    ->whereBetween('tanggal_peminjaman', [
                        $periode->tanggal_mulai,
                        $periode->tanggal_selesai,
                    ])
                    ->get();

                $pengganti = DB::table('kelas_pengganti')
                    ->where('status', 'disetujui')
                    ->whereBetween('tanggal_pengganti', [
                        $periode->tanggal_mulai,
                        $periode->tanggal_selesai,
                    ])
                    ->get();

                // Membuat daftar pemakaian ruangan dan dosen pada tanggal tertentu.
                $hambatan = [];

                foreach ($peminjaman as $item) {
                    $tanggal = Carbon::parse($item->tanggal_peminjaman);
                    $hari = $tanggal->dayOfWeekIso;

                    $hambatan[$hari][] = [
                        'ruang_id' => (int) $item->ruang_id,
                        'dosen_id' => null,
                        'mulai' => $this->menit($item->jam_mulai),
                        'selesai' => $this->menit($item->jam_selesai),
                    ];
                }

                foreach ($pengganti as $item) {
                    $tanggal = Carbon::parse($item->tanggal_pengganti);
                    $hari = $tanggal->dayOfWeekIso;

                    $hambatan[$hari][] = [
                        'ruang_id' => (int) $item->ruang_id,
                        'dosen_id' => (int) $item->dosen_id,
                        'mulai' => $this->menit($item->jam_mulai),
                        'selesai' => $this->menit($item->jam_selesai),
                    ];
                }

                $namaHari = [
                    1 => 'senin',
                    2 => 'selasa',
                    3 => 'rabu',
                    4 => 'kamis',
                    5 => 'jumat',
                ];

                $jadwalTerpilih = [];
                $bebanDosen = [];
                $bebanRuang = [];

                foreach ($dosen as $item) {
                    $bebanDosen[$item->id] = 0;
                }

                foreach ($ruangan as $item) {
                    $bebanRuang[$item->id] = 0;
                }

                // Membuat seluruh tanggal perkuliahan untuk memeriksa
                // peminjaman dan kelas pengganti yang berulang pada hari yang sama.
                $tanggalPerkuliahan = [];

                foreach (CarbonPeriod::create(
                    $periode->tanggal_mulai,
                    $periode->tanggal_selesai
                ) as $tanggal) {
                    if ($tanggal->isWeekday()) {
                        $tanggalPerkuliahan[$tanggal->dayOfWeekIso] = true;
                    }
                }

                foreach ($mataKuliah as $index => $mk) {
                    $durasi = (int) $mk->sks * 50;

                    if ($durasi <= 0) {
                        throw new RuntimeException(
                            'SKS mata kuliah ' . $mk->nama_mk . ' tidak valid.'
                        );
                    }

                    $kandidatTerbaik = null;
                    $skorTerbaik = PHP_INT_MAX;

                    // Menggeser urutan hari agar jadwal tidak selalu menumpuk
                    // pada hari yang sama.
                    $urutanHari = [1, 2, 3, 4, 5];
                    $geser = $index % 5;
                    $urutanHari = array_merge(
                        array_slice($urutanHari, $geser),
                        array_slice($urutanHari, 0, $geser)
                    );

                    foreach ($urutanHari as $nomorHari) {
                        if (empty($tanggalPerkuliahan[$nomorHari])) {
                            continue;
                        }

                        $hari = $namaHari[$nomorHari];

                        // Slot dimulai setiap 30 menit dari pukul 07.00.
                        for ($mulai = 7 * 60; $mulai <= 16 * 60; $mulai += 30) {
                            $selesai = $mulai + $durasi;

                            // Jam kuliah harus selesai paling lambat pukul 17.00.
                            if ($selesai > 17 * 60) {
                                continue;
                            }

                            // Tidak boleh melewati waktu istirahat 12.00–13.00.
                            if ($this->bentrok($mulai, $selesai, 12 * 60, 13 * 60)) {
                                continue;
                            }

                            foreach ($ruangan as $room) {
                                foreach ($dosen as $lecturer) {
                                    $bentrokInternal = false;

                                    foreach ($jadwalTerpilih as $terpilih) {
                                        if (
                                            $terpilih['hari'] === $hari &&
                                            $this->bentrok(
                                                $mulai,
                                                $selesai,
                                                $terpilih['mulai'],
                                                $terpilih['selesai']
                                            ) &&
                                            (
                                                $terpilih['ruang_id'] == $room->id ||
                                                $terpilih['dosen_id'] == $lecturer->id
                                            )
                                        ) {
                                            $bentrokInternal = true;
                                            break;
                                        }
                                    }

                                    if ($bentrokInternal) {
                                        continue;
                                    }

                                    // Periksa peminjaman ruangan dan kelas pengganti
                                    // pada setiap tanggal yang bertepatan dengan hari kuliah.
                                    $bentrokTanggal = false;

                                    foreach ($hambatan[$nomorHari] ?? [] as $item) {
                                        if (
                                            $this->bentrok(
                                                $mulai,
                                                $selesai,
                                                $item['mulai'],
                                                $item['selesai']
                                            ) &&
                                            (
                                                $item['ruang_id'] === (int) $room->id ||
                                                $item['dosen_id'] === (int) $lecturer->id
                                            )
                                        ) {
                                            $bentrokTanggal = true;
                                            break;
                                        }
                                    }

                                    if ($bentrokTanggal) {
                                        continue;
                                    }

                                    $skor = ($bebanDosen[$lecturer->id] * 2)
                                        + $bebanRuang[$room->id];

                                    if ($skor < $skorTerbaik) {
                                        $skorTerbaik = $skor;

                                        $kandidatTerbaik = [
                                            'mata_kuliah_id' => $mk->id,
                                            'dosen_id' => $lecturer->id,
                                            'ruang_id' => $room->id,
                                            'hari' => $hari,
                                            'jam_mulai' => sprintf(
                                                '%02d:%02d:00',
                                                intdiv($mulai, 60),
                                                $mulai % 60
                                            ),
                                            'jam_selesai' => sprintf(
                                                '%02d:%02d:00',
                                                intdiv($selesai, 60),
                                                $selesai % 60
                                            ),
                                            'mulai' => $mulai,
                                            'selesai' => $selesai,
                                            'kapasitas' => (int) $room->kapasitas,
                                        ];
                                    }
                                }
                            }
                        }
                    }

                    if (!$kandidatTerbaik) {
                        throw new RuntimeException(
                            'Tidak ditemukan slot untuk mata kuliah: ' .
                            $mk->nama_mk .
                            '. Periksa jumlah ruangan, dosen, dan bentrok jadwal.'
                        );
                    }

                    $jadwalTerpilih[] = [
                        ...$kandidatTerbaik,
                        'dosen_id' => (int) $kandidatTerbaik['dosen_id'],
                        'ruang_id' => (int) $kandidatTerbaik['ruang_id'],
                    ];

                    $bebanDosen[$kandidatTerbaik['dosen_id']]++;
                    $bebanRuang[$kandidatTerbaik['ruang_id']]++;
                }

                $sekarang = now();

                foreach ($jadwalTerpilih as $item) {
                    DB::table('jadwal')->insert([
                        'mata_kuliah_id' => $item['mata_kuliah_id'],
                        'dosen_id' => $item['dosen_id'],
                        'ruang_id' => $item['ruang_id'],
                        'periode_akademik_id' => $periode->id,
                        'kode_kelas' => 'A',
                        'hari' => $item['hari'],
                        'jam_mulai' => $item['jam_mulai'],
                        'jam_selesai' => $item['jam_selesai'],
                        'kapasitas' => $item['kapasitas'],
                        'status' => 'aktif',
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ]);
                }

                return count($jadwalTerpilih);
            });

            $this->newLine();
            $this->info('BERHASIL: ' . $jumlah . ' jadwal tersimpan ke database.');
            $this->info('Tidak ada jadwal lama yang dihapus.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->newLine();
            $this->error('Generator dibatalkan: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
