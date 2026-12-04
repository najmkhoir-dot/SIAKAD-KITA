@extends('layouts.app')

@section('title', $config['title'])
@section('page_title', $config['title'])

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>{{ $config['title'] }}</h2>
            <p>Kelola dan pantau data akademik SIAKAD-KITA.</p>
        </div>
        <a href="{{ route('admin.' . $module . '.create') }}"
           class="sk-card-action"
           style="display:inline-block;text-decoration:none;padding:11px 18px;border-radius:10px;">
            + Tambah Data
        </a>
    </div>

    <div style="background:white;border:1px solid #e5eaf2;border-radius:16px;padding:22px;margin-top:22px;box-shadow:0 4px 15px rgba(15,23,42,.04);">
        <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:18px;">
            <div>
                <h3 style="margin:0;color:#172554;">Daftar {{ $config['title'] }}</h3>
                <p style="margin:5px 0 0;color:#64748b;font-size:13px;">Data yang tersimpan dalam sistem.</p>
            </div>
            <span style="background:#eff6ff;color:#1d4ed8;padding:7px 12px;border-radius:20px;font-size:12px;font-weight:600;">
                {{ $records->total() }} Data
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:750px;">
                <thead>
                <tr style="background:#f1f5f9;color:#475569;">
                    <th style="padding:13px;text-align:left;">No.</th>
                    @foreach($config['columns'] as $label)
                        <th style="padding:13px;text-align:left;">{{ $label }}</th>
                    @endforeach
                    <th style="padding:13px;text-align:left;">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($records as $item)
                    <tr style="border-bottom:1px solid #e2e8f0;">
                        <td style="padding:13px;">{{ $records->firstItem() + $loop->index }}</td>
                        @foreach($config['columns'] as $column => $label)
                            @php
                                $value = data_get($item, $column);
                            @endphp
                            <td style="padding:13px;color:#334155;">
                                @if($column === 'status')
                                    <span style="display:inline-block;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:600;background:{{ $value === 'aktif' ? '#dcfce7' : '#fee2e2' }};color:{{ $value === 'aktif' ? '#166534' : '#991b1b' }};">
                                        {{ ucfirst($value ?? '-') }}
                                    </span>
                                @else
                                    {{ $value ?? '-' }}
                                @endif
                            </td>
                        @endforeach
                        <td style="padding:13px;white-space:nowrap;">
                            <a href="{{ route('admin.' . $module . '.show', $item->id) }}" style="color:#2563eb;text-decoration:none;font-weight:600;margin-right:8px;">Detail</a>
                            <a href="{{ route('admin.' . $module . '.edit', $item->id) }}" style="color:#0f766e;text-decoration:none;font-weight:600;margin-right:8px;">Edit</a>
                            <form action="{{ route('admin.' . $module . '.destroy', $item->id) }}"
                                  method="POST" style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="border:0;background:none;color:#dc2626;font-weight:600;cursor:pointer;padding:0;">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($config['columns']) + 2 }}" style="padding:30px;text-align:center;color:#64748b;">
                            Belum ada data yang tersedia.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $records->links() }}
        </div>
    </div>
</div>
@endsection
