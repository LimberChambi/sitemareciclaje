<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Recompensa;

class UsuarioRecompensa extends Model
{
    use HasFactory;

    protected $table = 'usuario_recompensas';

    protected $fillable = ['usuario_id', 'recompensa_id', 'canjeado_en', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function recompensa()
    {
        return $this->belongsTo(Recompensa::class, 'recompensa_id');
    }
}
