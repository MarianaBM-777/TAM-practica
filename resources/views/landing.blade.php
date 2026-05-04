@extends('layout')
@section('title','Saludo')
@section('content')
    <h1 class="text-center">Bienvenido a TAM | Landing</h1>

    @auth
        <div class="text-center mt-4">
            <h4>Hola, {{ Auth::user()->user_name }}</h4>
            <p>Rol: <strong>{{ Auth::user()->role->nombre }}</strong></p>
            <p><small>Registrado desde: {{ Auth::user()->created_at->format('d/m/Y') }}</small></p>
        </div>
    @else
        <div class="text-center mt-4 text-danger">
            <p>No has iniciado sesión.</p>
        </div>
    @endauth
@stop()
