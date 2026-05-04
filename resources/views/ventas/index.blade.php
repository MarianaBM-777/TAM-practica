@extends('layout')

@section('content')
<div class="container mt-4">

    <h1 class="mb-4">Listado de Ventas</h1>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Código Factura</th>
                <th>Fecha</th>
                <th>Canal de Venta</th>
                <th>Valor</th>
                <th>Usuario</th>
            </tr>
        </thead>

        <tbody>
            @foreach($datos as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->cod_factura }}</td>
                    <td>{{ $item->fecha }}</td>
                    <td>{{ $item->canal_venta }}</td>
                    <td>${{ number_format($item->valor, 2) }}</td>
                    <td>{{ $item->usuario->nombre ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>

    </table>

</div>
@endsection
