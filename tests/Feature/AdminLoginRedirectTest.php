<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_admin_dashboard_after_login()
    {
        // Crear rol admin
        $role = Role::create(['name' => 'admin']);

        // Crear usuario admin
        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@example.test',
            'password' => Hash::make('secret123'),
        ]);

        // Asignar rol
        $user->roles()->attach($role->id);

        // Intentar login
        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_regular_user_is_redirected_to_home_after_login()
    {
        $user = User::create([
            'name' => 'User Test',
            'email' => 'user@example.test',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->post('/login', ['email' => $user->email, 'password' => 'secret123']);

        $response->assertRedirect(route('home'));
    }
}
