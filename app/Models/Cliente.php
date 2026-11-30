<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'dni_ruc',
        'nombre',
        'tipo',
        'telefono',
        'correo'
    ];

    public function tramites()
    {
        return $this->hasMany(Tramite::class, 'cliente_id');
    }
}