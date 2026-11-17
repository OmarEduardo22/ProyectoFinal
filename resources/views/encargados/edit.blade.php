@extends('layouts.app')

@section('title', 'Editar encargado')

@section('header', 'Editar encargado')

@section('content')

<div class="encargado-edit-header">

    <div>

        <h1>Editar encargado</h1>

        <p>
            Actualiza la información del encargado registrado.
        </p>

    </div>

    <a
        href="{{ route('encargados.show', $encargado) }}"
        class="encargado-edit-back"
    >
        ← Volver
    </a>

</div>


<div class="card encargado-edit-card">

    <div class="encargado-edit-card-header">

        <div>

            <h2>Información del encargado</h2>

            <p>
                Modifica los datos personales y de contacto.
            </p>

        </div>

    </div>


    <div class="encargado-edit-body">


        @if($errors->any())

            <div class="encargado-edit-alert">

                <strong>
                    No se pudo completar la actualización.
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
            action="{{ route('encargados.update', $encargado) }}"
            method="POST"
            class="encargado-edit-form"
        >

            @csrf

            @method('PUT')


            {{-- DATOS PERSONALES --}}

            <div class="encargado-edit-section">

                <div class="encargado-edit-section-title">

                    <h3>Datos personales</h3>

                    <p>
                        Información básica del encargado.
                    </p>

                </div>


                <div class="encargado-edit-grid">


                    <div class="encargado-edit-group">

                        <label for="nombre">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre', $encargado->nombre) }}"
                            required
                        >

                        @error('nombre')

                            <span class="encargado-edit-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <div class="encargado-edit-group">

                        <label for="apellido">
                            Apellido
                        </label>

                        <input
                            type="text"
                            id="apellido"
                            name="apellido"
                            value="{{ old('apellido', $encargado->apellido) }}"
                            required
                        >

                        @error('apellido')

                            <span class="encargado-edit-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>


            {{-- INFORMACIÓN DE CONTACTO --}}

            <div class="encargado-edit-section">

                <div class="encargado-edit-section-title">

                    <h3>Información de contacto</h3>

                    <p>
                        Datos utilizados para comunicarse con el encargado.
                    </p>

                </div>


                <div class="encargado-edit-grid">


                    <div class="encargado-edit-group">

                        <label for="telefono">
                            Teléfono
                        </label>

                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            value="{{ old('telefono', $encargado->telefono) }}"
                            required
                        >

                        @error('telefono')

                            <span class="encargado-edit-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>


                    <div class="encargado-edit-group">

                        <label for="email">
                            Correo electrónico
                            <span>(opcional)</span>
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $encargado->email) }}"
                        >

                        @error('email')

                            <span class="encargado-edit-error">
                                {{ $message }}
                            </span>

                        @enderror

                    </div>

                </div>

            </div>


            {{-- ESTADO --}}

            <div class="encargado-edit-section">

                <div class="encargado-edit-section-title">

                    <h3>Estado</h3>

                    <p>
                        Define si el encargado estará disponible en el sistema.
                    </p>

                </div>


                <div class="encargado-edit-group encargado-edit-status">

                    <label for="activo">
                        Estado del encargado
                    </label>

                    <select
                        id="activo"
                        name="activo"
                    >

                        <option
                            value="1"
                            {{ old('activo', $encargado->activo ? '1' : '0') == '1' ? 'selected' : '' }}
                        >
                            Activo
                        </option>

                        <option
                            value="0"
                            {{ old('activo', $encargado->activo ? '1' : '0') == '0' ? 'selected' : '' }}
                        >
                            Inactivo
                        </option>

                    </select>

                </div>

            </div>


            {{-- ACCIONES --}}

            <div class="encargado-edit-actions">

                <a
                    href="{{ route('encargados.show', $encargado) }}"
                    class="encargado-edit-btn encargado-edit-btn-secondary"
                >
                    Cancelar
                </a>


                <button
                    type="submit"
                    class="encargado-edit-btn encargado-edit-btn-primary"
                >
                    Guardar cambios
                </button>

            </div>


        </form>

    </div>

</div>


<style>

/* =========================================================
   ENCABEZADO
   ========================================================= */

.encargado-edit-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.encargado-edit-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.encargado-edit-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


.encargado-edit-back {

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


.encargado-edit-back:hover {

    background: #f9fafb;

}


/* =========================================================
   CARD
   ========================================================= */

.encargado-edit-card {

    overflow: hidden;

}


.encargado-edit-card-header {

    padding: 19px 22px;

    border-bottom: 1px solid #e5e7eb;

}


.encargado-edit-card-header h2 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 16px;

}


.encargado-edit-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


/* =========================================================
   CONTENIDO
   ========================================================= */

.encargado-edit-body {

    padding: 24px;

}


/* =========================================================
   ALERTA
   ========================================================= */

.encargado-edit-alert {

    margin-bottom: 24px;

    padding: 13px 15px;

    border: 1px solid #fecaca;

    border-radius: 8px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 12px;

}


.encargado-edit-alert strong {

    display: block;

    margin-bottom: 7px;

}


.encargado-edit-alert ul {

    margin: 0;

    padding-left: 18px;

}


.encargado-edit-alert li {

    margin-bottom: 3px;

}


/* =========================================================
   SECCIONES
   ========================================================= */

.encargado-edit-section {

    padding-bottom: 24px;

    margin-bottom: 24px;

    border-bottom: 1px solid #e5e7eb;

}


.encargado-edit-section:last-of-type {

    margin-bottom: 0;

}


.encargado-edit-section-title {

    margin-bottom: 17px;

}


.encargado-edit-section-title h3 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 14px;

}


.encargado-edit-section-title p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


/* =========================================================
   GRID
   ========================================================= */

.encargado-edit-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

}


/* =========================================================
   FORMULARIOS
   ========================================================= */

.encargado-edit-group {

    min-width: 0;

}


.encargado-edit-group label {

    display: block;

    margin-bottom: 6px;

    color: #374151;

    font-size: 12px;

    font-weight: 700;

}


.encargado-edit-group label span {

    color: #9ca3af;

    font-weight: 400;

}


.encargado-edit-group input,
.encargado-edit-group select {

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


.encargado-edit-group input:focus,
.encargado-edit-group select:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


.encargado-edit-group input::placeholder {

    color: #9ca3af;

}


/* =========================================================
   ESTADO
   ========================================================= */

.encargado-edit-status {

    max-width: 50%;

}


/* =========================================================
   ERRORES
   ========================================================= */

.encargado-edit-error {

    display: block;

    margin-top: 5px;

    color: #dc2626;

    font-size: 10px;

}


/* =========================================================
   ACCIONES
   ========================================================= */

.encargado-edit-actions {

    display: flex;

    align-items: center;

    justify-content: flex-end;

    gap: 9px;

    padding-top: 4px;

}


.encargado-edit-btn {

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


.encargado-edit-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.encargado-edit-btn-primary:hover {

    background: #1d4ed8;

}


.encargado-edit-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.encargado-edit-btn-secondary:hover {

    background: #f9fafb;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .encargado-edit-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .encargado-edit-back {

        width: 100%;

    }


    .encargado-edit-grid {

        grid-template-columns: 1fr;

    }


    .encargado-edit-status {

        max-width: 100%;

    }


    .encargado-edit-actions {

        flex-direction: column-reverse;

        align-items: stretch;

    }


    .encargado-edit-btn {

        width: 100%;

    }

}

</style>

@endsection