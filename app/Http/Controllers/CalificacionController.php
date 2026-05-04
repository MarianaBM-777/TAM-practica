<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calificacion;
use App\Models\Producto;
use App\Models\Usuario;
use Illuminate\Support\Facades\Validator;

class CalificacionController extends Controller
{
    // LISTAR
    public function index()
    {
        $datos = Calificacion::with(['producto', 'usuario'])->get();
        return view('calificaciones.index', compact('datos'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        $productos = Producto::all();
        $usuarios = Usuario::all();
        return view('calificaciones.new', compact('productos', 'usuarios'));
    }

    // GUARDAR
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'estado'      => 'required|max:255',
            'observacion' => 'required|max:255',
            'puntuacion'  => 'required|integer|min:1|max:5',
            'producto_id' => 'required',
            'usuario_id'  => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Calificacion::create($request->all());

        return redirect('calificaciones')->with('type','success')
                                         ->with('message','Calificación creada exitosamente');
    }

    // FORMULARIO EDITAR
    public function edit(Calificacion $calificacion)
    {
        $productos = Producto::all();
        $usuarios = Usuario::all();
        return view('calificaciones.edit', compact('calificacion', 'productos', 'usuarios'));
    }

    // ACTUALIZAR
    public function update(Request $request, Calificacion $calificacion)
    {
        $validator = Validator::make($request->all(), [
            'estado'      => 'required|max:255',
            'observacion' => 'required|max:255',
            'puntuacion'  => 'required|integer|min:1|max:5',
            'producto_id' => 'required',
            'usuario_id'  => 'required'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $calificacion->update($request->all());

        return redirect('calificaciones')->with('type','warning')
                                         ->with('message','Calificación actualizada exitosamente');
    }

    // ELIMINAR
    public function destroy(Calificacion $calificacion)
    {
        $calificacion->delete();

        return redirect('calificaciones')->with('type','danger')
                                         ->with('message','La calificación se eliminó');
    }
}
