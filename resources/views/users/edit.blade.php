@extends('layouts.app')

@section('title', 'Editar usuario')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Editar usuario</h1>
        <p class="page-description">Modifica los datos de {{ $user->name }}.</p>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-error">
                <strong>No se pudo completar la actualización.</strong>
                <ul style="margin:8px 0 0; padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label class="form-label" for="name">Nombre completo</label>
                    <input class="form-control" type="text" id="name" name="name"
                           value="{{ old('name', $user->name) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Correo electrónico</label>
                    <input class="form-control" type="email" id="email" name="email"
                           value="{{ old('email', $user->email) }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Nueva contraseña (opcional)</label>
                    <input class="form-control" type="password" id="password" name="password"
                           placeholder="Dejar vacío para no cambiarla">
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirmation">Confirmar nueva contraseña</label>
                    <input class="form-control" type="password" id="password_confirmation"
                           name="password_confirmation">
                </div>

                <div class="form-group">
                    <label class="form-label" for="rol">Rol del usuario</label>
                    <select class="form-control" id="rol" name="rol" required>
                        @foreach(['docente' => 'Docente', 'director' => 'Director', 'administrador' => 'Administrador'] as $valor => $texto)
                            <option value="{{ $valor }}" {{ old('rol', $user->rol) === $valor ? 'selected' : '' }}>
                                {{ $texto }}
                            </option>
                        @endforeach
                    </select>
                </div>

            </div>

            <div class="form-actions" style="justify-content:flex-end;">
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar usuario</button>
            </div>
        </form>

    </div>
</div>

@endsection