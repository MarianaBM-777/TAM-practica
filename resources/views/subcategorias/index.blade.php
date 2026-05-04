@extends('layout')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Listado de Subcategorías</h1>

    {{-- Mensajes de éxito / error --}}
    @if(session('message'))
        <div class="alert alert-{{ session('type') }}">
            {{ session('message') }}
        </div>
    @endif

    <a href="{{ url('subcategorias/create') }}" class="btn btn-primary mb-3">
        Nueva Subcategoría
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($datos as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->descripcion }}</td>

                    {{-- Relación con categoría --}}
                    <td>{{ $item->categoria->descripcion ?? 'Sin categoría' }}</td>

                    <td>
                        <a href="{{ url('subcategorias/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ url('subcategorias/'.$item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar esta subcategoría?')">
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
