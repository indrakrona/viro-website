<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class EnsureAdmin extends Command
{
    protected $signature = 'viro:admin {email} {password} {--name=Viro Admin}';
    protected $description = 'Create or update a super_admin user for the CMS';

    public function handle(): int
    {
        Role::findOrCreate('super_admin', 'web');
        $u = User::firstOrNew(['email' => $this->argument('email')]);
        $u->name = $u->name ?: $this->option('name');
        $u->password = $this->argument('password');
        $u->is_active = true;
        $u->save();
        $u->assignRole('super_admin');
        $this->info("Admin ready: {$u->email}");
        return self::SUCCESS;
    }
}
