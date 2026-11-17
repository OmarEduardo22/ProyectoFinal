@extends('layouts.app')

@section('title', 'Detalle de asistencia')

@section('header', 'Detalle de asistencia')

@section('content')

<div class="asistencia-show-header">

    <div>

        <h1>Detalle de asistencia</h1>

        <p>
            Información completa del registro seleccionado.
        </p>

    </div>


    <div class="asistencia-show-actions">

        <a
            href="{{ route('asistencias.edit', $asistencia) }}"
            class="asistencia-show-btn asistencia-show-btn-secondary"
        >
            Editar
        </a>


        <a
            href="{{ route('asistencias.index') }}"
            class="asistencia-show-btn asistencia-show-btn-primary"
        >
            ← Volver
        </a>

    </div>

</div>


@if(session('success'))

    <div class="asistencia-show-alert">
        {{ session('success') }}
    </div>

@endif


<div class="asistencia-show-grid">


    {{-- ESTUDIANTE --}}

    <div class="card asistencia-show-card">

        <div class="asistencia-show-card-header">

            <div>

                <h2>Estudiante</h2>

                <p>
                    Información del estudiante asociado.
                </p>

            </div>

        </div>


        <div class="asistencia-show-student">

            <div class="asistencia-show-avatar">

                {{ strtoupper(
                    substr($asistencia->estudiante->nombre, 0, 1) .
                    substr($asistencia->estudiante->apellido, 0, 1)
                ) }}

            </div>


            <div>

                <h3>

                    {{ $asistencia->estudiante->nombre }}

                    {{ $asistencia->estudiante->apellido }}

                </h3>

                <p>
                    Código: {{ $asistencia->estudiante->codigo }}
                </p>

            </div>

        </div>


        <div class="asistencia-show-info-grid">


            <div class="asistencia-show-info-box">

                <span>
                    Grado
                </span>

                <strong>
                    {{ $asistencia->estudiante->grado }}
                </strong>

            </div>


            <div class="asistencia-show-info-box">

                <span>
                    Sección
                </span>

                <strong>
                    {{ $asistencia->estudiante->seccion }}
                </strong>

            </div>


        </div>

    </div>


    {{-- REGISTRO --}}

    <div class="card asistencia-show-card">

        <div class="asistencia-show-card-header">

            <div>

                <h2>Registro</h2>

                <p>
                    Información de la asistencia.
                </p>

            </div>

        </div>


        <div class="asistencia-show-list">


            <div>

                <span>
                    Fecha
                </span>

                <strong>
                    {{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m/Y') }}
                </strong>

            </div>


            <div>

                <span>
                    Entrada
                </span>

                <strong class="asistencia-show-entry">

                    {{ $asistencia->hora_entrada
                        ? substr($asistencia->hora_entrada, 0, 5)
                        : 'Sin registrar'
                    }}

                </strong>

            </div>


            <div>

                <span>
                    Salida
                </span>

                <strong class="asistencia-show-exit">

                    {{ $asistencia->hora_salida
                        ? substr($asistencia->hora_salida, 0, 5)
                        : 'Sin registrar'
                    }}

                </strong>

            </div>


            <div>

                <span>
                    Estado
                </span>


                @if($asistencia->estado === 'presente')

                    <span class="asistencia-show-badge asistencia-show-badge-success">
                        Presente
                    </span>

                @elseif($asistencia->estado === 'tarde')

                    <span class="asistencia-show-badge asistencia-show-badge-warning">
                        Tarde
                    </span>

                @else

                    <span class="asistencia-show-badge asistencia-show-badge-danger">
                        Ausente
                    </span>

                @endif

            </div>


            <div>

                <span>
                    Marcador
                </span>

                <strong>

                    {{ $asistencia->marcador->nombre ?? 'Sin marcador' }}

                </strong>

            </div>


        </div>

    </div>

</div>


{{-- INFORMACIÓN DEL SISTEMA --}}

<div class="card asistencia-show-card asistencia-show-system-card">

    <div class="asistencia-show-card-header">

        <div>

            <h2>
                Información del sistema
            </h2>

            <p>
                Datos internos del registro.
            </p>

        </div>

    </div>


    <div class="asistencia-show-system-grid">


        <div class="asistencia-show-info-box">

            <span>
                ID del registro
            </span>

            <strong>
                #{{ $asistencia->id }}
            </strong>

        </div>


        <div class="asistencia-show-info-box">

            <span>
                Creado
            </span>

            <strong>

                {{ $asistencia->created_at
                    ? $asistencia->created_at->format('d/m/Y H:i')
                    : '—'
                }}

            </strong>

        </div>


        <div class="asistencia-show-info-box">

            <span>
                Última actualización
            </span>

            <strong>

                {{ $asistencia->updated_at
                    ? $asistencia->updated_at->format('d/m/Y H:i')
                    : '—'
                }}

            </strong>

        </div>


    </div>

</div>


<style>

/* =========================================================
   ENCABEZADO
   ========================================================= */

.asistencia-show-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 20px;

    margin-bottom: 22px;

}


.asistencia-show-header h1 {

    margin: 0 0 5px;

    color: #111827;

    font-size: 25px;

}


.asistencia-show-header p {

    margin: 0;

    color: #6b7280;

    font-size: 13px;

}


.asistencia-show-actions {

    display: flex;

    align-items: center;

    gap: 9px;

}


.asistencia-show-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    height: 38px;

    padding: 0 15px;

    border-radius: 7px;

    font-family: Arial, Helvetica, sans-serif;

    font-size: 12px;

    font-weight: 600;

    text-decoration: none;

    white-space: nowrap;

    transition: .2s;

}


.asistencia-show-btn-primary {

    background: #2563eb;

    color: #ffffff;

    border: 1px solid #2563eb;

}


.asistencia-show-btn-primary:hover {

    background: #1d4ed8;

}


.asistencia-show-btn-secondary {

    background: #ffffff;

    color: #374151;

    border: 1px solid #d1d5db;

}


.asistencia-show-btn-secondary:hover {

    background: #f9fafb;

}


/* =========================================================
   ALERTA
   ========================================================= */

.asistencia-show-alert {

    padding: 12px 15px;

    margin-bottom: 20px;

    border: 1px solid #bbf7d0;

    border-radius: 8px;

    background: #dcfce7;

    color: #166534;

    font-size: 12px;

}


/* =========================================================
   GRID PRINCIPAL
   ========================================================= */

.asistencia-show-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 20px;

}


/* =========================================================
   CARD
   ========================================================= */

.asistencia-show-card {

    overflow: hidden;

}


.asistencia-show-card-header {

    display: flex;

    align-items: center;

    padding: 18px 21px;

    border-bottom: 1px solid #e5e7eb;

}


.asistencia-show-card-header h2 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 16px;

}


.asistencia-show-card-header p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


/* =========================================================
   PERFIL DEL ESTUDIANTE
   ========================================================= */

.asistencia-show-student {

    display: flex;

    align-items: center;

    gap: 13px;

    padding: 22px;

}


.asistencia-show-avatar {

    width: 52px;

    height: 52px;

    min-width: 52px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 50%;

    background: #eff6ff;

    color: #2563eb;

    font-size: 16px;

    font-weight: 800;

}


.asistencia-show-student h3 {

    margin: 0 0 4px;

    color: #111827;

    font-size: 15px;

}


.asistencia-show-student p {

    margin: 0;

    color: #6b7280;

    font-size: 11px;

}


/* =========================================================
   INFORMACIÓN
   ========================================================= */

.asistencia-show-info-grid {

    display: grid;

    grid-template-columns: repeat(2, minmax(0, 1fr));

    gap: 12px;

    padding: 0 22px 22px;

}


.asistencia-show-info-box {

    padding: 13px;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

    background: #f9fafb;

}


.asistencia-show-info-box span {

    display: block;

    margin-bottom: 5px;

    color: #9ca3af;

    font-size: 10px;

}


.asistencia-show-info-box strong {

    display: block;

    color: #374151;

    font-size: 12px;

}


/* =========================================================
   LISTA DE REGISTRO
   ========================================================= */

.asistencia-show-list {

    padding: 7px 21px 20px;

}


.asistencia-show-list > div {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    min-height: 47px;

    border-bottom: 1px solid #f3f4f6;

}


.asistencia-show-list > div:last-child {

    border-bottom: none;

}


.asistencia-show-list > div > span:first-child {

    color: #6b7280;

    font-size: 12px;

}


.asistencia-show-list > div > strong {

    color: #374151;

    font-size: 12px;

    text-align: right;

}


.asistencia-show-entry {

    color: #166534 !important;

}


.asistencia-show-exit {

    color: #92400e !important;

}


/* =========================================================
   BADGES
   ========================================================= */

.asistencia-show-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: 10px;

    font-weight: 700;

}


.asistencia-show-badge-success {

    background: #dcfce7;

    color: #166534;

}


.asistencia-show-badge-warning {

    background: #fef3c7;

    color: #92400e;

}


.asistencia-show-badge-danger {

    background: #fee2e2;

    color: #991b1b;

}


/* =========================================================
   INFORMACIÓN DEL SISTEMA
   ========================================================= */

.asistencia-show-system-card {

    margin-top: 20px;

}


.asistencia-show-system-grid {

    display: grid;

    grid-template-columns: repeat(3, minmax(0, 1fr));

    gap: 13px;

    padding: 20px 21px;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 800px) {

    .asistencia-show-grid {

        grid-template-columns: 1fr;

    }


    .asistencia-show-system-grid {

        grid-template-columns: 1fr;

    }


    .asistencia-show-header {

        align-items: flex-start;

        flex-direction: column;

    }


    .asistencia-show-actions {

        width: 100%;

    }


    .asistencia-show-actions .asistencia-show-btn {

        flex: 1;

    }

}


@media (max-width: 500px) {

    .asistencia-show-info-grid {

        grid-template-columns: 1fr;

    }


    .asistencia-show-actions {

        flex-direction: column;

    }


    .asistencia-show-actions .asistencia-show-btn {

        width: 100%;

    }

}

</style>

@endsection