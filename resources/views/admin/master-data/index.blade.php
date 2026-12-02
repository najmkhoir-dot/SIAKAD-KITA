<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $config['title'] }} - SIAKAD-KITA</title>
</head>
<body>
<h1>{{ $config['title'] }}</h1>

<p>
    <a href="{{ route('admin.dashboard') }}">Kembali ke Dashboard</a>
    |
    <a href="{{ route('admin.' . $module . '.create') }}">+ Tambah Data</a>
</p>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
    <tr>
        <th>No.</th>
        @foreach($config['columns'] as $label)
            <th>{{ $label }}</th>
        @endforeach
        <th>Aksi</th>
    </tr>
    </thead>

    <tbody>
    @forelse($records as $item)
        <tr>
            <td>{{ $records->firstItem() + $loop->index }}</td>

            @foreach($config['columns'] as $column => $label)
                <td>{{ data_get($item, $column) ?? '-' }}</td>
            @endforeach

            <td>
                <a href="{{ route('admin.' . $module . '.show', $item->id) }}">Detail</a>
                |
                <a href="{{ route('admin.' . $module . '.edit', $item->id) }}">Edit</a>
                |
                <form action="{{ route('admin.' . $module . '.destroy', $item->id) }}"
                      method="POST"
                      style="display:inline;"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="{{ count($config['columns']) + 2 }}">
                Belum ada data.
            </td>
        </tr>
    @endforelse
    </tbody>
</table>

<br>
{{ $records->links() }}
</body>
</html>
