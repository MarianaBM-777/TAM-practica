@extends('layout')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Listado de Productos</h1>

    {{-- Mensajes de éxito / error --}}
    @if(session('message'))
        <div class="alert alert-{{ session('type') }}">
            {{ session('message') }}
        </div>
    @endif

    <a href="{{ url('productos/create') }}" class="btn btn-primary mb-3">
        Nuevo Producto
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Características</th>
                <th>Stock</th>
                <th>Costo</th>
                <th>Subcategoría</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($datos as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nombre }}</td>
                    <td>${{ number_format($item->precio, 2) }}</td>
                    <td>{{ $item->caracteristicas }}</td>
                    <td>{{ $item->stock }}</td>
                    <td>${{ number_format($item->costo, 2) }}</td>

                    {{-- Relación con subcategoría --}}
                    <td>{{ $item->subcategoria->descripcion ?? 'Sin subcategoría' }}</td>

                    <td>
                        <a href="{{ url('productos/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ url('productos/'.$item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar este producto?')">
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
