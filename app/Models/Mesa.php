<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $fillable = [
        'codigo', 'capacidad', 'ubicacion', 'estado', 'activa'
    ];

    protected $casts = [
        'activa' => 'boolean',
    ];

    public function ordenes()
    {
        return $this->hasMany(Orden::class);
    }

    public function ordenActiva()
    {
        return $this->hasOne(Orden::class)->where('estado', '!=', 'entregado');
    }

    public function scopeLibres($query)
    {
        return $query->where('estado', 'libre')->where('activa', true);
    }
}