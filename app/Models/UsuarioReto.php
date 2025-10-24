<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Reto;

class UsuarioReto extends Model
{
    use HasFactory;

    protected $table = 'usuario_retos';

    protected $fillable = ['usuario_id', 'reto_id', 'estado', 'progreso', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function reto()
    {
        return $this->belongsTo(Reto::class, 'reto_id');
    }
}
