<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subcategoria;
use App\Models\Categoria;
use Illuminate\Support\Facades\Validator;
use App\Models\HistorialComparacion;

class HistorialController extends Controller
{
    public function index()
    {
        $datos = Subcategoria::with('categoria')->get();
        return view('subcategorias.index', compact('datos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('subcategorias.new', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'descripcion'  => 'required|max:255',
            'categoria_id' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Subcategoria::create($request->all());

        return redirect('subcategorias')->with('type','success')
                                        ->with('message','Subcategoría creada exitosamente');
    }

    public function edit(Subcategoria $subcategoria)
    {
        $categorias = Categoria::all();
        return view('subcategorias.edit', compact('subcategoria', 'categorias'));
    }

    public function update(Request $request, Subcategoria $subcategoria)
    {
        $validator = Validator::make($request->all(), [
            'descripcion'  => 'required|max:255',
            'categoria_id' => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $subcategoria->update($request->all());

        return redirect('subcategorias')->with('type','warning')
                                        ->with('message','Subcategoría actualizada exitosamente');
    }

    public function destroy(Subcategoria $subcategoria)
    {
        $subcategoria->delete();

        return redirect('subcategorias')->with('type','danger')
                                        ->with('message','La subcategoría se eliminó');
    }
}
