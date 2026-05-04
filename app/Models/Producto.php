<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'precio',
        'caracteristicas',
        'stock',
        'costo',
        'subcategoria_id'
    ];

    // Un producto pertenece a una subcategoría
    public function subcategoria()
    {
        return $this->belongsTo(Subcategoria::class);
    }

    // Un producto puede tener muchas calificaciones
    public function calificaciones()
    {
        return $this->hasMany(Calificacion::class);
    }

    // Un producto puede estar en muchos detalles de venta
    public function detallesVenta()
    {
        return $this->hasMany(DetalleVenta::class);
    }
}
