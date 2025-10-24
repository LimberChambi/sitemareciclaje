<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class TransaccionPunto extends Model
{
    use HasFactory;

    protected $table = 'transacciones_puntos';

    protected $fillable = ['usuario_id', 'puntos', 'motivo', 'meta', 'ocurrio_en'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
