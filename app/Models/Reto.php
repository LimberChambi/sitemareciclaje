<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reto extends Model
{
    use HasFactory;

    protected $table = 'retos';

    protected $fillable = ['titulo', 'descripcion', 'puntos_recompensa', 'reglas', 'inicia_en', 'termina_en'];

    protected $casts = [
        'reglas' => 'array',
    ];

    public function usuariosRetos()
    {
        return $this->hasMany(UsuarioReto::class, 'reto_id');
    }
}
