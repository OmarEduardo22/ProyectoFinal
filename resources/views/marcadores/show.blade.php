@extends('layouts.app')

@section('title', 'Marcador')

@section('header', 'Información del marcador')

@section('content')

<div class="marcador-show-header">

    <div>

        <h1>Información del marcador</h1>

        <p>
            Consulta los datos y la actividad del punto de control.
        </p>

    </div>

    <div class="marcador-show-header-actions">

        <a
            href="{{ route('marcadores.edit', ['marcador' => $marcador->id]) }}"
            class="marcador-show-btn marcador-show-btn-secondary"
        >
            Editar
        </a>

        <a
            href="{{ route('marcadores.index') }}"
            class="marcador-show-btn marcador-show-btn-primary"
        >
            ← Volver
        </a>

    </div>

</div>


{{-- INFORMACIÓN DEL MARCADOR --}}

<div class="card marcador-show-card">

    <div class="marcador-show-card-body">

        <div class="marcador-show-profile">

            <div class="marcador-show-avatar">

                {{ strtoupper(substr($marcador->nombre, 0, 1)) }}

            </div>

            <div>

                <div class="marcador-show-name">

                    {{ $marcador->nombre }}

                </div>

                <div class="marcador-show-code">

                    {{ $marcador->codigo }}

                </div>

            </div>

        </div>


        <div class="marcador-show-info-grid">


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Código
                </div>

                <div class="marcador-show-info-value">

                    {{ $marcador->codigo }}

                </div>

            </div>


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Nombre
                </div>

                <div class="marcador-show-info-value">

                    {{ $marcador->nombre }}

                </div>

            </div>


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Ubicación
                </div>

                <div class="marcador-show-info-value">

                    {{ $marcador->ubicacion ?? 'No registrada' }}

                </div>

            </div>


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Estado
                </div>

                <div class="marcador-show-info-value">

                    @if($marcador->activo)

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


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Fecha de registro
                </div>

                <div class="marcador-show-info-value">

                    {{ $marcador->created_at?->format('d/m/Y H:i') }}

                </div>

            </div>


            <div class="marcador-show-info-item">

                <div class="marcador-show-info-label">
                    Última actualización
                </div>

                <div class="marcador-show-info-value">

                    {{ $marcador->updated_at?->format('d/m/Y H:i') }}

                </div>

            </div>

        </div>

    </div>

</div>


{{-- ACTIVIDAD --}}

<div class="card marcador-show-card">

    <div class="marcador-show-card-header">

        <div>

            <h2>
                Actividad del marcador
            </h2>

            <p>
                Resumen de los registros asociados a este punto de control.
            </p>

        </div>

    </div>


    <div class="marcador-show-activity-body">


        <div class="marcador-show-stat">

            <div class="marcador-show-stat-icon">
                #
            </div>

            <div>

                <div class="marcador-show-stat-label">
                    Total de asistencias
                </div>

                <div class="marcador-show-stat-value">
                    {{ $asistenciasCount }}
                </div>

            </div>

        </div>


        @if($asistenciasCount > 0)

            <div class="marcador-show-activity-notice">

                <div class="marcador-show-notice-icon">
                    i
                </div>

                <div>

                    <strong>
                        Marcador en uso
                    </strong>

                    <p>
                        Este punto de control tiene registros de asistencia
                        asociados. Por seguridad, no podrá eliminarse mientras
                        conserve estos registros.
                    </p>

                </div>

            </div>

        @else

            <div class="marcador-show-activity-notice marcador-show-activity-notice-neutral">

                <div class="marcador-show-notice-icon">
                    i
                </div>

                <div>

                    <strong>
                        Sin registros de asistencia
                    </strong>

                    <p>
                        Este marcador todavía no tiene registros de asistencia
                        asociados.
                    </p>

                </div>

            </div>

        @endif


    </div>

</div>


<style>

/* =========================================================
   HEADER
   ========================================================= */

.marcador-show-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.marcador-show-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.marcador-show-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


.marcador-show-header-actions {

    display: flex;

    align-items: center;

    gap: 8px;

}


/* =========================================================
   BOTONES
   ========================================================= */

.marcador-show-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-height: 38px;

    padding: 0 15px;

    border-radius: 7px;

    font-family: inherit;

    font-size: 11px;

    font-weight: 600;

    text-decoration: none;

    cursor: pointer;

    box-sizing: border-box;

    transition: .2s;

}


.marcador-show-btn-primary {

    border: 1px solid #2563eb;

    background: #2563eb;

    color: #ffffff;

}


.marcador-show-btn-primary:hover {

    border-color: #1d4ed8;

    background: #1d4ed8;

}


.marcador-show-btn-secondary {

    border: 1px solid #d1d5db;

    background: #ffffff;

    color: #374151;

}


.marcador-show-btn-secondary:hover {

    background: #f9fafb;

}


/* =========================================================
   CARD
   ========================================================= */

.marcador-show-card {

    overflow: hidden;

    margin-bottom: 20px;

}


.marcador-show-card-body {

    padding: 22px;

}


.marcador-show-card-header {

    padding: 19px 22px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-show-card-header h2 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 16px;

}


.marcador-show-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


/* =========================================================
   PERFIL
   ========================================================= */

.marcador-show-profile {

    display: flex;

    align-items: center;

    gap: 15px;

    padding-bottom: 22px;

    margin-bottom: 22px;

    border-bottom: 1px solid #e5e7eb;

}


.marcador-show-avatar {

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


.marcador-show-name {

    color: #111827;

    font-size: 18px;

    font-weight: 700;

}


.marcador-show-code {

    margin-top: 4px;

    color: #6b7280;

    font-size: 12px;

}


/* =========================================================
   INFORMACIÓN
   ========================================================= */

.marcador-show-info-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 18px;

}


.marcador-show-info-item {

    padding: 15px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #f9fafb;

}


.marcador-show-info-label {

    margin-bottom: 6px;

    color: #6b7280;

    font-size: 10px;

    font-weight: 700;

    text-transform: uppercase;

    letter-spacing: .04em;

}


.marcador-show-info-value {

    color: #111827;

    font-size: 13px;

    font-weight: 600;

    word-break: break-word;

}


/* =========================================================
   ACTIVIDAD
   ========================================================= */

.marcador-show-activity-body {

    padding: 22px;

}


.marcador-show-stat {

    display: flex;

    align-items: center;

    gap: 14px;

    width: 260px;

    padding: 16px;

    border: 1px solid #e5e7eb;

    border-radius: 9px;

    background: #f9fafb;

}


.marcador-show-stat-icon {

    display: flex;

    align-items: center;

    justify-content: center;

    width: 42px;

    height: 42px;

    flex-shrink: 0;

    border-radius: 8px;

    background: #eff6ff;

    color: #2563eb;

    font-size: 18px;

    font-weight: 700;

}


.marcador-show-stat-label {

    margin-bottom: 3px;

    color: #6b7280;

    font-size: 10px;

}


.marcador-show-stat-value {

    color: #111827;

    font-size: 21px;

    font-weight: 700;

}


/* =========================================================
   AVISO DE ACTIVIDAD
   ========================================================= */

.marcador-show-activity-notice {

    display: flex;

    align-items: flex-start;

    gap: 12px;

    margin-top: 20px;

    padding: 14px 16px;

    border: 1px solid #dbeafe;

    border-radius: 8px;

    background: #eff6ff;

}


.marcador-show-activity-notice-neutral {

    border-color: #e5e7eb;

    background: #f9fafb;

}


.marcador-show-notice-icon {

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


.marcador-show-activity-notice-neutral .marcador-show-notice-icon {

    background: #6b7280;

}


.marcador-show-activity-notice strong {

    display: block;

    margin-bottom: 4px;

    color: #1e3a8a;

    font-size: 11px;

}


.marcador-show-activity-notice-neutral strong {

    color: #374151;

}


.marcador-show-activity-notice p {

    margin: 0;

    color: #1e40af;

    font-size: 10px;

    line-height: 1.5;

}


.marcador-show-activity-notice-neutral p {

    color: #6b7280;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .marcador-show-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .marcador-show-header-actions {

        width: 100%;

    }


    .marcador-show-header-actions .marcador-show-btn {

        flex: 1;

    }


    .marcador-show-info-grid {

        grid-template-columns: 1fr;

    }


    .marcador-show-card-body {

        padding: 17px;

    }


    .marcador-show-activity-body {

        padding: 17px;

    }


    .marcador-show-stat {

        width: 100%;

        box-sizing: border-box;

    }

}

</style>

@endsection