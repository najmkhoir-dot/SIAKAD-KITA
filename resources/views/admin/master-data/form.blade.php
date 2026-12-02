<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }} - SIAKAD-KITA</title>
</head>
<body>
<h1>{{ $pageTitle }}</h1>

<p>
    <a href="{{ route('admin.' . $module . '.index') }}">Kembali ke Daftar</a>
</p>

@if($errors->any())
    <div style="color: red;">
        <strong>Periksa kembali input berikut:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@php
    $isEdit = $record !== null;
    $action = $isEdit
        ? route('admin.' . $module . '.update', $record->id)
        : route('admin.' . $module . '.store');
@endphp

<form action="{{ $action }}" method="POST">
    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    @foreach($config['fields'] as $field)
        @if($isEdit && !empty($field['create_only']))
            @continue
        @endif

        @php
            $name = $field['name'];
            $type = $field['type'] ?? 'text';

            if (!empty($field['user'])) {
                $defaultValue = data_get($record, 'user.' . $name);
            } else {
                $defaultValue = data_get($record, $name);
            }

            if ($type === 'date' && $defaultValue) {
                $defaultValue = \Illuminate\Support\Carbon::parse($defaultValue)->format('Y-m-d');
            }

            $value = old($name, $defaultValue);
        @endphp

        <div style="margin-bottom: 15px;">
            <label for="{{ $name }}">
                <strong>{{ $field['label'] }}</strong>
            </label>
            <br>

            @if($type === 'textarea')
                <textarea
                    name="{{ $name }}"
                    id="{{ $name }}"
                    rows="4"
                    cols="40"
                >{{ $value }}</textarea>

            @elseif($type === 'select')
                <select name="{{ $name }}" id="{{ $name }}">
                    @if(!empty($field['nullable']))
                        <option value="">-- Tidak dipilih --</option>
                    @endif

                    @php
                        $selectOptions = $field['options']
                            ?? $options[$field['source']] ?? [];
                    @endphp

                    @foreach($selectOptions as $optionValue => $optionLabel)
                        <option value="{{ $optionValue }}"
                            {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>
                            {{ $optionLabel }}
                        </option>
                    @endforeach
                </select>

            @else
                <input
                    type="{{ $type }}"
                    name="{{ $name }}"
                    id="{{ $name }}"
                    value="{{ $type === 'password' ? '' : $value }}"
                    {{ $type === 'number' ? 'min=1' : '' }}
                    {{ $type === 'password' ? 'autocomplete=new-password' : '' }}
                >
            @endif

            @error($name)
            <br>
            <small style="color:red;">{{ $message }}</small>
            @enderror
        </div>
    @endforeach

    <button type="submit">
        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>
</form>
</body>
</html>
