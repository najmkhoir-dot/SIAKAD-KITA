@props(['status'])

@php
    // Satu sumber kebenaran untuk warna status di seluruh aplikasi
    $map = [
        // FRS, peminjaman, transaksi
        'menunggu'    => 'warning',
        'disetujui'   => 'success',
        'ditolak'     => 'danger',
        'draft'       => 'neutral',
        // tagihan
        'lunas'       => 'success',
        'belum_lunas' => 'warning',
        // transaksi
        'berhasil'    => 'success',
        'gagal'       => 'danger',
        'dibatalkan'  => 'neutral',
        // umum (jadwal, ruang, master data, periode)
        'aktif'       => 'success',
        'nonaktif'    => 'neutral',
        'akan_datang' => 'info',
        'selesai'     => 'neutral',
    ];

    $key   = strtolower((string) $status);
    $tone  = $map[$key] ?? 'neutral';
    $label = ucfirst(str_replace('_', ' ', $key));
@endphp

<span {{ $attributes->class(['badge', 'badge-' . $tone]) }}>{{ $label }}</span>
