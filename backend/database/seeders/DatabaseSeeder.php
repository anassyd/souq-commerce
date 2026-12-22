<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account for the dashboard (/admin). Change the password after the first login.
        $admin = User::firstOrNew(['email' => env('ADMIN_EMAIL', 'admin@souq.test')]);
        $admin->forceFill([
            'name' => 'مدير المتجر',
            'password' => env('ADMIN_PASSWORD', 'Admin12345'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();

        $this->command->info("Admin: {$admin->email}");

        $this->command->call('store:import-demo');
    }
}
