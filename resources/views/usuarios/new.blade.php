@extends('layout')
@section('title','Registro Usuario')
@section('content')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <h3 class="mt-4 mb-3">Registro de Usuario</h3>

    <form id="form" action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <br>
        <div class="row">
            <div class="col-md-4">
                <label for="name">Nombre completo</label>
                <input type="text" id="name" name="name" class="form-control"
                       placeholder="Ingrese nombre" value="{{ old('name') }}">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-md-4">
                <label for="identificacion">Identificación</label>
                <input type="text" id="identificacion" name="identificacion" class="form-control"
                       placeholder="Ingrese identificación" value="{{ old('identificacion') }}">
                @error('identificacion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-md-4">
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" class="form-control"
                       placeholder="Ingrese correo" value="{{ old('email') }}">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

        <div class="row">
            <div class="col-md-4">
                <label for="user_name">Nombre de usuario</label>
                <input type="text" name="user_name" id="user_name" class="form-control"
                       placeholder="Ingrese nombre de usuario" value="{{ old('user_name') }}">
                @error('user_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <br>

       
       <div class="row">
                <div class="col-md-4">
                <label for="password">Contraseña:</label>
                <div class="input-group">
                    <input type="password" id="password" name="password" class="form-control minlength="8" required required placeholder="Mínimo 8 caracteres">              
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                        <span id="eyeIcon">👁</span>
                    </button>
                </div>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <script>
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            let show = false;
            togglePassword.addEventListener('click', () => {
                show = !show;
                password.type = show ? 'text' : 'password';
                eyeIcon.textContent = show ? '👁️‍🗨️' : '👁️';
            });
        </script>
        <br>

        <div class="row mb-3">
            <div class="col-md-3">
                <label for="rol_id">Rol: </label>
                <select id="rol_id" name="rol_id" class="form-control" @error('rol_id') is-invalid @enderror">

                    <option value="">Selecciona...</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" 
                            {{ old('rol_id') == $role->id ? 'selected' : '' }}>
                            {{ $role->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('rol_id')
                    <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>
        </div>
        <br>

        <input type="hidden" name="estado" value="1">
        <input type="hidden" name="fecha_registro" value="{{ date('Y-m-d') }}">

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
        }
    });
</script>
@stop()
