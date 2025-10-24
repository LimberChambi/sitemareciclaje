<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run()
    {
        DB::table('roles')->insertOrIgnore([
            ['name' => 'admin', 'display_name' => 'Administrador', 'description' => 'Acceso completo'],
            ['name' => 'usuario', 'display_name' => 'Usuario', 'description' => 'Usuario normal del sistema'],
        ]);
    }
}
