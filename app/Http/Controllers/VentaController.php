<?php

namespace App\Http\Controllers;

use App\Models\Venta;

class VentaController extends Controller
{
    public function index()
    {
        $datos = Venta::with('usuario')->get();

        return view('ventas.index', compact('datos'));
    }
}
