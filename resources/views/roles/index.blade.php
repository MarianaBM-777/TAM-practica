@extends('layout')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Listado de Roles</h1>

    {{-- Mensajes de éxito / error --}}
    @if(session('message'))
        <div class="alert alert-{{ session('type') }}">
            {{ session('message') }}
        </div>
    @endif

    <a href="{{ url('roles/create') }}" class="btn btn-primary mb-3">
        Nuevo Rol
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre del Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($datos as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nombre }}</td>

                    <td>
                        <a href="{{ url('roles/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ url('roles/'.$item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este rol?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
