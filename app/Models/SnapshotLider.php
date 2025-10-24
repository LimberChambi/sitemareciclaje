<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class SnapshotLider extends Model
{
    use HasFactory;

    protected $table = 'snapshot_lideres';

    protected $fillable = ['fecha_snapshot', 'usuario_id', 'puntos', 'posicion'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
