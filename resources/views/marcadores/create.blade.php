@extends('layouts.app')

@section('title', 'Nuevo marcador')

@section('header', 'Nuevo marcador')

@section('content')

<div class="marcador-create-header">

    <div>

        <h1>Registrar marcador</h1>

        <p>
            Ingresa la información del nuevo punto de control.
        </p>

    </div>

    <a
        href="{{ route('marcadores.index') }}"
        class="marcador-create-btn marcador-create-btn-secondary"
    >
        ← Volver
    </a>

</div>


<div class="card marcador-create-card">

    <div class="marcador-create-card-header">

        <div>

            <h2>Información del marcador</h2>

            <p>
                Configura el punto desde donde se registrará la asistencia.
            </p>

        </div>

    </div>


    <div class="marcador-create-card-body">

        @if($errors->any())

            <div class="marcador-create-alert">

                <strong>
                    No se pudo guardar el marcador.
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
            action="{{ route('marcadores.store') }}"
            method="POST"
            class="marcador-create-form"
        >

            @csrf


            {{-- INFORMACIÓN GENERAL --}}

            <div class="marcador-create-section">

                <div class="marcador-create-section-title">

                    Información general

                </div>


                <div class="marcador-create-grid">


                    <div class="marcador-create-group">

                        <label for="nombre">
                            Nombre
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            value="{{ old('nombre') }}"
                            placeholder="Entrada principal"
                            maxlength="255"
                            required
                        >

                        @error('nombre')

                            <div class="marcador-create-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="marcador-create-group">

                        <label for="codigo">
                            Código del marcador
                        </label>

                        <input
                            type="text"
                            id="codigo"
                            name="codigo"
                            value="{{ old('codigo') }}"
                            placeholder="MAR-001"
                            maxlength="50"
                            required
                        >

                        <span class="marcador-create-help">
                            Código único utilizado para identificar este marcador.
                        </span>

                        @error('codigo')

                            <div class="marcador-create-error">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                </div>


                <div class="marcador-create-group">

                    <label for="ubicacion">
                        Ubicación
                    </label>

                    <input
                        type="text"
                        id="ubicacion"
                        name="ubicacion"
                        value="{{ old('ubicacion') }}"
                        placeholder="Entrada principal del centro educativo"
                        maxlength="255"
                    >

                    <span class="marcador-create-help">
                        Indica dónde se encuentra físicamente el punto de control.
                    </span>

                    @error('ubicacion')

                        <div class="marcador-create-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>

            </div>


            {{-- ESTADO --}}

            <div class="marcador-create-section">

                <div class="marcador-create-section-title">

                    Estado del marcador

                </div>


                <div class="marcador-create-status">

                    <div>

                        <label for="activo">
                            Estado
                        </label>

                        <p>
                            Los marcadores activos pueden utilizarse para registrar
                            entradas y salidas.
                        </p>

                    </div>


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
                            {{ old('activo') === '0' ? 'selected' : '' }}
                        >
                            Inactivo
                        </option>

                    </select>

                </div>


                @error('activo')

                    <div class="marcador-create-error">
                        {{ $message }}
                    </div>

                @enderror

            </div>


            {{-- ACCIONES --}}

            <div class="marcador-create-actions">

                <a
                    href="{{ route('marcadores.index') }}"
                    class="marcador-create-btn marcador-create-btn-secondary"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="marcador-create-btn marcador-create-btn-primary"
                >
                    Guardar marcador
                </button>

            </div>


        </form>

    </div>

</div>


<style>


.marcador-create-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.marcador-create-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.marcador-create-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}

.marcador-create-card {

    overflow: hidden;

}


.marcador-create-card-header {

    padding: 20px 22px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-create-card-header h2 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 16px;

}


.marcador-create-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


.marcador-create-card-body {

    padding: 22px;

}

.marcador-create-alert {

    margin-bottom: 22px;

    padding: 13px 15px;

    border: 1px solid #fecaca;

    border-radius: 8px;

    background: #fef2f2;

    color: #991b1b;

    font-size: 12px;

}


.marcador-create-alert strong {

    display: block;

    margin-bottom: 5px;

}


.marcador-create-alert ul {

    margin: 5px 0 0 18px;

    padding: 0;

}


.marcador-create-section {

    padding-bottom: 24px;

    margin-bottom: 24px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-create-section-title {

    margin-bottom: 18px;

    color: #111827;

    font-size: 13px;

    font-weight: 700;

}


.marcador-create-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

    margin-bottom: 18px;

}



.marcador-create-group {

    display: flex;

    flex-direction: column;

    margin-bottom: 18px;

}


.marcador-create-grid .marcador-create-group {

    margin-bottom: 0;

}


.marcador-create-group label,
.marcador-create-status label {

    margin-bottom: 7px;

    color: #374151;

    font-size: 11px;

    font-weight: 700;

}


.marcador-create-group input,
.marcador-create-status select {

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


.marcador-create-group input:focus,
.marcador-create-status select:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


.marcador-create-group input::placeholder {

    color: #9ca3af;

}


.marcador-create-help {

    margin-top: 6px;

    color: #6b7280;

    font-size: 10px;

    line-height: 1.4;

}


.marcador-create-error {

    margin-top: 6px;

    color: #dc2626;

    font-size: 10px;

}


.marcador-create-status {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    padding: 15px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #f9fafb;

}


.marcador-create-status label {

    display: block;

    margin-bottom: 4px;

}


.marcador-create-status p {

    margin: 0;

    color: #6b7280;

    font-size: 10px;

}


.marcador-create-status select {

    width: 150px;

    flex-shrink: 0;

}

.marcador-create-notice {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    margin-bottom: 24px;

    padding: 14px 16px;

    border: 1px solid #dbeafe;

    border-radius: 8px;

    background: #eff6ff;

}


.marcador-create-notice-icon {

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


.marcador-create-notice strong {

    display: block;

    margin-bottom: 4px;

    color: #1e3a8a;

    font-size: 11px;

}


.marcador-create-notice p {

    margin: 0;

    color: #1e40af;

    font-size: 10px;

    line-height: 1.5;

}

.marcador-create-actions {

    display: flex;

    justify-content: flex-end;

    align-items: center;

    gap: 9px;

}


.marcador-create-btn {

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


.marcador-create-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.marcador-create-btn-primary:hover {

    border-color: #1d4ed8;

    background: #1d4ed8;

}


.marcador-create-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.marcador-create-btn-secondary:hover {

    background: #f9fafb;

}


@media (max-width: 700px) {

    .marcador-create-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-create-grid {

        grid-template-columns: 1fr;

    }


    .marcador-create-status {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-create-status select {

        width: 100%;

    }


    .marcador-create-actions {

        flex-direction: column-reverse;

        width: 100%;

    }


    .marcador-create-actions .marcador-create-btn {

        width: 100%;

    }

}

</style>

@endsection