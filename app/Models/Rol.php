<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';
    protected $fillable = ['nombre', 'descripcion'];

    // Constantes para usar en el código
    const ADMIN = 1;
    const EMPLEADO = 2;
    const CLIENTE = 3;

    public function users()
    {
        return $this->hasMany(User::class, 'role');
    }
}