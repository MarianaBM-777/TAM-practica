@extends('layout')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Listado de Calificaciones</h1>

    @if(session('message'))
        <div class="alert alert-{{ session('type') }}">
            {{ session('message') }}
        </div>
    @endif

    <a href="{{ url('calificaciones/create') }}" class="btn btn-primary mb-3">
        Nueva Calificación
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Estado</th>
                <th>Observación</th>
                <th>Puntuación</th>
                <th>Producto</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach($datos as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->estado }}</td>
                    <td>{{ $item->observacion }}</td>
                    <td>{{ $item->puntuacion }}</td>

                    <td>{{ $item->producto->nombre ?? 'Sin producto' }}</td>
                    <td>{{ $item->usuario->nombre ?? 'Sin usuario' }}</td>

                    <td>
                        <a href="{{ url('calificaciones/'.$item->id.'/edit') }}" class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <form action="{{ url('calificaciones/'.$item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('¿Seguro que deseas eliminar esta calificación?')">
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
