<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Subcategoria;
use Illuminate\Support\Facades\Validator;

class ProductoController extends Controller
{
    // LISTAR
    public function index()
    {
        $datos = Producto::with('subcategoria')->get();
        return view('productos.index', compact('datos'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        $subcategorias = Subcategoria::all();
        return view('productos.new', compact('subcategorias'));
    }

    // GUARDAR
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre'          => 'required|max:255',
            'precio'          => 'required|numeric',
            'caracteristicas' => 'required|max:255',
            'stock'           => 'required|integer',
            'costo'           => 'required|numeric',
            'subcategoria_id' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Producto::create($request->all());

        return redirect('productos')->with('type','success')
                                    ->with('message','Producto creado exitosamente');
    }

    // FORMULARIO EDITAR
    public function edit(Producto $producto)
    {
        $subcategorias = Subcategoria::all();
        return view('productos.edit', compact('producto', 'subcategorias'));
    }

    // ACTUALIZAR
    public function update(Request $request, Producto $producto)
    {
        $validator = Validator::make($request->all(), [
            'nombre'          => 'required|max:255',
            'precio'          => 'required|numeric',
            'caracteristicas' => 'required|max:255',
            'stock'           => 'required|integer',
            'costo'           => 'required|numeric',
            'subcategoria_id' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $producto->update($request->all());

        return redirect('productos')->with('type','warning')
                                    ->with('message','Producto actualizado exitosamente');
    }

    // ELIMINAR
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect('productos')->with('type','danger')
                                    ->with('message','Producto eliminado exitosamente');
    }
}
