<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class AssignAdminRole extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:assign-admin {email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Asigna el rol admin a un usuario por email';

    public function handle()
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("Usuario con email {$email} no encontrado.");
            return 1;
        }

        $role = Role::firstOrCreate(['name' => 'admin'], ['display_name' => 'Administrador']);

        if ($user->roles()->where('role_id', $role->id)->exists()) {
            $this->info("El usuario ya tiene el rol admin.");
            return 0;
        }

        $user->roles()->attach($role->id);
        $this->info("Rol 'admin' asignado a {$user->email}.");
        return 0;
    }
}
