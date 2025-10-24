<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\InsigniaUsuario;

class Insignia extends Model
{
    use HasFactory;

    protected $table = 'insignias';

    protected $fillable = ['clave', 'nombre', 'descripcion', 'criterios', 'icono', 'icono_path'];

    protected $casts = [
        'criterios' => 'array',
    ];

    public function usuarios()
    {
        return $this->hasMany(InsigniaUsuario::class, 'insignia_id');
    }
}
