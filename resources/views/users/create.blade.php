@extends('layouts.app')

@section('title', 'Nuevo usuario')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Registrar usuario</h1>
        <p class="page-description">Agrega un nuevo usuario al sistema de asistencia.</p>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-error">
                <strong>No se pudo completar el registro.</strong>
                <ul style="margin:8px 0 0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="name">Nombre completo</label>
                    <input class="form-control" type="text" id="name" name="name"
                           value="{{ old('name') }}" placeholder="Ingrese el nombre completo" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input class="form-control" type="email" id="email" name="email"
                           value="{{ old('email') }}" placeholder="ejemplo@correo.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Contraseña</label>
                    <input class="form-control" type="password" id="password" name="password"
                           placeholder="Mínimo 8 caracteres" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmar contraseña</label>
                    <input class="form-control" type="password" id="password_confirmation"
                           name="password_confirmation" placeholder="Repita la contraseña" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="rol">Rol del usuario</label>
                    <select class="form-control" id="rol" name="rol" required>
                        <option value="">Seleccione un rol</option>
                        <option value="docente" {{ old('rol') === 'docente' ? 'selected' : '' }}>Docente</option>
                        <option value="director" {{ old('rol') === 'director' ? 'selected' : '' }}>Director</option>
                        <option value="administrador" {{ old('rol') === 'administrador' ? 'selected' : '' }}>Administrador</option>
                    </select>
                </div>

            </div>

            <div class="form-actions" style="justify-content:flex-end;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar usuario</button>
            </div>
        </form>

    </div>
</div>

@endsection