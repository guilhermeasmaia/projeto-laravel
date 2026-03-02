<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
protected $fillable = [
    'nome',
    'email',
    'senha',
    'perfil_id'
];

public function perfil()
{
    return $this->belongsTo(Perfil::class);
}
}
