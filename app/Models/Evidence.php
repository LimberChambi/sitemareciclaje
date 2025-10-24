<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evidence extends Model
{
    use HasFactory;

    protected $table = 'evidences';

    protected $fillable = [
        'user_id',
        'meta_id',
        'tipo_basura',
        'material',
        'cantidad_kg',
        'comentario',
        'archivo_path',
        'estado',
        'puntos_asignados',
        'reviewed_by',
        'reviewed_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function meta()
    {
        return $this->belongsTo(Meta::class);
    }
}
