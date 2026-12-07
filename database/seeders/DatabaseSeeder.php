<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['super_admin', 'editor', 'author'] as $r) {
            Role::findOrCreate($r, 'web');
        }
        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@viroliving.com')],
            ['name' => env('ADMIN_NAME', 'ViroLiving Admin'), 'title' => 'Site administrator', 'password' => env('ADMIN_PASSWORD', 'change-me-'.bin2hex(random_bytes(6)))]
        );
        $admin->assignRole('super_admin');

        $this->call(ContentSeeder::class);
    }
}
