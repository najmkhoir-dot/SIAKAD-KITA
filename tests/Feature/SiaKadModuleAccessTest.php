<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiaKadModuleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_audit_log(): void
    {
        $this->get(route('admin.audit-log.index'))
            ->assertRedirect(route('login'));
    }

    public function test_mahasiswa_cannot_open_admin_audit_log(): void
    {
        $user = User::factory()->create([
            'role' => 'mahasiswa',
        ]);

        $this->actingAs($user)
            ->get(route('admin.audit-log.index'))
            ->assertForbidden();
    }

    public function test_admin_can_open_audit_log(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.audit-log.index'))
            ->assertOk()
            ->assertSee('Riwayat Aktivitas Sistem');
    }

    public function test_admin_can_open_generator_page(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.generator-jadwal.index'))
            ->assertOk()
            ->assertSee('Generator Jadwal Kuliah Otomatis');
    }

    public function test_guest_is_redirected_from_student_bimbingan(): void
    {
        $this->get(route('mahasiswa.bimbingan.index'))
            ->assertRedirect(route('login'));
    }
}
