<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\UsuarioRecompensa;

class Recompensa extends Model
{
    use HasFactory;

    protected $table = 'recompensas';

    protected $fillable = ['titulo', 'descripcion', 'costo_puntos', 'stock', 'meta', 'icono'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function usuarios()
    {
        return $this->hasMany(UsuarioRecompensa::class, 'recompensa_id');
    }
}
