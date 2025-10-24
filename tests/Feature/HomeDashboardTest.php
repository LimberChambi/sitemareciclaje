<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Recompensa;
use App\Models\UsuarioRecompensa;

class HomeDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_requires_auth()
    {
        $response = $this->get('/home');
        $response->assertRedirect('/login');
    }

    public function test_user_can_redeem_recompensa_and_points_are_deducted()
    {
        // Crear usuario y recompensa
        $user = User::factory()->create(['puntos' => 100]);
    $recompensa = Recompensa::create(['titulo' => 'Test', 'costo_puntos' => 50]);

        $this->actingAs($user);

        $response = $this->post(route('recompensas.redeem', $recompensa->id));
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertEquals(50, $user->puntos);

        $this->assertDatabaseHas('usuario_recompensas', [
            'usuario_id' => $user->id,
            'recompensa_id' => $recompensa->id,
        ]);
    }
}
