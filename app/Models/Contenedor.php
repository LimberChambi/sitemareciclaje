<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Dispositivo;
use App\Models\EventoRecoleccion;

class Contenedor extends Model
{
    use HasFactory;

    protected $table = 'contenedores';

    protected $fillable = ['codigo', 'tipo', 'latitud', 'longitud', 'direccion', 'estado', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function dispositivos()
    {
        return $this->hasMany(Dispositivo::class, 'contenedor_id');
    }

    public function eventosRecoleccion()
    {
        return $this->hasMany(EventoRecoleccion::class, 'contenedor_id');
    }
}
