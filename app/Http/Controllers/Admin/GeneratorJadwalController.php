<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Artisan;

class GeneratorJadwalController extends Controller
{
    public function index()
    {
        return view('admin.generator-jadwal.index');
    }

    public function run()
    {
        $exitCode = Artisan::call('jadwal:generate');
        $output = Artisan::output();

        AuditLog::create([
            'user_id' => auth()->id(),
            'aktivitas' => 'GENERATE',
            'modul' => 'jadwal',
            'deskripsi' => trim($output) ?: 'Command jadwal:generate telah dijalankan.',
            'ip_address' => request()->ip(),
            'user_agent' => substr((string) request()->userAgent(), 0, 5000),
            'data_sesudah' => ['command' => 'jadwal:generate', 'exit_code' => $exitCode],
        ]);

        return redirect()->route('admin.generator-jadwal.index')
            ->with('generator_output', $output)
            ->with('generator_success', $exitCode === 0);
    }}
