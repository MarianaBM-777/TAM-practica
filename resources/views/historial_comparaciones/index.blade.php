@extends('layout')
@section('title','Historial de Comparaciones')
@section('content')
    <h3 class="mt-4">Módulo de Historial de Comparaciones</h3>
    <div class="text-end">
        <a href="{{ url('historial_comparaciones/create') }}" class="btn btn-primary">Nuevo</a>
    </div>

    @if(session('type'))
        <div class="alert alert-{{ session('type') }} alert-dismissible fade show" role="alert">
            <strong>Noticia: </strong>{{ session('message') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    <table class="table">
        <thead>
            <th>ID</th>
            <th>Fecha</th>
            <th>Detalle de Comparación</th>
            <th>Acciones</th>
        </thead>

        <tbody>
            @foreach ($datos as $historial_comparacion)
                <tr>
                    <td>
                        {{ $historial_comparacion->id }}
                    </td>
                    <td>
                        {{ $historial_comparacion->fecha }}
                    </td>
                    <td>
                        {{ $historial_comparacion->detalle_comparacion ?? 'Sin detaller' }}
                    </td>
                   
                    <!-- Producto 1 -->
                    <td>
                        @if($historial_comparacion->producto1)
                            {{ $historial_comparacion->producto1->Caracteristicas ?? 'Sin característica' }}
                            
                        @else
                            —
                        @endif
                    </td>

                    
                    <!-- Producto 2 -->
                    <td>
                        @if($historial_comparacion->producto2)
                            {{ $historial_comparacion->producto2->Caracteristicas ?? 'Sin característica' }}
                        @else
                            —
                        @endif
                    </td>

                     !-- Producto 3 -->
                    <td>
                        @if($historial_comparacion->producto3)
                            {{ $historial_comparacion->producto3->Caracteristicas ?? 'Sin característica' }}
                        @else
                            —
                        @endif
                    </td>
            
                
                    <td>
                        <a href="{{ route('historial_comparaciones.edit',$historial_comparacion->id) }}"  class= "btn btn-info">
                           <img src="{{ url('img/editar.gif')  }}" width="25">
                        </a>
                        
                        <form action="{{ route('historial_comparaciones.destroy',$historial_comparacion->id) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button class="btn btn-danger" onclick="return confirm('¿Quiere eliminar el registro?')">
                                <img src="{{ url('img/eliminar.png') }}"  width="25">
                            </button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@stop()