<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    // LISTAR
    public function index()
    {
        $datos = Role::all();
        return view('roles.index', compact('datos'));
    }

    // FORMULARIO CREAR
    public function create()
    {
        return view('roles.new');
    }

    // GUARDAR
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        Role::create($request->all());

        return redirect('roles')->with('type','success')
                                ->with('message','Rol creado exitosamente');
    }

    // FORMULARIO EDITAR
    public function edit(Role $rol)
    {
        return view('role.edit', compact('rol'));
    }

    // ACTUALIZAR
    public function update(Request $request, Role $rol)
    {
        $validator = Validator::make($request->all(), [
            'nombre' => 'required|max:255'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $rol->update($request->all());

        return redirect('roles')->with('type','warning')
                                ->with('message','Rol actualizado exitosamente');
    }

    // ELIMINAR
    public function destroy(Role $rol)
    {
        $rol->delete();

        return redirect('roles')->with('type','danger')
                                ->with('message','El rol se eliminó');
    }
}
