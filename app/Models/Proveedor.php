<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores'; // o 'proveedors' según tu BD

    protected $fillable = [
        'nombre', 'contacto', 'telefono', 'email', 
        'direccion', 'rfc', 'notas', 'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /**
     * Relación con productos
     */
    public function productos()
    {
        return $this->hasMany(Producto::class, 'proveedor_id');
    }
}