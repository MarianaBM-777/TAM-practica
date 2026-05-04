<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


class UsuarioController extends Controller
{

    public function login(Request $request)
    {
        if (Auth::attempt($request->only('email','password'))){
            if (Auth::user()->estado == 1){
                return redirect()->intended('landing');
            } 
            
            Auth::logout();
            return redirect('login')->with('type', 'danger')
                ->with('message', 'Su usuario no se encuentra activo');
        }

        // Si las credenciales son incorrectas
        return redirect('login')->with('type', 'danger')
                    ->with('message', 'Credenciales incorrectas');
    }

    public function index()
    {
        
        $datos = Usuario::with('role')->get();
        return view('usuarios.index', compact('datos'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('usuarios.new', compact('roles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            
            'estado'          => 'required|in:0,1',
            'fecha_registro' => 'required|date',
            'name'          => 'required|max:255',
            'identificacion'  => 'required|max:20',
            'email'          => 'required|email|unique:usuarios,email',
            'password'      => 'required|max:255',
            'user_name'       => 'required|max:255|unique:usuarios,user_name',
            'rol_id'          => 'required|in:1,2,3,4',
            
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Encriptar contraseña
        $request['estado'] = $request['estado'] == '1' ? "1" : "0";
        $request['password'] = Hash::make($request['password']);

        Usuario::create($request->all());

        return redirect('usuarios')->with('type', 'success')
                                   ->with('message', 'Usuario registrado exitosamente');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(Usuario $usuario)
    {
        $roles = Role::all();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        $validator = Validator::make($request->all(), [
            'estado'          => 'required|in:0,1',
            'fecha_registro' => 'required|date',
            'name'          => 'required|max:255',
            'identificacion'  => 'required|max:20',
            'email'          => 'required|email|unique:usuarios,email',
            'password'      => 'required|max:255',
            'user_name'       => 'required|max:255|unique:usuarios,user_name',
            'rol_id'          => 'required|in:1,2,3,4',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Si el usuario escribió una nueva contraseña, la encriptamos
        if ($request->filled('password')) {
            $request['password'] = Hash::make($request['password']);
        } else {
            // Si no escribió nueva contraseña, no la actualizamos
            unset($request['password']);
        }
         
        $request['estado'] = $request['estado'] == '1' ? "1" : "0";
        $usuario->update($request->all());

        return redirect('usuarios')->with('type', 'warning')
                                   ->with('message', 'Usuario actualizado exitosamente');
    }

    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        if($usuario){
            $usuario->delete();
            return redirect()->route('usuarios.index',)
                            ->with('type','danger')
                            ->with('message','El USUARIO se ELIMINÓ');
        }
    }
}
