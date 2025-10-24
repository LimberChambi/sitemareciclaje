<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\EventoRecoleccion;

class RecolectorExterno extends Model
{
    use HasFactory;

    protected $table = 'recolectores_externos';

    protected $fillable = ['nombre', 'tipo', 'contacto', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function eventos()
    {
        return $this->hasMany(EventoRecoleccion::class, 'recolectado_por_id');
    }
}
