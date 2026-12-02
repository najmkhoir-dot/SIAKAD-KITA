<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $config['title'] }} - SIAKAD-KITA</title>
</head>
<body>
<h1>Detail {{ $config['title'] }}</h1>

<p>
    <a href="{{ route('admin.' . $module . '.index') }}">Kembali ke Daftar</a>
    |
    <a href="{{ route('admin.' . $module . '.edit', $record->id) }}">Edit Data</a>
</p>

<table border="1" cellpadding="8" cellspacing="0">
    <tbody>
    @foreach($config['columns'] as $column => $label)
        <tr>
            <th>{{ $label }}</th>
            <td>{{ data_get($record, $column) ?? '-' }}</td>
        </tr>
    @endforeach

    @foreach($config['fields'] as $field)
        @if(!empty($field['user']) || in_array($field['name'], array_keys($config['columns'])))
            @continue
        @endif

        <tr>
            <th>{{ $field['label'] }}</th>
            <td>{{ data_get($record, $field['name']) ?? '-' }}</td>
        </tr>
    @endforeach

    @if(in_array($module, ['dosen', 'mahasiswa']))
        <tr>
            <th>Email Login</th>
            <td>{{ $record->user->email ?? '-' }}</td>
        </tr>
    @endif
    </tbody>
</table>
</body>
</html>
