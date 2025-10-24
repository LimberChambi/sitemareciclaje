<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Contenedor;
use App\Models\RecolectorExterno;

class EventoRecoleccion extends Model
{
    use HasFactory;

    protected $table = 'eventos_recoleccion';

    protected $fillable = ['contenedor_id', 'recolectado_por_id', 'peso_kg', 'cantidad_items', 'notas', 'recogido_en'];

    protected $casts = [
        'notas' => 'array',
    ];

    public function contenedor()
    {
        return $this->belongsTo(Contenedor::class, 'contenedor_id');
    }

    public function recolector()
    {
        return $this->belongsTo(RecolectorExterno::class, 'recolectado_por_id');
    }
}
