@extends('layouts.app')

@section('title', 'Marcadores')

@section('header', 'Gestión de marcadores')

@section('content')

<div class="page-header">

    <div>
        <h1>Marcadores</h1>

        <p>
            Administra los puntos de control utilizados para registrar asistencia.
        </p>
    </div>

    <a
        href="{{ route('marcadores.create') }}"
        class="btn btn-primary"
    >
        + Nuevo marcador
    </a>

</div>


<div class="card">

    <div class="card-body">


        {{-- BUSCADOR --}}

        <form
            method="GET"
            action="{{ route('marcadores.index') }}"
            class="marcadores-search"
        >

            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar por código, nombre o ubicación..."
            >


            <button
                type="submit"
                class="btn btn-primary"
            >
                Buscar
            </button>


            @if($buscar)

                <a
                    href="{{ route('marcadores.index') }}"
                    class="btn btn-secondary"
                >
                    Limpiar
                </a>

            @endif

        </form>



        {{-- TABLA --}}

        <div class="table-container marcadores-table-container">

            <table class="marcadores-table">

                <thead>

                    <tr>

                        <th>
                            Código
                        </th>

                        <th>
                            Nombre
                        </th>

                        <th>
                            Ubicación
                        </th>

                        <th>
                            Asistencias
                        </th>

                        <th>
                            Estado
                        </th>

                        <th class="marcadores-actions-header">
                            Acciones
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($marcadores as $marcador)

                        <tr>


                            {{-- CÓDIGO --}}

                            <td>

                                <strong>
                                    {{ $marcador->codigo }}
                                </strong>

                            </td>


                            {{-- NOMBRE --}}

                            <td>

                                {{ $marcador->nombre }}

                            </td>


                            {{-- UBICACIÓN --}}

                            <td>

                                {{ $marcador->ubicacion ?? 'Sin ubicación' }}

                            </td>


                            {{-- ASISTENCIAS --}}

                            <td>

                                {{ $marcador->asistencias()->count() }}

                            </td>


                            {{-- ESTADO --}}

                            <td>

                                @if($marcador->activo)

                                    <span class="badge badge-success">
                                        Activo
                                    </span>

                                @else

                                    <span class="badge badge-danger">
                                        Inactivo
                                    </span>

                                @endif

                            </td>


                            {{-- ACCIONES --}}

                            <td class="marcadores-actions-cell">

                                <div class="marcadores-actions">


                                    {{-- VER --}}

                                    <a
                                        href="{{ route('marcadores.show', $marcador) }}"
                                        class="marcador-action marcador-action-view"
                                    >
                                        Ver
                                    </a>


                                    {{-- EDITAR --}}

                                    <a
                                        href="{{ route('marcadores.edit', $marcador) }}"
                                        class="marcador-action marcador-action-edit"
                                    >
                                        Editar
                                    </a>


                                    {{-- ELIMINAR --}}

                                    <form
                                        action="{{ route('marcadores.destroy', $marcador) }}"
                                        method="POST"
                                        class="marcador-delete-form"
                                        onsubmit="return confirm('¿Está seguro de eliminar este marcador?')"
                                    >

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="marcador-action marcador-action-delete"
                                        >
                                            Eliminar
                                        </button>

                                    </form>


                                </div>

                            </td>

                        </tr>


                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="marcadores-empty"
                            >
                                No se encontraron marcadores.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>



        {{-- PAGINACIÓN --}}

        <div class="pagination">

            {{ $marcadores->links() }}

        </div>


    </div>

</div>



<style>

/* =========================================================
   BUSCADOR
   ========================================================= */

.marcadores-search {

    display: flex;

    align-items: center;

    gap: 10px;

    width: 100%;

    margin-bottom: 20px;

}


.marcadores-search input {

    flex: 1;

    width: 100%;

    min-width: 0;

    height: 40px;

    padding: 0 12px;

    border: 1px solid #d1d5db;

    border-radius: 7px;

    background: #ffffff;

    color: #111827;

    font-size: 13px;

    outline: none;

}


.marcadores-search input:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


/* =========================================================
   TABLA
   ========================================================= */

.marcadores-table-container {

    width: 100%;

    overflow-x: auto;

    overflow-y: hidden;

}


.marcadores-table {

    width: 100%;

    min-width: 1050px;

    border-collapse: collapse;

    table-layout: auto;

}


.marcadores-table th {

    padding: 14px 16px;

    text-align: left;

    font-size: 12px;

    font-weight: 700;

    color: #4b5563;

    background: #f9fafb;

    border-bottom: 1px solid #e5e7eb;

    white-space: nowrap;

}


.marcadores-table td {

    padding: 15px 16px;

    font-size: 13px;

    color: #374151;

    border-bottom: 1px solid #f1f5f9;

    vertical-align: middle;

    white-space: nowrap;

}


.marcadores-table tbody tr:hover {

    background: #f9fafb;

}


/* =========================================================
   COLUMNA ACCIONES
   ========================================================= */

.marcadores-actions-header {

    width: 270px !important;

    min-width: 270px !important;

    max-width: 270px !important;

    white-space: nowrap !important;

}


.marcadores-actions-cell {

    width: 270px !important;

    min-width: 270px !important;

    max-width: 270px !important;

    padding-left: 14px !important;

    padding-right: 14px !important;

    white-space: nowrap !important;

}


/* =========================================================
   CONTENEDOR DE ACCIONES
   ========================================================= */

.marcadores-actions {

    display: grid !important;

    grid-template-columns: 55px 65px 85px !important;

    grid-template-rows: 34px !important;

    column-gap: 8px !important;

    align-items: center !important;

    justify-content: start !important;

    width: 221px !important;

    min-width: 221px !important;

    max-width: 221px !important;

    height: 34px !important;

    min-height: 34px !important;

    max-height: 34px !important;

    margin: 0 !important;

    padding: 0 !important;

    white-space: nowrap !important;

}


/* =========================================================
   VER
   ========================================================= */

.marcadores-actions > a:nth-child(1) {

    grid-column: 1 !important;

    grid-row: 1 !important;

}


/* =========================================================
   EDITAR
   ========================================================= */

.marcadores-actions > a:nth-child(2) {

    grid-column: 2 !important;

    grid-row: 1 !important;

}


/* =========================================================
   FORMULARIO ELIMINAR
   ========================================================= */

.marcadores-actions > form {

    grid-column: 3 !important;

    grid-row: 1 !important;

    display: block !important;

    width: 85px !important;

    min-width: 85px !important;

    max-width: 85px !important;

    height: 34px !important;

    min-height: 34px !important;

    max-height: 34px !important;

    margin: 0 !important;

    padding: 0 !important;

}


/* =========================================================
   BOTONES
   ========================================================= */

.marcador-action {

    display: flex !important;

    align-items: center !important;

    justify-content: center !important;

    width: 100% !important;

    min-width: 0 !important;

    max-width: none !important;

    height: 34px !important;

    min-height: 34px !important;

    max-height: 34px !important;

    margin: 0 !important;

    padding: 0 6px !important;

    box-sizing: border-box !important;

    border-radius: 7px !important;

    font-family: Arial, Helvetica, sans-serif !important;

    font-size: 11px !important;

    font-weight: 600 !important;

    line-height: 1 !important;

    text-align: center !important;

    text-decoration: none !important;

    white-space: nowrap !important;

    cursor: pointer !important;

    transition: all .2s ease !important;

}


/* =========================================================
   VER
   ========================================================= */

.marcador-action-view {

    color: #2563eb !important;

    background: #eff6ff !important;

    border: 1px solid #bfdbfe !important;

}


.marcador-action-view:hover {

    background: #dbeafe !important;

}


/* =========================================================
   EDITAR
   ========================================================= */

.marcador-action-edit {

    color: #b45309 !important;

    background: #fffbeb !important;

    border: 1px solid #fde68a !important;

}


.marcador-action-edit:hover {

    background: #fef3c7 !important;

}


/* =========================================================
   ELIMINAR
   ========================================================= */

.marcador-action-delete {

    color: #dc2626 !important;

    background: #fef2f2 !important;

    border: 1px solid #fecaca !important;

}


.marcador-action-delete:hover {

    background: #fee2e2 !important;

}


/* =========================================================
   SIN RESULTADOS
   ========================================================= */

.marcadores-empty {

    text-align: center !important;

    padding: 40px !important;

    color: #6b7280 !important;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .marcadores-search {

        flex-direction: column;

        align-items: stretch;

    }


    .marcadores-search .btn {

        width: 100%;

    }

}

</style>

@endsection