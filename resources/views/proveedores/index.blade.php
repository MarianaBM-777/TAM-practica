@extends('layout')
@section('title','Proveedores')
@section('content')

    <h3 class="text-center">Módulo de Proveedores</h3>

    <div class="text-end">
        <a href="{{url('proveedores/create')}}" class="btn btn-primary">Nuevo</a>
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
            <th>Correo</th>
            <th>Acciones</th>
        </thead>

        <tbody>
            @foreach ($datos as $proveedor)
                <tr>
                    <td>
                        {{ $proveedor->id }}
                    </td>
                    <td>
                        {{ $proveedor->nombre }}
                    </td>
                    <td>
                        {{ $proveedor->correo }}
                    </td>
            
                    <td>
                        <a href="{{ route('proveedores.edit',$proveedor->id) }}" class="btn btn-info">
                            <img src="{{ url('img/editar.png') }}" width="25">
                        </a>
                        
                        <form action="{{ route('proveedores.destroy',$proveedor->id) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-danger" onclick="return confirm('¿Quiere eliminar el registro?')">
                                <img src="{{ url('img/eliminar.png') }}" width="25">
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

@stop()
