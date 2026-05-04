@extends('layout')
@section('title','Rol')
@section('content')
     <!-- Bootstrap CSS (necesario) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <h3 class="mt-4 mb-3">Registrar nuevo ROL</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups…</strong> Revisa los errores:<br><br>
            <ul>
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form id="form" action="{{ url('roles') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-4">
                <label for="nombre">Nombre del Rol:</label>
                <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej: Administrador" required>
                @error('Nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>
        <button class="btn btn-success">Guardar</button>
        <a href="{{ url('instrumentos') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@stop()
@section('js')
    <script src="{{ asset('js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('js/localization/messages_es.min.js') }}"></script>

    <script>
        $("#form").validate({
            rules: {
                Nombre: {
                    required: true,
                    maxlength: 100
                }
            }
        });
    </script>
    <!-- Bootstrap JS (opcional, para modals, dropdowns, etc.) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stop()
