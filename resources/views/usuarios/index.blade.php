@extends('layout')
@section('title','Usuarios')
@section('content')
    <h3 class="text-center">Listado de Usuarios</h3>
    <div class="text-end">
        <a href="{{url('usuarios/create')}}" class="btn btn-primary">Nuevo</a>
    </div>
    @if(session('type'))
        <div class="alert alert-{{ session('type') }} alert-dismissible fade show" role="alert">
            <strong>Noticia:</strong>{{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <table class="table">
        <thead>
            <th>Id</th>
            <th>Nombre</th>
            <th>user_name</th>
            <th>identificacion</th>
            <th>Fecha_registro</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Estado</th>
            <th>Acciones</th>
        </thead>
        <tbody>
            @foreach ($datos as $usuario)
                <tr>
                    <td>
                        {{ $usuario->id }}
                    </td>
                    <td>
                        {{ $usuario->name }}
                    </td>
                    <td>
                        {{ $usuario->user_name }}
                    </td>
                    <td>
                        {{ $usuario->identificacion }}
                    </td>
                    <td>
                        {{ $usuario->fecha_registro}}
                    </td>
                    <td>
                        {{ $usuario->email }}
                    </td>
                    <td>
                        {{ $usuario->role->nombre }}
                    </td>
                    <td>
                        @if($usuario->estado==1)
                        <label for="" class="btn btn-success">Activo</label>
                        @else
                        <label for="" class="btn btn-warning">Inactivo</label>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('usuarios.edit',$usuario->id) }}" class="btn btn-info">
                            <img src="{{ url('img/editar.png') }}" width="25">
                        </a>
                        <form action="{{ route('usuarios.destroy',$usuario->id) }}" method="POST">

                            @csrf
                            @method("DELETE")
                            <button class="btn btn-danger" onclick="return confirm('¿Quiere eliminar el registro')">
                                <img src="{{ url('img/eliminar.png') }}" width="25">
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop()