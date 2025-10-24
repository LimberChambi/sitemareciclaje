<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Contenedor;
use App\Models\Lectura;

class Dispositivo extends Model
{
    use HasFactory;

    protected $table = 'dispositivos';

    protected $fillable = ['contenedor_id', 'uuid', 'modelo', 'firmware', 'estado', 'capabilities'];

    protected $casts = [
        'capabilities' => 'array',
    ];

    public function contenedor()
    {
        return $this->belongsTo(Contenedor::class, 'contenedor_id');
    }

    public function lecturas()
    {
        return $this->hasMany(Lectura::class, 'dispositivo_id');
    }
}
