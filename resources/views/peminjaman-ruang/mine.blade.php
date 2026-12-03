<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - SIAKAD-KITA</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #263445;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #263445;
            color: white;
        }

        .status {
            font-weight: bold;
        }

        .menunggu {
            color: #b45309;
        }

        .disetujui {
            color: #15803d;
        }

        .ditolak {
            color: #dc2626;
        }

        .empty {
            text-align: center;
            padding: 25px;
        }

        a {
            color: #2563eb;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Riwayat Peminjaman Ruangan</h2>

    <p>Daftar pengajuan peminjaman ruangan yang pernah kamu lakukan.</p>

    <p>
        <a href="{{ route('ruangan.index') }}">Kembali ke Ketersediaan Ruangan</a>
    </p>

    <table>
        <thead>
        <tr>
            <th>No.</th>
            <th>Ruangan</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Keperluan</th>
            <th>Jumlah Peserta</th>
            <th>Status</th>
            <th>Catatan Admin</th>
        </tr>
        </thead>

        <tbody>

        @forelse($peminjaman as $item)

            <tr>
                <td>{{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}</td>

                <td>
                    {{ $item->ruang->kode_ruang ?? '-' }} -
                    {{ $item->ruang->nama_ruang ?? '-' }}
                </td>

                <td>
                    {{ $item->tanggal_peminjaman->format('d-m-Y') }}
                </td>

                <td>
                    {{ substr($item->jam_mulai, 0, 5) }}
                    -
                    {{ substr($item->jam_selesai, 0, 5) }}
                </td>

                <td>{{ $item->keperluan }}</td>

                <td>{{ $item->jumlah_peserta }} orang</td>

                <td>
                    <span class="status {{ $item->status }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>

                <td>{{ $item->catatan_admin ?? '-' }}</td>
            </tr>

        @empty

            <tr>
                <td colspan="8" class="empty">
                    Kamu belum pernah mengajukan peminjaman ruangan.
                </td>
            </tr>

        @endforelse

        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $peminjaman->links() }}
    </div>

</div>

</body>
</html>
