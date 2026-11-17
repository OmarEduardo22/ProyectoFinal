
@extends('layouts.app')

@section('title', 'Nuevo estudiante')

@section('header', 'Nuevo estudiante')

@section('content')

<div class="estudiante-create-header">

    <div>
        <h1>Registrar estudiante</h1>

        <p>
            Ingresa la información del nuevo estudiante.
        </p>
    </div>

    <a
        href="{{ route('estudiantes.index') }}"
        class="estudiante-create-back"
    >
        ← Volver
    </a>

</div>


<div class="card estudiante-create-card">

    <div class="estudiante-create-card-header">
        <div>
            <h2>Información del estudiante</h2>

            <p>
                Registra los datos necesarios para crear el estudiante.
            </p>
        </div>
    </div>


    <div class="estudiante-create-body">

        @if($errors->any())

            <div class="estudiante-create-alert">

                <strong>
                    Hay errores en el formulario.
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('estudiantes.store') }}"
            method="POST"
            class="estudiante-create-form"
        >

            @csrf

            <div class="estudiante-create-section">

                <div class="estudiante-create-section-title">

                    <h3>Información académica</h3>

                    <p>
                        Datos utilizados para identificar al estudiante.
                    </p>

                </div>


                <div class="estudiante-create-grid">

                    {{-- CÓDIGO AUTOMÁTICO --}}
                    <div class="estudiante-create-group">

                        <label>
                            Código del estudiante
                        </label>

                        <div class="estudiante-create-code">
                            <span class="estudiante-create-code-icon">
                                QR
                            </span>

                            <div>
                                <strong>Asignación automática</strong>
                                <small>
                                    El sistema generará el código al guardar.
                                </small>
                            </div>
                        </div>

                    </div>


                    {{-- NOMBRE --}}
                    <div class="estudiante-create-group">

                        <label for="nombre">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Juan"
                            required
                        >

                        @error('nombre')
                            <span class="estudiante-create-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- APELLIDO --}}
                    <div class="estudiante-create-group">

                        <label for="apellido">
                            Apellido
                        </label>

                        <input
                            type="text"
                            id="apellido"
                            name="apellido"
                            value="{{ old('apellido') }}"
                            placeholder="Pérez"
                            required
                        >

                        @error('apellido')
                            <span class="estudiante-create-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- GRADO --}}
                    <div class="estudiante-create-group">

                        <label for="grado">
                            Grado
                        </label>

                        <select
                            id="grado"
                            name="grado"
                            required
                        >
                            <option value="">Seleccione un grado</option>

                            @foreach(['7mo', '8vo', '9no', '10mo', '11vo', '12vo'] as $g)
                                <option
                                    value="{{ $g }}"
                                    {{ old('grado') === $g ? 'selected' : '' }}
                                >
                                    {{ $g }}
                                </option>
                            @endforeach
                        </select>

                        @error('grado')
                            <span class="estudiante-create-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- SECCIÓN --}}
                    <div class="estudiante-create-group">

                        <label for="seccion">
                            Sección
                        </label>

                        <select
                            id="seccion"
                            name="seccion"
                            required
                        >
                            <option value="">Seleccione una sección</option>

                            @foreach(['A', 'B'] as $s)
                                <option
                                    value="{{ $s }}"
                                    {{ old('seccion') === $s ? 'selected' : '' }}
                                >
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>

                        @error('seccion')
                            <span class="estudiante-create-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- ESTADO --}}
                    <div class="estudiante-create-group">

                        <label for="activo">
                            Estado
                        </label>

                        <select
                            id="activo"
                            name="activo"
                        >

                            <option
                                value="1"
                                {{ old('activo', '1') == '1' ? 'selected' : '' }}
                            >
                                Activo
                            </option>

                            <option
                                value="0"
                                {{ old('activo') == '0' ? 'selected' : '' }}
                            >
                                Inactivo
                            </option>

                        </select>

                        @error('activo')
                            <span class="estudiante-create-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- INFORMACIÓN DEL CÓDIGO --}}

            <div class="estudiante-create-notice">

                <div class="estudiante-create-notice-icon">
                    QR
                </div>

                <div>

                    <strong>
                        Código del estudiante
                    </strong>

                    <p>
                        El sistema asignará automáticamente un código
                        consecutivo al guardar el estudiante, por ejemplo:
                        E0001, E0002, E0003.

                        Este código será utilizado para identificar al
                        estudiante durante el registro de asistencia y
                        será el contenido del código QR de su carnet.
                    </p>

                </div>

            </div>


            {{-- ACCIONES --}}

            <div class="estudiante-create-actions">

                <a
                    href="{{ route('estudiantes.index') }}"
                    class="estudiante-create-btn estudiante-create-btn-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="estudiante-create-btn estudiante-create-btn-primary"
                >
                    Guardar estudiante
                </button>

            </div>

        </form>

    </div>

</div>


<style>

.estudiante-create-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.estudiante-create-header h1 {
    margin: 0 0 5px;
    color: #111827;
    font-size: 40px;
}

.estudiante-create-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.estudiante-create-back {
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

.estudiante-create-back:hover {
    background: #f9fafb;
}

.estudiante-create-card {
    overflow: hidden;
}

.estudiante-create-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid #e5e7eb;
}

.estudiante-create-card-header h2 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 16px;
}

.estudiante-create-card-header p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.estudiante-create-body {
    padding: 24px;
}

.estudiante-create-alert {
    margin-bottom: 24px;
    padding: 13px 15px;
    border: 1px solid #fecaca;
    border-radius: 8px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 12px;
}

.estudiante-create-alert strong {
    display: block;
    margin-bottom: 7px;
}

.estudiante-create-alert ul {
    margin: 0;
    padding-left: 18px;
}

.estudiante-create-alert li {
    margin-bottom: 3px;
}

.estudiante-create-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.estudiante-create-section-title {
    margin-bottom: 17px;
}

.estudiante-create-section-title h3 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 14px;
}

.estudiante-create-section-title p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.estudiante-create-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.estudiante-create-group {
    min-width: 0;
}

.estudiante-create-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.estudiante-create-group input,
.estudiante-create-group select {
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

.estudiante-create-group input:focus,
.estudiante-create-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.estudiante-create-group input::placeholder {
    color: #9ca3af;
}

.estudiante-create-error {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 10px;
}

/* CÓDIGO AUTOMÁTICO */

.estudiante-create-code {
    display: flex;
    align-items: center;
    gap: 10px;
    height: 40px;
    padding: 0 11px;
    border: 1px solid #bfdbfe;
    border-radius: 7px;
    background: #eff6ff;
    box-sizing: border-box;
}

.estudiante-create-code-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 27px;
    height: 27px;
    flex-shrink: 0;
    border-radius: 6px;
    background: #2563eb;
    color: #ffffff;
    font-size: 9px;
    font-weight: 700;
}

.estudiante-create-code strong {
    display: block;
    color: #1e40af;
    font-size: 11px;
}

.estudiante-create-code small {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 9px;
}

.estudiante-create-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 24px;
    border: 1px solid #dbeafe;
    border-radius: 8px;
    background: #eff6ff;
}

.estudiante-create-notice-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 35px;
    height: 35px;
    flex-shrink: 0;
    border-radius: 7px;
    background: #2563eb;
    color: #ffffff;
    font-size: 9px;
    font-weight: 700;
}

.estudiante-create-notice strong {
    display: block;
    margin-bottom: 4px;
    color: #1e3a8a;
    font-size: 12px;
}

.estudiante-create-notice p {
    margin: 0;
    color: #1e40af;
    font-size: 10px;
    line-height: 1.5;
}

.estudiante-create-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    padding-top: 4px;
}

.estudiante-create-btn {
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

.estudiante-create-btn-primary {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff;
}

.estudiante-create-btn-primary:hover {
    background: #1d4ed8;
}

.estudiante-create-btn-secondary {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.estudiante-create-btn-secondary:hover {
    background: #f9fafb;
}

@media (max-width: 700px) {

    .estudiante-create-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .estudiante-create-back {
        width: 100%;
    }

    .estudiante-create-grid {
        grid-template-columns: 1fr;
    }

    .estudiante-create-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .estudiante-create-btn {
        width: 100%;
    }

}

</style>

@endsection