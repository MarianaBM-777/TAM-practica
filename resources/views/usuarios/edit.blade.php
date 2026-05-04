@extends('layout')
@section('title','Edición Usuario')

@section('content')
    <h3 class="mt-4 mb-3">Editar Usuario</h3>

    <form id="form" action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- NOMBRE --}}
        <div class="row">
            <div class="col-md-4">
                <label for="name">Nombre completo</label>
                <input type="text" name="name" id="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('nombre', $usuario->nombre) }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- IDENTIFICACIÓN --}}
        <div class="row">
            <div class="col-md-4">
                <label for="identificacion">Identificación</label>
                <input type="text" name="identificacion" id="identificacion"
                       class="form-control @error('identificacion') is-invalid @enderror"
                       value="{{ old('identificacion', $usuario->identificacion) }}">
                @error('identificacion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- CORREO --}}
        <div class="row">
            <div class="col-md-4">
                <label for="email">Correo electrónico</label>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email', $usuario->email) }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- USERNAME --}}
        <div class="row">
            <div class="col-md-4">
                <label for="user_name">Nombre de usuario</label>
                <input type="text" name="user_name" id="user_name"
                       class="form-control @error('user_name') is-invalid @enderror"
                       value="{{ old('user_name', $usuario->user_name) }}">
                @error('user_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- CONTRASEÑA ACTUAL --}}
        <div class="row">
            <div class="col-md-4">
                <label for="contrasena_actual">Contraseña actual</label>
                <input type="password" id="contrasena_actual" class="form-control" 
                       value="{{ $usuario->contrasena }}" readonly>
            </div>
        </div>
        <br>

        {{-- NUEVA CONTRASEÑA --}}
        <div class="row">
            <div class="col-md-4">
                <label for="password">Nueva contraseña</label>
                <input type="password" name="password" id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Ingrese nueva contraseña">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- ROL --}}
        <div class="row">
            <div class="col-md-4">
                <label for="rol_id">Seleccione el rol</label>
                <select name="rol_id" id="rol_id"
                        class="form-control @error('rol_id') is-invalid @enderror">
                    <option value="">Selecciona...</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" 
                            {{ (old('rol_id', $usuario->rol_id) == $role->id) ? 'selected' : '' }}>
                            {{ $role->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('rol_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        {{-- ESTADO --}}
        <div class="row">
            <div class="col-md-4">
                <label for="estado">Seleccione estado de usuario</label>
                <select name="estado" id="estado"
                        class="form-control @error('estado') is-invalid @enderror">
                    <option value="1" {{ $usuario->estado == 1 ? 'selected' : '' }}>Activo</option>
                    <option value="0" {{ $usuario->estado == 0 ? 'selected' : '' }}>Inactivo</option>
                </select>
                @error('estado')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        <button class="btn btn-success">Guardar</button>
        <a href="{{ url('usuarios') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@stop()

@section('js')
<script src="{{ url('js/jquery.validate.min.js') }}"></script>
<script src="{{ url('js/localization/messages_es.min.js') }}"></script>

<script>
    $("#form").validate({
        rules: {
            name: { 
                required: true, 
                maxlength: 255 
            },
            identificacion: { 
                required: true, 
                maxlength: 20 
            },
            email: { 
                required: true, 
                email: true 
            },
            user_name: { 
                required: true, 
                maxlength: 255 
            },
            password: { 
                required: true, 
                maxlength: 255 
            },
            rol_id: { 
                required: true 
            },
            estado: { 
                required: true 
            }
        },
        messages: {
            name: { required: "El nombre es obligatorio" },
            identificacion: { required: "La identificación es obligatoria" },
            email: { required: "El correo es obligatorio", email: "Correo inválido" },
            user_name: { required: "El usuario es obligatorio" },
            rol_id: { required: "Debe seleccionar un rol" },
            estado: { required: "Debe seleccionar un estado" }
        },
        errorClass: "is-invalid",
        validClass: "is-valid"
    });
</script>
@stop()
