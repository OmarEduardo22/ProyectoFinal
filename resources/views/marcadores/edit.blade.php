@extends('layouts.app')

@section('title', 'Editar marcador')

@section('header', 'Editar marcador')

@section('content')

<div class="marcador-edit-header">

    <div>

        <h1>Editar marcador</h1>

        <p>
            Actualiza la información del punto de control.
        </p>

    </div>

    <a
        href="{{ route('marcadores.show', $marcador) }}"
        class="marcador-edit-btn marcador-edit-btn-secondary"
    >
        ← Volver
    </a>

</div>


<div class="card marcador-edit-card">

    <div class="marcador-edit-card-header">

        <div>

            <h2>Información del marcador</h2>

            <p>
                Modifica los datos del punto de control seleccionado.
            </p>

        </div>

        <div class="marcador-edit-code">

            {{ $marcador->codigo }}

        </div>

    </div>


    <div class="marcador-edit-card-body">

        @if($errors->any())

            <div class="marcador-edit-alert">

                <strong>
                    No se pudo actualizar el marcador.
                </strong>

                <ul>

                    @foreach($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif


        <form
            action="{{ route('marcadores.update', $marcador) }}"
            method="POST"
            class="marcador-edit-form"
        >

            @csrf

            @method('PUT')


            {{-- INFORMACIÓN GENERAL --}}

            <div class="marcador-edit-section">

                <div class="marcador-edit-section-title">

                    Información general

                </div>


                <div class="marcador-edit-grid">


                    <div class="marcador-edit-group">

                        <label for="nombre">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $marcador->nombre) }}"
                            placeholder="Entrada principal"
                            maxlength="255"
                            required
                        >

                        @error('nombre')

                            <div class="marcador-edit-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="marcador-edit-group">

                        <label for="codigo">
                            Código del marcador
                        </label>

                        <input
                            type="text"
                            id="codigo"
                            name="codigo"
                            value="{{ old('codigo', $marcador->codigo) }}"
                            placeholder="MAR-001"
                            maxlength="50"
                            required
                        >

                        <span class="marcador-edit-help">
                            El código debe ser único dentro del sistema.
                        </span>

                        @error('codigo')

                            <div class="marcador-edit-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                <div class="marcador-edit-group">

                    <label for="ubicacion">
                        Ubicación
                    </label>

                    <input
                        type="text"
                        id="ubicacion"
                        name="ubicacion"
                        value="{{ old('ubicacion', $marcador->ubicacion) }}"
                        placeholder="Entrada principal del centro educativo"
                        maxlength="255"
                    >

                    <span class="marcador-edit-help">
                        Indica dónde se encuentra físicamente el punto de control.
                    </span>

                    @error('ubicacion')

                        <div class="marcador-edit-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

            </div>


            {{-- ESTADO --}}

            <div class="marcador-edit-section">

                <div class="marcador-edit-section-title">

                    Estado del marcador

                </div>


                <div class="marcador-edit-status">

                    <div>

                        <label for="activo">
                            Estado
                        </label>

                        <p>
                            Los marcadores activos pueden utilizarse para
                            registrar entradas y salidas.
                        </p>

                    </div>


                    <select
                        id="activo"
                        name="activo"
                    >

                        <option
                            value="1"
                            {{ old('activo', $marcador->activo ? '1' : '0') == '1' ? 'selected' : '' }}
                        >
                            Activo
                        </option>

                        <option
                            value="0"
                            {{ old('activo', $marcador->activo ? '1' : '0') == '0' ? 'selected' : '' }}
                        >
                            Inactivo
                        </option>

                    </select>

                </div>


                @error('activo')

                    <div class="marcador-edit-error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- INFORMACIÓN --}}

            <div class="marcador-edit-notice">

                <div class="marcador-edit-notice-icon">
                    i
                </div>

                <div>

                    <strong>
                        Importante
                    </strong>

                    <p>
                        Si cambias el código del marcador, cualquier dispositivo
                        que utilice el código anterior deberá actualizarse para
                        continuar registrando asistencia correctamente.
                    </p>

                </div>

            </div>


            {{-- ACCIONES --}}

            <div class="marcador-edit-actions">

                <a
                    href="{{ route('marcadores.show', $marcador) }}"
                    class="marcador-edit-btn marcador-edit-btn-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="marcador-edit-btn marcador-edit-btn-primary"
                >
                    Guardar cambios
                </button>

            </div>


        </form>

    </div>

</div>


<style>

/* =========================================================
   HEADER
   ========================================================= */

.marcador-edit-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.marcador-edit-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.marcador-edit-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


/* =========================================================
   CARD
   ========================================================= */

.marcador-edit-card {

    overflow: hidden;

}


.marcador-edit-card-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 20px 22px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-edit-card-header h2 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 16px;

}


.marcador-edit-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


.marcador-edit-code {

    padding: 7px 11px;

    border: 1px solid #dbeafe;

    border-radius: 6px;

    background: #eff6ff;

    color: #1d4ed8;

    font-size: 11px;

    font-weight: 700;

}


.marcador-edit-card-body {

    padding: 22px;

}


/* =========================================================
   ALERTA
   ========================================================= */

.marcador-edit-alert {

    margin-bottom: 22px;

    padding: 13px 15px;

    border: 1px solid #fecaca;

    border-radius: 8px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 12px;

}


.marcador-edit-alert strong {

    display: block;

    margin-bottom: 5px;

}


.marcador-edit-alert ul {

    margin: 5px 0 0 18px;

    padding: 0;

}


/* =========================================================
   SECCIONES
   ========================================================= */

.marcador-edit-section {

    padding-bottom: 24px;

    margin-bottom: 24px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-edit-section-title {

    margin-bottom: 18px;

    color: #111827;

    font-size: 13px;

    font-weight: 700;

}


.marcador-edit-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

    margin-bottom: 18px;

}


/* =========================================================
   FORMULARIO
   ========================================================= */

.marcador-edit-group {

    display: flex;

    flex-direction: column;

    margin-bottom: 18px;

}


.marcador-edit-grid .marcador-edit-group {

    margin-bottom: 0;

}


.marcador-edit-group label,
.marcador-edit-status label {

    margin-bottom: 7px;

    color: #374151;

    font-size: 11px;

    font-weight: 700;

}


.marcador-edit-group input,
.marcador-edit-status select {

    width: 100%;

    min-height: 40px;

    padding: 0 12px;

    border: 1px solid #d1d5db;

    border-radius: 7px;

    outline: none;

    background: #ffffff;

    color: #111827;

    font-family: inherit;

    font-size: 12px;

    box-sizing: border-box;

    transition: border-color .2s, box-shadow .2s;

}


.marcador-edit-group input:focus,
.marcador-edit-status select:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


.marcador-edit-group input::placeholder {

    color: #9ca3af;

}


.marcador-edit-help {

    margin-top: 6px;

    color: #6b7280;

    font-size: 10px;

    line-height: 1.4;

}


.marcador-edit-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 10px;

}


/* =========================================================
   ESTADO
   ========================================================= */

.marcador-edit-status {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 15px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #f9fafb;

}


.marcador-edit-status label {

    display: block;

    margin-bottom: 4px;

}


.marcador-edit-status p {

    margin: 0;

    color: #6b7280;

    font-size: 10px;

}


.marcador-edit-status select {

    width: 150px;

    flex-shrink: 0;

}


/* =========================================================
   AVISO
   ========================================================= */

.marcador-edit-notice {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    margin-bottom: 24px;

    padding: 14px 16px;

    border: 1px solid #dbeafe;

    border-radius: 8px;

    background: #eff6ff;

}


.marcador-edit-notice-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 30px;

    height: 30px;

    flex-shrink: 0;

    border-radius: 50%;

    background: #2563eb;

    color: #ffffff;

    font-size: 12px;

    font-weight: 700;

}


.marcador-edit-notice strong {

    display: block;

    margin-bottom: 4px;

    color: #1e3a8a;

    font-size: 11px;

}


.marcador-edit-notice p {

    margin: 0;

    color: #1e40af;

    font-size: 10px;

    line-height: 1.5;

}


/* =========================================================
   BOTONES
   ========================================================= */

.marcador-edit-actions {

    display: flex;

    justify-content: flex-end;

    align-items: center;

    gap: 9px;

}


.marcador-edit-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 39px;

    padding: 0 16px;

    border-radius: 7px;

    font-family: inherit;

    font-size: 11px;

    font-weight: 600;

    text-decoration: none;

    cursor: pointer;

    box-sizing: border-box;

    transition: .2s;

}


.marcador-edit-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.marcador-edit-btn-primary:hover {

    border-color: #1d4ed8;

    background: #1d4ed8;

}


.marcador-edit-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.marcador-edit-btn-secondary:hover {

    background: #f9fafb;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .marcador-edit-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-edit-card-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-edit-grid {

        grid-template-columns: 1fr;

    }


    .marcador-edit-status {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-edit-status select {

        width: 100%;

    }


    .marcador-edit-actions {

        flex-direction: column-reverse;

        width: 100%;

    }


    .marcador-edit-actions .marcador-edit-btn {

        width: 100%;

    }

}

</style>

@endsection