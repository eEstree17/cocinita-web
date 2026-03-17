<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Producto extends Model
{
    //use SoftDeletes;

    protected $table = 'productos';

    protected $fillable = [
        'codigo', 'nombre', 'slug', 'descripcion', 'precio', 'costo',
        'categoria_id', 'proveedor_id', 'stock', 'stock_minimo',
        'imagen_principal', 'imagenes_adicionales', 'ingredientes',
        'alergenos', 'tiempo_preparacion', 'disponible', 'destacado'
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'costo' => 'decimal:2',
        'imagenes_adicionales' => 'array',
        'ingredientes' => 'array',
        'alergenos' => 'array',
        'disponible' => 'boolean',
        'destacado' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($producto) {
            if (empty($producto->slug)) {
                $producto->slug = Str::slug($producto->nombre);
            }
            if (empty($producto->codigo)) {
                $producto->codigo = 'PROD-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            }
        });
    }

    /**
     * Relación con la categoría
     */
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    /**
     * Relación con el proveedor (¡ESTA ES LA QUE FALTA!)
     */
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    /**
     * Relación con los detalles de pedidos
     */
    public function detallePedidos()
    {
        return $this->hasMany(DetallePedido::class);
    }

    /**
     * Accesor para la imagen
     */
    public function getImagenAttribute()
    {
        return $this->imagen_principal ?? 'https://via.placeholder.com/400x300?text=Producto';
    }

    /**
     * Accesor para el precio formateado
     */
    public function getPrecioFormateadoAttribute()
    {
        return '$' . number_format($this->precio, 2);
    }

    /**
     * Scope para productos disponibles
     */
    public function scopeDisponibles($query)
    {
        return $query->where('disponible', true);
    }

    /**
     * Scope para productos destacados
     */
    public function scopeDestacados($query)
    {
        return $query->where('destacado', true);
    }
}