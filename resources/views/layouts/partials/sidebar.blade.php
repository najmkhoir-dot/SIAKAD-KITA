@php
    $realRole = strtolower(trim((string) auth()->user()->role));
    $simulationRole = session('admin_simulation_role');
    $isSimulating = $realRole === 'admin'
        && in_array($simulationRole, ['mahasiswa', 'dosen'], true);
    $role = $isSimulating ? $simulationRole : $realRole;

    $menus = match ($role) {
        'admin' => [
            'Utama' => [
                ['Dashboard', 'admin.dashboard', 'admin.dashboard'],
                ['Mode Simulasi', 'admin.mode-simulasi.index', 'admin.mode-simulasi.*'],
            ],
            'Akademik' => [
                ['Program Studi', 'admin.program-studi.index', 'admin.program-studi.*'],
                ['Periode Akademik', 'admin.periode-akademik.index', 'admin.periode-akademik.*'],
                ['Mata Kuliah', 'admin.mata-kuliah.index', 'admin.mata-kuliah.*'],
                ['Jadwal Kuliah', 'admin.jadwal.index', 'admin.jadwal.*'],
                ['Generator Jadwal', 'admin.generator-jadwal.index', 'admin.generator-jadwal.*'],
                ['Kelas Pengganti', 'admin.kelas-pengganti.index', 'admin.kelas-pengganti.*'],
            ],
            'Data Pengguna' => [
                ['Dosen', 'admin.dosen.index', 'admin.dosen.*'],
                ['Mahasiswa', 'admin.mahasiswa.index', 'admin.mahasiswa.*'],
            ],
            'Layanan' => [
                ['Pembayaran', 'admin.pembayaran.index', 'admin.pembayaran.*'],
                ['Ruang', 'admin.ruang.index', 'admin.ruang.*'],
                ['Peminjaman Ruang', 'admin.peminjaman-ruang.index', 'admin.peminjaman-ruang.*'],
                ['Audit Log', 'admin.audit-log.index', 'admin.audit-log.*'],
            ],
        ],
        'dosen' => [
            'Utama' => [
                ['Dashboard', 'dosen.dashboard', 'dosen.dashboard'],
                ['Validasi FRS', 'dosen.frs.index', 'dosen.frs.*'],
                ['Jadwal Mengajar', 'dosen.jadwal.index', 'dosen.jadwal.*'],
                ['Mahasiswa Bimbingan', 'dosen.mahasiswa-bimbingan.index', 'dosen.mahasiswa-bimbingan.*'],
                ['Pengajuan Bimbingan', 'dosen.bimbingan.index', 'dosen.bimbingan.*'],
                ['Kelas Pengganti', 'dosen.kelas-pengganti.index', 'dosen.kelas-pengganti.*'],
            ],
            'Ruangan' => [
                ['Daftar Ruangan', 'ruangan.index', 'ruangan.index'],
                ['Ajukan Peminjaman', 'peminjaman-ruang.create', 'peminjaman-ruang.create'],
                ['Peminjaman Saya', 'peminjaman-saya', 'peminjaman-saya'],
            ],
        ],
        default => [
            'Utama' => [
                ['Dashboard', 'mahasiswa.dashboard', 'mahasiswa.dashboard'],
                ['Pembayaran', 'mahasiswa.pembayaran.index', 'mahasiswa.pembayaran.*'],
                ['FRS', 'mahasiswa.frs.index', 'mahasiswa.frs.*'],
                ['Jadwal Kuliah', 'mahasiswa.jadwal.index', 'mahasiswa.jadwal.*'],
                ['Pengajuan Bimbingan', 'mahasiswa.bimbingan.index', 'mahasiswa.bimbingan.*'],
            ],
            'Ruangan' => [
                ['Daftar Ruangan', 'ruangan.index', 'ruangan.index'],
                ['Ajukan Peminjaman', 'peminjaman-ruang.create', 'peminjaman-ruang.create'],
                ['Peminjaman Saya', 'peminjaman-saya', 'peminjaman-saya'],
            ],
        ],
    };
@endphp

<aside id="sidebar" class="sidebar" aria-label="Menu utama">
    <div class="sidebar-brand">
        SIAKAD-KITA
        <small>Sistem Informasi Akademik</small>
    </div>

    @if ($realRole === 'admin')
        <div style="padding:12px 16px;">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">Dashboard Admin</a>
            <a href="{{ route('admin.mode-simulasi.index') }}" class="nav-link">Pilih Mode Simulasi</a>

            @if ($isSimulating)
                <form action="{{ route('admin.mode-simulasi.keluar') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" style="width:100%;margin-top:8px;">
                        Kembali ke Admin
                    </button>
                </form>
            @endif
        </div>
    @endif

    <nav class="sidebar-nav">
        @foreach ($menus as $group => $items)
            <div class="nav-group">{{ $group }}</div>
            @foreach ($items as [$label, $routeName, $pattern])
                <a href="{{ route($routeName) }}"
                   class="nav-link {{ request()->routeIs($pattern) ? 'is-active' : '' }}"
                   @if (request()->routeIs($pattern)) aria-current="page" @endif>
                    {{ $label }}
                </a>
            @endforeach
        @endforeach
    </nav>

    <div class="sidebar-user">
        <div><strong>{{ auth()->user()->name }}</strong></div>
        <div class="role">
            @if ($isSimulating)
                Admin — Simulasi {{ ucfirst($role) }}
            @else
                {{ ucfirst($role) }}
            @endif
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin-top:10px">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Keluar</button>
        </form>
    </div>
</aside>
