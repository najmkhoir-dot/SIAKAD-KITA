@extends('layouts.app')

@section('title', $pageTitle)
@section('page_title', $pageTitle)

@section('content')
@php
    $isEdit = $record !== null;
    $action = $isEdit
        ? route('admin.' . $module . '.update', $record->id)
        : route('admin.' . $module . '.store');
@endphp

<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>{{ $pageTitle }}</h2>
            <p>Lengkapi informasi berikut sesuai data akademik.</p>
        </div>
        <a href="{{ route('admin.' . $module . '.index') }}"
           style="display:inline-block;padding:10px 16px;background:#e2e8f0;color:#334155;text-decoration:none;border-radius:9px;font-weight:600;">
            Kembali
        </a>
    </div>

    <div style="max-width:850px;background:white;border:1px solid #e5eaf2;border-radius:16px;padding:25px;margin-top:22px;box-shadow:0 4px 15px rgba(15,23,42,.04);">
        <form action="{{ $action }}" method="POST">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px;">
                @foreach($config['fields'] as $field)
                    @if($isEdit && !empty($field['create_only']))
                        @continue
                    @endif

                    @php
                        $name = $field['name'];
                        $type = $field['type'] ?? 'text';
                        $defaultValue = !empty($field['user'])
                            ? data_get($record, 'user.' . $name)
                            : data_get($record, $name);

                        if ($type === 'date' && $defaultValue) {
                            $defaultValue = \Illuminate\Support\Carbon::parse($defaultValue)->format('Y-m-d');
                        }

                        $value = old($name, $defaultValue);
                    @endphp

                    <div style="{{ $type === 'textarea' ? 'grid-column:1/-1;' : '' }}">
                        <label for="{{ $name }}" style="display:block;font-weight:600;color:#334155;margin-bottom:7px;">
                            {{ $field['label'] }}
                        </label>

                        @if($type === 'textarea')
                            <textarea name="{{ $name }}" id="{{ $name }}" rows="4"
                                      style="width:100%;box-sizing:border-box;padding:11px 13px;border:1px solid #cbd5e1;border-radius:9px;font:inherit;">{{ $value }}</textarea>
                        @elseif($type === 'select')
                            <select name="{{ $name }}" id="{{ $name }}"
                                    style="width:100%;box-sizing:border-box;padding:11px 13px;border:1px solid #cbd5e1;border-radius:9px;background:white;font:inherit;">
                                @if(!empty($field['nullable']))
                                    <option value="">-- Tidak dipilih --</option>
                                @endif

                                @php
                                    $selectOptions = $field['options'] ?? $options[$field['source']] ?? [];
                                @endphp

                                @foreach($selectOptions as $optionValue => $optionLabel)
                                    <option value="{{ $optionValue }}" {{ (string) $value === (string) $optionValue ? 'selected' : '' }}>
                                        {{ $optionLabel }}
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
                                   value="{{ $type === 'password' ? '' : $value }}"
                                   {{ $type === 'number' ? 'min=1' : '' }}
                                   {{ $type === 'password' ? 'autocomplete=new-password' : '' }}
                                   style="width:100%;box-sizing:border-box;padding:11px 13px;border:1px solid #cbd5e1;border-radius:9px;font:inherit;">
                        @endif

                        @error($name)
                            <small style="display:block;color:#dc2626;margin-top:5px;">{{ $message }}</small>
                        @enderror
                    </div>
                @endforeach
            </div>

            <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:25px;padding-top:20px;border-top:1px solid #e2e8f0;">
                <button type="submit" style="border:0;background:#2457a7;color:white;padding:12px 22px;border-radius:9px;font-weight:600;cursor:pointer;">
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>
                <a href="{{ route('admin.' . $module . '.index') }}" style="display:inline-block;background:#e2e8f0;color:#334155;padding:12px 22px;border-radius:9px;text-decoration:none;font-weight:600;">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
