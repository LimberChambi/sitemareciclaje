<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Reto;
use App\Models\Insignia;
use App\Models\InsigniaUsuario;
use App\Models\Recompensa;
use App\Models\UsuarioRecompensa;
use App\Models\Basurero;

class UserPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_retoss_page_shows_retos()
    {
        $user = User::factory()->create();
        Reto::create(['titulo' => 'Reto test', 'descripcion' => 'Desc', 'puntos_recompensa' => 10]);
        $this->actingAs($user)->get(route('user.retos'))->assertStatus(200)->assertSee('Reto test');
    }

    public function test_insignias_page_shows_user_insignias()
    {
        $user = User::factory()->create();
        $ins = Insignia::create(['clave'=>'k','nombre'=>'Ins Test','descripcion'=>'d']);
        InsigniaUsuario::create(['usuario_id'=>$user->id,'insignia_id'=>$ins->id,'otorgado_en'=>now()]);
        $this->actingAs($user)->get(route('user.insignias'))->assertStatus(200)->assertSee('Ins Test');
    }

    public function test_recompensas_page_shows_and_can_show_canje_status()
    {
        $user = User::factory()->create();
        $r = Recompensa::create(['titulo'=>'R1','descripcion'=>'d','costo_puntos'=>5]);
        UsuarioRecompensa::create(['usuario_id'=>$user->id,'recompensa_id'=>$r->id,'canjeado_en'=>now()]);
        $this->actingAs($user)->get(route('user.recompensas'))->assertStatus(200)->assertSee('R1')->assertSee('Canjeada');
    }

    public function test_basureros_page_shows_user_basureros()
    {
        $user = User::factory()->create();
        Basurero::create(['user_id'=>$user->id,'nombre'=>'B1','descripcion'=>'d']);
        $this->actingAs($user)->get(route('user.basureros'))->assertStatus(200)->assertSee('B1');
    }
}
