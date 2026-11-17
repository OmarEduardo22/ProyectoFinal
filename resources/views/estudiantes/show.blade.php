@extends('layouts.app')

@section('title', 'Estudiante')

@section('header', 'Información del estudiante')

@section('content')

<div class="estudiante-show-header">

    <div>

        <h1>Información del estudiante</h1>

        <p>
            Consulta los datos del estudiante y su carnet QR.
        </p>

    </div>

    <div class="estudiante-show-header-actions">

        <a
            href="{{ route('estudiantes.edit', $estudiante) }}"
            class="estudiante-show-btn estudiante-show-btn-secondary"
        >
            Editar
        </a>

        <a
            href="{{ route('estudiantes.index') }}"
            class="estudiante-show-btn estudiante-show-btn-primary"
        >
            ← Volver
        </a>

    </div>

</div>


{{-- INFORMACIÓN DEL ESTUDIANTE --}}

<div class="card estudiante-show-card">

    <div class="estudiante-show-card-body">

        <div class="estudiante-show-profile">

            <div class="estudiante-show-avatar">

                {{ strtoupper(substr($estudiante->nombre, 0, 1)) }}

            </div>

            <div>

                <div class="estudiante-show-name">

                    {{ $estudiante->nombre }}
                    {{ $estudiante->apellido }}

                </div>

                <div class="estudiante-show-code">

                    {{ $estudiante->codigo }}

                </div>

            </div>

        </div>


        <div class="estudiante-show-info-grid">


            <div class="estudiante-show-info-item">

                <div class="estudiante-show-info-label">
                    Código
                </div>

                <div class="estudiante-show-info-value">

                    {{ $estudiante->codigo }}

                </div>

            </div>


            <div class="estudiante-show-info-item">

                <div class="estudiante-show-info-label">
                    Nombre completo
                </div>

                <div class="estudiante-show-info-value">

                    {{ $estudiante->nombre }}
                    {{ $estudiante->apellido }}

                </div>

            </div>


            <div class="estudiante-show-info-item">

                <div class="estudiante-show-info-label">
                    Grado
                </div>

                <div class="estudiante-show-info-value">

                    {{ $estudiante->grado }}

                </div>

            </div>


            <div class="estudiante-show-info-item">

                <div class="estudiante-show-info-label">
                    Sección
                </div>

                <div class="estudiante-show-info-value">

                    {{ $estudiante->seccion }}

                </div>

            </div>


            <div class="estudiante-show-info-item">

                <div class="estudiante-show-info-label">
                    Estado
                </div>

                <div class="estudiante-show-info-value">

                    @if($estudiante->activo)

                        <span class="badge badge-success">
                            Activo
                        </span>

                    @else

                        <span class="badge badge-danger">
                            Inactivo
                        </span>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>


{{-- CARNET QR --}}

<div class="card estudiante-show-card">

    <div class="estudiante-show-card-header">

        <div>

            <h2>Carnet QR</h2>

            <p>
                Código de identificación utilizado para registrar la asistencia.
            </p>

        </div>

    </div>


    <div class="estudiante-show-qr-body">

        <div class="estudiante-show-qr-card">


            <div class="estudiante-show-qr-title">

                {{ $estudiante->nombre }}
                {{ $estudiante->apellido }}

            </div>


            <div class="estudiante-show-qr-school">
                CARNET DE ESTUDIANTE
            </div>


            <div class="estudiante-show-qr">

                {!! QrCode::size(250)->margin(1)->generate($estudiante->codigo) !!}

            </div>


            <div class="estudiante-show-qr-code">

                {{ $estudiante->codigo }}

            </div>


            <div class="estudiante-show-qr-grade">

                {{ $estudiante->grado }}
                {{ $estudiante->seccion }}

            </div>


            <div class="estudiante-show-qr-note">

                Este código QR contiene únicamente el código
                del estudiante.

            </div>

        </div>


        <div class="estudiante-show-qr-info">

            <div class="estudiante-show-qr-info-icon">
                QR
            </div>

            <div>

                <strong>
                    Identificación mediante QR
                </strong>

                <p>
                    El lector de asistencia utiliza este código para
                    identificar al estudiante y registrar automáticamente
                    su entrada o salida.
                </p>

            </div>

        </div>


        <div class="estudiante-show-print">

            <button
                type="button"
                onclick="window.open('{{ route('estudiantes.show', $estudiante) }}?print=1', '_blank')"
                class="estudiante-show-btn estudiante-show-btn-primary"
            >
                Imprimir carnet
            </button>

        </div>

    </div>

</div>


<style>

/* =========================================================
   HEADER
   ========================================================= */

.estudiante-show-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.estudiante-show-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.estudiante-show-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


.estudiante-show-header-actions {

    display: flex;

    align-items: center;

    gap: 8px;

}


/* =========================================================
   BOTONES
   ========================================================= */

.estudiante-show-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 38px;

    padding: 0 15px;

    border-radius: 7px;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;

    font-weight: 600;

    text-decoration: none;

    cursor: pointer;

    box-sizing: border-box;

    transition: .2s;

}


.estudiante-show-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.estudiante-show-btn-primary:hover {

    background: #1d4ed8;

}


.estudiante-show-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.estudiante-show-btn-secondary:hover {

    background: #f9fafb;

}


/* =========================================================
   CARD
   ========================================================= */

.estudiante-show-card {

    overflow: hidden;

    margin-bottom: 20px;

}


.estudiante-show-card-header {

    padding: 19px 22px;

    border-bottom: 1px solid #e5e7eb;

}


.estudiante-show-card-header h2 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 16px;

}


.estudiante-show-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


.estudiante-show-card-body {

    padding: 22px;

}


/* =========================================================
   PERFIL
   ========================================================= */

.estudiante-show-profile {

    display: flex;

    align-items: center;

    gap: 15px;

    padding-bottom: 22px;

    margin-bottom: 22px;

    border-bottom: 1px solid #e5e7eb;

}


.estudiante-show-avatar {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 58px;

    height: 58px;

    flex-shrink: 0;

    border-radius: 50%;

    background: #eff6ff;

    color: #2563eb;

    font-size: 22px;

    font-weight: 700;

}


.estudiante-show-name {

    color: #111827;

    font-size: 18px;

    font-weight: 700;

}


.estudiante-show-code {

    margin-top: 4px;

    color: #6b7280;

    font-size: 12px;

}


/* =========================================================
   INFORMACIÓN
   ========================================================= */

.estudiante-show-info-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

}


.estudiante-show-info-item {

    padding: 15px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #f9fafb;

}


.estudiante-show-info-label {

    margin-bottom: 6px;

    color: #6b7280;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .04em;

}


.estudiante-show-info-value {

    color: #111827;

    font-size: 13px;

    font-weight: 600;

    word-break: break-word;

}


/* =========================================================
   QR
   ========================================================= */

.estudiante-show-qr-body {

    display: flex;

    align-items: center;

    flex-direction: column;

    padding: 28px 22px;

}


.estudiante-show-qr-card {

    width: 340px;

    max-width: 100%;

    padding: 25px 20px;

    border: 1px solid #d1d5db;

    border-radius: 12px;

    background: #ffffff;

    box-shadow: 0 5px 18px rgba(0, 0, 0, .06);

    text-align: center;

}


.estudiante-show-qr-title {

    color: #111827;

    font-size: 17px;

    font-weight: 700;

}


.estudiante-show-qr-school {

    margin-top: 5px;

    color: #6b7280;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: .08em;

}


.estudiante-show-qr {

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 20px auto;

    padding: 10px;

    width: fit-content;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #ffffff;

}


.estudiante-show-qr svg {

    display: block;

}


.estudiante-show-qr-code {

    color: #111827;

    font-size: 18px;

    font-weight: 700;

    letter-spacing: .04em;

}


.estudiante-show-qr-grade {

    margin-top: 5px;

    color: #6b7280;

    font-size: 11px;

}


.estudiante-show-qr-note {

    padding-top: 15px;

    margin-top: 18px;

    border-top: 1px solid #e5e7eb;

    color: #6b7280;

    font-size: 9px;

    line-height: 1.5;

}


/* =========================================================
   INFORMACIÓN DEL QR
   ========================================================= */

.estudiante-show-qr-info {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    width: 100%;

    max-width: 600px;

    margin-top: 22px;

    padding: 14px 16px;

    border: 1px solid #dbeafe;

    border-radius: 8px;

    background: #eff6ff;

    box-sizing: border-box;

}


.estudiante-show-qr-info-icon {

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


.estudiante-show-qr-info strong {

    display: block;

    margin-bottom: 4px;

    color: #1e3a8a;

    font-size: 12px;

}


.estudiante-show-qr-info p {

    margin: 0;

    color: #1e40af;

    font-size: 10px;

    line-height: 1.5;

}


/* =========================================================
   IMPRIMIR
   ========================================================= */

.estudiante-show-print {

    display: flex;

    justify-content: center;

    margin-top: 20px;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .estudiante-show-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .estudiante-show-header-actions {

        width: 100%;

    }


    .estudiante-show-header-actions .estudiante-show-btn {

        flex: 1;

    }


    .estudiante-show-info-grid {

        grid-template-columns: 1fr;

    }


    .estudiante-show-card-body {

        padding: 17px;

    }


    .estudiante-show-qr-body {

        padding: 20px 15px;

    }

}

</style>

@endsection