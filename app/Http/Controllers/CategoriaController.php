<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Support\Facades\Validator;

class CategoriaController extends Controller
{
    public function index()
    {
        $datos = Categoria::all();
        return view('categorias.index', compact('datos'));
    }

    public function create()
    {
        return view('categorias.new');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'descripcion' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Categoria::create($request->all());

        return redirect('categorias')->with('type','success')
                                     ->with('message','Categoría creada exitosamente');
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $validator = Validator::make($request->all(), [
            'descripcion' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $categoria->update($request->all());

        return redirect('categorias')->with('type','warning')
                                     ->with('message','Categoría actualizada exitosamente');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect('categorias')->with('type','danger')
                                     ->with('message','La categoría se eliminó');
    }
}
