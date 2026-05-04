<?php

namespace App\Models;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Model;

class HistorialComparacion extends Model
{
    protected $table = 'historial_comparaciones';
    // Relación con los productos
    public function producto1()
    {
        return $this->belongsTo(Producto::class, 'id_producto_1');
    }
    public function producto2()
    {
        return $this->belongsTo(Producto::class, 'id_producto_2');
    }
    public function producto3()
    {
        return $this->belongsTo(Producto::class, 'id_producto_3');
    }

    // Relación con el usuario
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }
}
