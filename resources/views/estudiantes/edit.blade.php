
@extends('layouts.app')

@section('title', 'Editar estudiante')

@section('header', 'Editar estudiante')

@section('content')

<div class="estudiante-edit-header">

    <div>
        <h1>Editar estudiante</h1>

        <p>
            Actualiza la información del estudiante registrado.
        </p>
    </div>

    <a
        href="{{ route('estudiantes.show', $estudiante) }}"
        class="estudiante-edit-back"
    >
        ← Volver
    </a>

</div>


<div class="card estudiante-edit-card">

    <div class="estudiante-edit-card-header">
        <div>
            <h2>Información del estudiante</h2>

            <p>
                Modifica los datos personales y académicos del estudiante.
            </p>
        </div>
    </div>


    <div class="estudiante-edit-body">

        @if($errors->any())

            <div class="estudiante-edit-alert">

                <strong>
                    No se pudo completar la actualización.
                </strong>

                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif


        <form
            action="{{ route('estudiantes.update', $estudiante) }}"
            method="POST"
            class="estudiante-edit-form"
        >

            @csrf

            @method('PUT')

            {{-- INFORMACIÓN ACADÉMICA --}}

            <div class="estudiante-edit-section">

                <div class="estudiante-edit-section-title">

                    <h3>Información académica</h3>

                    <p>
                        Datos utilizados para identificar y clasificar al estudiante.
                    </p>

                </div>


                <div class="estudiante-edit-grid">

                    {{-- CÓDIGO NO MODIFICABLE --}}

                    <div class="estudiante-edit-group">

                        <label>
                            Código del estudiante
                        </label>

                        <div class="estudiante-edit-code">

                            <span class="estudiante-edit-code-icon">
                                QR
                            </span>

                            <div>
                                <strong>{{ $estudiante->codigo }}</strong>
                                <small>Código permanente del estudiante</small>
                            </div>

                        </div>

                    </div>


                    {{-- NOMBRE --}}

                    <div class="estudiante-edit-group">

                        <label for="nombre">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $estudiante->nombre) }}"
                            required
                        >

                        @error('nombre')
                            <span class="estudiante-edit-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- APELLIDO --}}

                    <div class="estudiante-edit-group">

                        <label for="apellido">
                            Apellido
                        </label>

                        <input
                            type="text"
                            id="apellido"
                            name="apellido"
                            value="{{ old('apellido', $estudiante->apellido) }}"
                            required
                        >

                        @error('apellido')
                            <span class="estudiante-edit-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- GRADO --}}

                    <div class="estudiante-edit-group">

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
                                    {{ old('grado', $estudiante->grado) === $g ? 'selected' : '' }}
                                >
                                    {{ $g }}
                                </option>
                            @endforeach
                        </select>

                        @error('grado')
                            <span class="estudiante-edit-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- SECCIÓN --}}

                    <div class="estudiante-edit-group">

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
                                    {{ old('seccion', $estudiante->seccion) === $s ? 'selected' : '' }}
                                >
                                    {{ $s }}
                                </option>
                            @endforeach
                        </select>

                        @error('seccion')
                            <span class="estudiante-edit-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>


                    {{-- ESTADO --}}

                    <div class="estudiante-edit-group">

                        <label for="activo">
                            Estado
                        </label>

                        <select
                            id="activo"
                            name="activo"
                        >

                            <option
                                value="1"
                                {{ old('activo', $estudiante->activo ? '1' : '0') == '1' ? 'selected' : '' }}
                            >
                                Activo
                            </option>

                            <option
                                value="0"
                                {{ old('activo', $estudiante->activo ? '1' : '0') == '0' ? 'selected' : '' }}
                            >
                                Inactivo
                            </option>

                        </select>

                        @error('activo')
                            <span class="estudiante-edit-error">
                                {{ $message }}
                            </span>
                        @enderror

                    </div>

                </div>

            </div>


            {{-- INFORMACIÓN DEL CÓDIGO QR --}}

            <div class="estudiante-edit-notice">

                <div class="estudiante-edit-notice-icon">
                    QR
                </div>

                <div>

                    <strong>
                        Código utilizado para el QR
                    </strong>

                    <p>
                        El código del estudiante es permanente y no puede
                        modificarse desde este formulario. Se utiliza para
                        generar su código QR y registrar la asistencia
                        mediante el lector.
                    </p>

                </div>

            </div>


            {{-- ACCIONES --}}

            <div class="estudiante-edit-actions">

                <a
                    href="{{ route('estudiantes.show', $estudiante) }}"
                    class="estudiante-edit-btn estudiante-edit-btn-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="estudiante-edit-btn estudiante-edit-btn-primary"
                >
                    Guardar cambios
                </button>

            </div>

        </form>

    </div>

</div>


<style>

/* HEADER */

.estudiante-edit-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.estudiante-edit-header h1 {
    margin: 0 0 5px;
    color: #111827;
    font-size: 25px;
}

.estudiante-edit-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.estudiante-edit-back {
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

.estudiante-edit-back:hover {
    background: #f9fafb;
}

/* CARD */

.estudiante-edit-card {
    overflow: hidden;
}

.estudiante-edit-card-header {
    padding: 19px 22px;
    border-bottom: 1px solid #e5e7eb;
}

.estudiante-edit-card-header h2 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 16px;
}

.estudiante-edit-card-header p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.estudiante-edit-body {
    padding: 24px;
}

/* ALERTA */

.estudiante-edit-alert {
    margin-bottom: 24px;
    padding: 13px 15px;
    border: 1px solid #fecaca;
    border-radius: 8px;
    background: #fef2f2;
    color: #991b1b;
    font-size: 12px;
}

.estudiante-edit-alert strong {
    display: block;
    margin-bottom: 7px;
}

.estudiante-edit-alert ul {
    margin: 0;
    padding-left: 18px;
}

.estudiante-edit-alert li {
    margin-bottom: 3px;
}

/* SECCIÓN */

.estudiante-edit-section {
    padding-bottom: 24px;
    margin-bottom: 24px;
    border-bottom: 1px solid #e5e7eb;
}

.estudiante-edit-section-title {
    margin-bottom: 17px;
}

.estudiante-edit-section-title h3 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 14px;
}

.estudiante-edit-section-title p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

/* GRID */

.estudiante-edit-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

/* FORMULARIOS */

.estudiante-edit-group {
    min-width: 0;
}

.estudiante-edit-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.estudiante-edit-group input,
.estudiante-edit-group select {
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

.estudiante-edit-group input:focus,
.estudiante-edit-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.estudiante-edit-group input::placeholder {
    color: #9ca3af;
}

/* CÓDIGO PERMANENTE */

.estudiante-edit-code {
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

.estudiante-edit-code-icon {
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

.estudiante-edit-code strong {
    display: block;
    color: #1e40af;
    font-size: 11px;
}

.estudiante-edit-code small {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 9px;
}

/* ERRORES */

.estudiante-edit-error {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 10px;
}

/* AVISO QR */

.estudiante-edit-notice {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 24px;
    border: 1px solid #dbeafe;
    border-radius: 8px;
    background: #eff6ff;
}

.estudiante-edit-notice-icon {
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

.estudiante-edit-notice strong {
    display: block;
    margin-bottom: 4px;
    color: #1e3a8a;
    font-size: 12px;
}

.estudiante-edit-notice p {
    margin: 0;
    color: #1e40af;
    font-size: 10px;
    line-height: 1.5;
}

/* ACCIONES */

.estudiante-edit-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 9px;
    padding-top: 4px;
}

.estudiante-edit-btn {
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

.estudiante-edit-btn-primary {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff;
}

.estudiante-edit-btn-primary:hover {
    background: #1d4ed8;
}

.estudiante-edit-btn-secondary {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.estudiante-edit-btn-secondary:hover {
    background: #f9fafb;
}

/* RESPONSIVE */

@media (max-width: 700px) {

    .estudiante-edit-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .estudiante-edit-back {
        width: 100%;
    }

    .estudiante-edit-grid {
        grid-template-columns: 1fr;
    }

    .estudiante-edit-actions {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .estudiante-edit-btn {
        width: 100%;
    }

}

</style>

@endsection