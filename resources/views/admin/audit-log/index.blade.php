@extends('layouts.app')

@section('title', 'Audit Log')
@section('page_title', 'Audit Log Aktivitas')

@section('content')
<div class="sk-dashboard">
    <div class="sk-hero">
        <div>
            <h2>Riwayat Aktivitas Sistem</h2>
            <p>Catatan aktivitas perubahan data yang dilakukan pengguna.</p>
        </div>
    </div>

    <div class="sk-feature-card" style="padding:20px;margin-bottom:20px;">
        <form method="GET" style="display:flex;gap:12px;flex-wrap:wrap;">
            <select name="modul" class="form-control">
                <option value="">Semua Modul</option>
                @foreach ($modulList as $modul)
                    <option value="{{ $modul }}" @selected(request('modul') === $modul)>
                        {{ ucfirst($modul) }}
                    </option>
                @endforeach
            </select>

            <select name="aktivitas" class="form-control">
                <option value="">Semua Aktivitas</option>
                @foreach (['POST', 'PUT', 'PATCH', 'DELETE'] as $aktivitas)
                    <option value="{{ $aktivitas }}" @selected(request('aktivitas') === $aktivitas)>
                        {{ $aktivitas }}
                    </option>
                @endforeach
            </select>

            <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.audit-log.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>

    <div class="sk-feature-card" style="padding:20px;">
        <div style="overflow-x:auto;">
            <table class="table" style="width:100%;">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Modul</th>
                        <th>Aktivitas</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d-m-Y H:i:s') }}</td>
                            <td>{{ $log->user->name ?? 'Pengguna dihapus' }}</td>
                            <td>{{ ucfirst($log->user->role ?? '-') }}</td>
                            <td>{{ ucfirst($log->modul) }}</td>
                            <td>{{ $log->aktivitas }}</td>
                            <td>{{ $log->deskripsi }}</td>
                            <td>{{ $log->ip_address ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center;padding:25px;">
                                Belum ada aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $logs->links() }}
    </div>
</div>
@endsection
