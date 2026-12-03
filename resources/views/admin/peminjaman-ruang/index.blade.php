<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persetujuan Peminjaman Ruangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            margin-top: 0;
            color: #263445;
        }

        .alert {
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
            background: #d1fae5;
            color: #065f46;
        }

        .table-wrapper {
            overflow-x: auto;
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
            font-size: 14px;
        }

        th {
            background: #263445;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .status {
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .disetujui {
            background: #d1fae5;
            color: #065f46;
        }

        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        input, button {
            padding: 8px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            border: none;
            cursor: pointer;
            color: white;
            margin-top: 5px;
        }

        .btn-approve {
            background: #16a34a;
        }

        .btn-reject {
            background: #dc2626;
        }

        .action-form {
            min-width: 170px;
        }

        .action-form input {
            width: 90%;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Persetujuan Peminjaman Ruangan</h2>
    <p>Kelola pengajuan peminjaman ruangan dari mahasiswa dan dosen.</p>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
            <tr>
                <th>No.</th>
                <th>Pemohon</th>
                <th>Ruangan</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Keperluan</th>
                <th>Peserta</th>
                <th>Status</th>
                <th>Catatan Admin</th>
                <th>Aksi</th>
            </tr>
            </thead>

            <tbody>
            @forelse($peminjaman as $item)
                <tr>
                    <td>{{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}</td>

                    <td>
                        <strong>{{ $item->pemohon->name ?? '-' }}</strong>
                        <br>
                        <small>{{ $item->pemohon->email ?? '-' }}</small>
                    </td>

                    <td>
                        {{ $item->ruang->kode_ruang ?? '-' }}
                        <br>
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

                    <td>
                        @if($item->status === 'menunggu')

                            <form class="action-form"
                                  action="{{ route('admin.peminjaman-ruang.approve', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <input type="text"
                                       name="catatan_admin"
                                       placeholder="Catatan (opsional)">

                                <button type="submit" class="btn-approve">
                                    Setujui
                                </button>
                            </form>

                            <hr>

                            <form class="action-form"
                                  action="{{ route('admin.peminjaman-ruang.reject', $item->id) }}"
                                  method="POST">
                                @csrf
                                @method('PATCH')

                                <input type="text"
                                       name="catatan_admin"
                                       placeholder="Alasan penolakan"
                                       required>

                                <button type="submit" class="btn-reject">
                                    Tolak
                                </button>
                            </form>

                        @else
                            <span>-</span>
                        @endif
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="10" class="empty">
                        Belum ada pengajuan peminjaman ruangan.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 20px;">
        {{ $peminjaman->links() }}
    </div>

</div>

</body>
</html>
