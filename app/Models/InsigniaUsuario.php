<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Insignia;

class InsigniaUsuario extends Model
{
    use HasFactory;

    protected $table = 'insignias_usuario';

    protected $fillable = ['usuario_id', 'insignia_id', 'otorgado_en', 'meta'];

    protected $casts = [
        'meta' => 'array',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function insignia()
    {
        return $this->belongsTo(Insignia::class, 'insignia_id');
    }
}
