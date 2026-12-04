@extends('layouts.app')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <h2>Mahasiswa Bimbingan</h2>
        <p>Daftar mahasiswa yang berada di bawah bimbingan akademik Anda.</p>
    </div>

    <div class="sk-feature-card">
        <div style="padding:20px;">
            <h3>Data Mahasiswa Bimbingan</h3>
            <p>
                Dosen Wali:
                <strong>{{ $dosen->nama_lengkap }}</strong>
            </p>
            <p>
                Jumlah Mahasiswa:
                <strong>{{ $mahasiswa->count() }}</strong>
            </p>
        </div>

        <div style="overflow-x:auto; padding:0 20px 20px;">
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Semester</th>
                        <th>Angkatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $index => $mhs)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $mhs->nim }}</td>
                            <td>{{ $mhs->nama_lengkap }}</td>
                            <td>{{ $mhs->semester_aktif }}</td>
                            <td>{{ $mhs->angkatan }}</td>
                            <td>{{ ucfirst($mhs->status) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:25px;">
                                Belum ada mahasiswa yang ditetapkan sebagai mahasiswa bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
