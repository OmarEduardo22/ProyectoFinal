@extends('layouts.app')

@section('title', 'Editar asistencia')

@section('header', 'Editar asistencia')

@section('content')

<div class="page-header asistencia-edit-header">

    <div>

        <h1>Editar asistencia</h1>

        <p>
            Modifica la información del registro de asistencia.
        </p>

    </div>


    <a
        href="{{ route('asistencias.show', $asistencia) }}"
        class="asistencia-edit-back"
    >
        ← Volver
    </a>

</div>


<div class="card asistencia-edit-card">


    {{-- ENCABEZADO DEL ESTUDIANTE --}}

    <div class="asistencia-student-header">

        <div class="asistencia-student-icon">

            {{ strtoupper(
                substr($asistencia->estudiante->nombre, 0, 1) .
                substr($asistencia->estudiante->apellido, 0, 1)
            ) }}

        </div>


        <div>

            <h2>

                {{ $asistencia->estudiante->nombre }}
                {{ $asistencia->estudiante->apellido }}

            </h2>

            <p>
                Código:
                <strong>
                    {{ $asistencia->estudiante->codigo }}
                </strong>
            </p>

        </div>

    </div>



    {{-- FORMULARIO --}}

    <form
        action="{{ route('asistencias.update', $asistencia) }}"
        method="POST"
        class="asistencia-edit-form"
    >

        @csrf

        @method('PUT')


        <div class="asistencia-form-grid">


            {{-- FECHA --}}

            <div class="asistencia-form-group">

                <label for="fecha">
                    Fecha
                </label>

                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    value="{{ old('fecha', $asistencia->fecha) }}"
                    required
                >

                @error('fecha')

                    <span class="asistencia-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>



            {{-- HORA ENTRADA --}}

            <div class="asistencia-form-group">

                <label for="hora_entrada">
                    Hora de entrada
                </label>

                <input
                    type="time"
                    id="hora_entrada"
                    name="hora_entrada"
                    value="{{ old('hora_entrada', $asistencia->hora_entrada ? substr($asistencia->hora_entrada, 0, 5) : '') }}"
                >

                @error('hora_entrada')

                    <span class="asistencia-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>



            {{-- HORA SALIDA --}}

            <div class="asistencia-form-group">

                <label for="hora_salida">
                    Hora de salida
                </label>

                <input
                    type="time"
                    id="hora_salida"
                    name="hora_salida"
                    value="{{ old('hora_salida', $asistencia->hora_salida ? substr($asistencia->hora_salida, 0, 5) : '') }}"
                >

                @error('hora_salida')

                    <span class="asistencia-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>



            {{-- ESTADO --}}

            <div class="asistencia-form-group">

                <label for="estado">
                    Estado
                </label>

                <select
                    id="estado"
                    name="estado"
                    required
                >

                    <option
                        value="presente"
                        {{ old('estado', $asistencia->estado) === 'presente' ? 'selected' : '' }}
                    >
                        Presente
                    </option>

                    <option
                        value="tarde"
                        {{ old('estado', $asistencia->estado) === 'tarde' ? 'selected' : '' }}
                    >
                        Tarde
                    </option>

                    <option
                        value="ausente"
                        {{ old('estado', $asistencia->estado) === 'ausente' ? 'selected' : '' }}
                    >
                        Ausente
                    </option>

                </select>

                @error('estado')

                    <span class="asistencia-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>

        </div>



        {{-- INFORMACIÓN --}}

        <div class="asistencia-edit-notice">

            <div class="asistencia-notice-icon">
                i
            </div>

            <div>

                <strong>
                    Modificación manual
                </strong>

                <p>
                    Los cambios realizados aquí quedarán registrados en el sistema
                    y reemplazarán la información actual de esta asistencia.
                </p>

            </div>

        </div>



        {{-- ACCIONES --}}

        <div class="asistencia-form-actions">

            <a
                href="{{ route('asistencias.show', $asistencia) }}"
                class="asistencia-btn asistencia-btn-secondary"
            >
                Cancelar
            </a>


            <button
                type="submit"
                class="asistencia-btn asistencia-btn-primary"
            >
                Guardar cambios
            </button>

        </div>


    </form>

</div>



<style>

/* =========================================================
   ENCABEZADO
   ========================================================= */

.asistencia-edit-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.asistencia-edit-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.asistencia-edit-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


/* =========================================================
   BOTÓN VOLVER
   ========================================================= */

.asistencia-edit-back {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    height: 38px;

    padding: 0 14px;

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


.asistencia-edit-back:hover {

    background: #f9fafb;

    border-color: #9ca3af;

}


/* =========================================================
   TARJETA
   ========================================================= */

.asistencia-edit-card {

    overflow: hidden;

}


/* =========================================================
   INFORMACIÓN DEL ESTUDIANTE
   ========================================================= */

.asistencia-student-header {

    display: flex;

    align-items: center;

    gap: 14px;

    padding: 20px 24px;

    border-bottom: 1px solid #e5e7eb;

    background: #ffffff;

}


.asistencia-student-icon {

    width: 48px;

    height: 48px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    color: #2563eb;

    font-size: 14px;

    font-weight: 800;

}


.asistencia-student-header h2 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 17px;

}


.asistencia-student-header p {

    margin: 0;

    color: #6b7280;

    font-size: 12px;

}


.asistencia-student-header strong {

    color: #374151;

}


/* =========================================================
   FORMULARIO
   ========================================================= */

.asistencia-edit-form {

    padding: 25px;

}


.asistencia-form-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 20px;

}


.asistencia-form-group {

    min-width: 0;

}


.asistencia-form-group label {

    display: block;

    margin-bottom: 7px;

    color: #374151;

    font-size: 12px;

    font-weight: 700;

}


.asistencia-form-group input,

.asistencia-form-group select {

    width: 100%;

    height: 42px;

    padding: 0 12px;

    border: 1px solid #d1d5db;

    border-radius: 7px;

    background: #ffffff;

    color: #111827;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 13px;

    outline: none;

    transition: .2s;

}


.asistencia-form-group input:focus,

.asistencia-form-group select:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


/* =========================================================
   ERRORES
   ========================================================= */

.asistencia-error {

    display: block;

    margin-top: 5px;

    color: #dc2626;

    font-size: 11px;

}


/* =========================================================
   AVISO
   ========================================================= */

.asistencia-edit-notice {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    margin-top: 25px;

    padding: 14px;

    border: 1px solid #dbeafe;

    border-radius: 8px;

    background: #eff6ff;

}


.asistencia-notice-icon {

    width: 28px;

    height: 28px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #dbeafe;

    color: #2563eb;

    font-size: 12px;

    font-weight: 800;

}


.asistencia-edit-notice strong {

    display: block;

    margin-bottom: 3px;

    color: #1e40af;

    font-size: 12px;

}


.asistencia-edit-notice p {

    margin: 0;

    color: #4b5563;

    font-size: 11px;

    line-height: 1.5;

}


/* =========================================================
   ACCIONES
   ========================================================= */

.asistencia-form-actions {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 10px;

    margin-top: 25px;

    padding-top: 20px;

    border-top: 1px solid #e5e7eb;

}


.asistencia-btn {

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

    transition: .2s;

}


.asistencia-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.asistencia-btn-secondary:hover {

    background: #f9fafb;

}


.asistencia-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.asistencia-btn-primary:hover {

    background: #1d4ed8;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .asistencia-edit-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .asistencia-edit-back {

        width: 100%;

    }


    .asistencia-form-grid {

        grid-template-columns: 1fr;

    }


    .asistencia-form-actions {

        flex-direction: column-reverse;

        align-items: stretch;

    }


    .asistencia-btn {

        width: 100%;

    }

}

</style>

@endsection