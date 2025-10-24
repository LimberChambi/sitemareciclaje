<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Basurero extends Model
{
    use HasFactory;

    protected $table = 'basureros';

    protected $fillable = ['user_id', 'nombre', 'descripcion', 'codigo', 'tipo'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
