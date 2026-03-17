<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrito extends Model
{
    protected $fillable = ['user_id', 'session_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(CarritoItem::class);
    }

    public function getTotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->producto->precio * $item->cantidad;
        });
    }

    public function getTotalFormateadoAttribute()
    {
        return '$' . number_format($this->total, 2);
    }

    public function getCantidadItemsAttribute()
    {
        return $this->items->sum('cantidad');
    }
}