<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        $name = env('ADMIN_NAME', 'Administrator SIAKAD');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di file .env'
            );
        }

        $admin = User::firstOrNew([
            'email' => $email,
        ]);

        if (!$admin->exists) {
            $admin->name = $name;
            $admin->password = $password;
        }

        // Role ditetapkan secara langsung oleh seeder
        $admin->role = 'admin';

        $admin->save();
    }
}
