<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;

class ProveedorController extends Controller
{
    public function index()
    {
        $datos = Proveedor::all();

        return view('proveedores.index', compact('datos'));
    }
}
