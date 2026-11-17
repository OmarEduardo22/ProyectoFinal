
@extends('layouts.app')

@section('title', 'Nuevo encargado')

@section('header', 'Nuevo encargado')

@section('content')

<div class="encargado-create-header">
    <div>
        <h1>Registrar encargado</h1>
        <p>Ingresa los datos del padre, madre o encargado del estudiante.</p>
    </div>

    <a href="{{ route('encargados.index') }}" class="encargado-create-back">
        ← Volver
    </a>
</div>

<div class="card encargado-create-card">

    <div class="encargado-create-card-header">
        <div>
            <h2>Información del encargado</h2>
            <p>Completa los datos para registrar un nuevo encargado.</p>
        </div>
    </div>

    <div class="encargado-create-body">

        @if($errors->any())
            <div class="encargado-create-alert">
                <strong>No se pudo completar el registro.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('encargados.store') }}"
            method="POST"
            class="encargado-create-form"
        >
            @csrf

            <div class="encargado-create-section">

                <div class="encargado-create-section-title">
                    <h3>Datos personales</h3>
                    <p>Información básica del encargado.</p>
                </div>

                <div class="encargado-create-grid">

                    <div class="encargado-create-group">
                        <label for="nombre">Nombre</label>
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Carlos"
                            required
                        >
                        @error('nombre')
                            <span class="encargado-create-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="encargado-create-group">
                        <label for="apellido">Apellido</label>
                        <input
                            type="text"
                            id="apellido"
                            name="apellido"
                            value="{{ old('apellido') }}"
                            placeholder="Pérez"
                            required
                        >
                        @error('apellido')
                            <span class="encargado-create-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

            </div>

            <div class="encargado-create-section">

                <div class="encargado-create-section-title">
                    <h3>Información de contacto</h3>
                    <p>Datos utilizados para comunicarse con el encargado.</p>
                </div>

                <div class="encargado-create-grid">

                    <div class="encargado-create-group">
                        <label for="telefono">Teléfono</label>
                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="{{ old('telefono') }}"
                            placeholder="+50499999999"
                            required
                        >
                        @error('telefono')
                            <span class="encargado-create-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="encargado-create-group">
                        <label for="email">
                            Correo electrónico <span>(opcional)</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="correo@ejemplo.com"
                        >
                        @error('email')
                            <span class="encargado-create-error">{{ $message }}</span>
                        @enderror
                    </div>

                </div>

            </div>

            <div class="encargado-create-section">

                <div class="encargado-create-section-title">
                    <h3>Estado</h3>
                    <p>Define si el encargado estará disponible en el sistema.</p>
                </div>

                <div class="encargado-create-group encargado-create-status">
                    <label for="activo">Estado del encargado</label>
                    <select id="activo" name="activo">
                        <option value="1" {{ old('activo', '1') == '1' ? 'selected' : '' }}>
                            Activo
                        </option>
                        <option value="0" {{ old('activo') === '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                </div>

            </div>

            <div class="encargado-create-actions">

                <a
                    href="{{ route('encargados.index') }}"
                    class="encargado-create-btn encargado-create-btn-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="encargado-create-btn encargado-create-btn-primary"
                >
                    Guardar encargado
                </button>

            </div>

        </form>

    </div>

</div>

<style>
.encargado-create-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.encargado-create-header h1 {
    margin: 0 0 5px;
    color: #111827;
    font-size: 25px;
}

.encargado-create-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.encargado-create-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    padding: 0 15px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #ffffff;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s;
}

.encargado-create-back:hover {
    background: #f9fafb;
}

.encargado-create-card {
    overflow: hidden;
}

.encargado-create-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid #e5e7eb;
}

.encargado-create-card-header h2 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 16px;
}

.encargado-create-card-header p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.encargado-create-body {
    padding: 24px;
}

.encargado-create-alert {
    margin-bottom: 24px;
    padding: 13px 15px;
    border: 1px solid #fecaca;
    border-radius: 8px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 12px;
}

.encargado-create-alert strong {
    display: block;
    margin-bottom: 7px;
}

.encargado-create-alert ul {
    margin: 0;
    padding-left: 18px;
}

.encargado-create-alert li {
    margin-bottom: 3px;
}

.encargado-create-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.encargado-create-section:last-of-type {
    margin-bottom: 0;
}

.encargado-create-section-title {
    margin-bottom: 17px;
}

.encargado-create-section-title h3 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 14px;
}

.encargado-create-section-title p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.encargado-create-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.encargado-create-group {
    min-width: 0;
}

.encargado-create-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.encargado-create-group label span {
    color: #9ca3af;
    font-weight: 400;
}

.encargado-create-group input,
.encargado-create-group select {
    width: 100%;
    height: 40px;
    padding: 0 11px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #ffffff;
    color: #374151;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    outline: none;
    box-sizing: border-box;
    transition: .2s;
}

.encargado-create-group input:focus,
.encargado-create-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.encargado-create-group input::placeholder {
    color: #9ca3af;
}

.encargado-create-status {
    max-width: 50%;
}

.encargado-create-error {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 10px;
}

.encargado-create-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    padding-top: 4px;
}

.encargado-create-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    padding: 0 16px;
    border-radius: 7px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    box-sizing: border-box;
    transition: .2s;
}

.encargado-create-btn-primary {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff;
}

.encargado-create-btn-primary:hover {
    background: #1d4ed8;
}

.encargado-create-btn-secondary {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.encargado-create-btn-secondary:hover {
    background: #f9fafb;
}

@media (max-width: 700px) {
    .encargado-create-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .encargado-create-back {
        width: 100%;
    }

    .encargado-create-grid {
        grid-template-columns: 1fr;
    }

    .encargado-create-status {
        max-width: 100%;
    }

    .encargado-create-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .encargado-create-btn {
        width: 100%;
    }
}
</style>

@endsection