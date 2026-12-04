@extends('layouts.app')

@section('title', 'Detail ' . $config['title'])
@section('page_title', 'Detail ' . $config['title'])

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Detail {{ $config['title'] }}</h2>
            <p>Informasi lengkap data yang tersimpan.</p>
        </div>
        <div style="display:flex;gap:9px;flex-wrap:wrap;">
            <a href="{{ route('admin.' . $module . '.edit', $record->id) }}" style="padding:10px 16px;background:#2457a7;color:white;text-decoration:none;border-radius:9px;font-weight:600;">
                Edit Data
            </a>
            <a href="{{ route('admin.' . $module . '.index') }}" style="padding:10px 16px;background:#e2e8f0;color:#334155;text-decoration:none;border-radius:9px;font-weight:600;">
                Kembali
            </a>
        </div>
    </div>

    <div style="max-width:850px;background:white;border:1px solid #e5eaf2;border-radius:16px;padding:24px;margin-top:22px;box-shadow:0 4px 15px rgba(15,23,42,.04);">
        <table style="width:100%;border-collapse:collapse;">
            <tbody>
            @foreach($config['columns'] as $column => $label)
                @php $value = data_get($record, $column); @endphp
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <th style="width:35%;padding:14px 10px;text-align:left;color:#64748b;font-weight:600;">{{ $label }}</th>
                    <td style="padding:14px 10px;color:#1e293b;">
                        @if($column === 'status')
                            <span style="display:inline-block;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $value === 'aktif' ? '#dcfce7' : '#fee2e2' }};color:{{ $value === 'aktif' ? '#166534' : '#991b1b' }};">
                                {{ ucfirst($value ?? '-') }}
                            </span>
                        @else
                            {{ $value ?? '-' }}
                        @endif
                    </td>
                </tr>
            @endforeach

            @foreach($config['fields'] as $field)
                @if(!empty($field['user']) || in_array($field['name'], array_keys($config['columns'])))
                    @continue
                @endif

                <tr style="border-bottom:1px solid #e2e8f0;">
                    <th style="width:35%;padding:14px 10px;text-align:left;color:#64748b;font-weight:600;">{{ $field['label'] }}</th>
                    <td style="padding:14px 10px;color:#1e293b;">
                        {{ data_get($record, $field['name']) ?? '-' }}
                    </td>
                </tr>
            @endforeach

            @if(in_array($module, ['dosen', 'mahasiswa']))
                <tr style="border-bottom:1px solid #e2e8f0;">
                    <th style="padding:14px 10px;text-align:left;color:#64748b;">Email Login</th>
                    <td style="padding:14px 10px;">{{ $record->user->email ?? '-' }}</td>
                </tr>
            @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
