@extends('layouts.app')

@section('title', 'Encargados')

@section('header', 'Gestión de encargados')

@section('content')

<div class="page-header">

    <div>
        <h1>Encargados</h1>

        <p>
            Administra padres, madres y encargados de los estudiantes.
        </p>
    </div>


    <a
        href="{{ route('encargados.create') }}"
        class="btn btn-primary"
    >
        + Nuevo encargado
    </a>

</div>


<div class="card">

    <div class="card-body">


        {{-- BUSCADOR --}}

        <form
            method="GET"
            action="{{ route('encargados.index') }}"
            class="encargados-search"
        >

            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar por nombre, teléfono o correo..."
            >


            <button
                type="submit"
                class="btn btn-primary"
            >
                Buscar
            </button>


            @if($buscar)

                <a
                    href="{{ route('encargados.index') }}"
                    class="btn btn-secondary"
                >
                    Limpiar
                </a>

            @endif

        </form>



        {{-- TABLA --}}

        <div class="table-container encargados-table-container">

            <table class="encargados-table">

                <thead>

                    <tr>

                        <th>
                            Encargado
                        </th>

                        <th>
                            Teléfono
                        </th>

                        <th>
                            Correo
                        </th>

                        <th>
                            Estudiantes
                        </th>

                        <th>
                            Estado
                        </th>

                        <th class="encargados-actions-header">
                            Acciones
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($encargados as $encargado)

                        <tr>


                            {{-- ENCARGADO --}}

                            <td>

                                <strong>
                                    {{ $encargado->nombre }}
                                    {{ $encargado->apellido }}
                                </strong>

                            </td>


                            {{-- TELÉFONO --}}

                            <td>

                                {{ $encargado->telefono }}

                            </td>


                            {{-- CORREO --}}

                            <td>

                                {{ $encargado->email ?? 'Sin correo' }}

                            </td>


                            {{-- ESTUDIANTES --}}

                            <td>

                                {{ $encargado->estudiantes()->count() }}

                            </td>


                            {{-- ESTADO --}}

                            <td>

                                @if($encargado->activo)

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

                            <td class="encargados-actions-cell">

                                <div class="encargados-actions">


                                    {{-- VER --}}

                                    <a
                                        href="{{ route('encargados.show', $encargado) }}"
                                        class="encargado-action encargado-action-view"
                                    >
                                        Ver
                                    </a>


                                    {{-- EDITAR --}}

                                    <a
                                        href="{{ route('encargados.edit', $encargado) }}"
                                        class="encargado-action encargado-action-edit"
                                    >
                                        Editar
                                    </a>


                                    {{-- ELIMINAR --}}

                                    <form
                                        action="{{ route('encargados.destroy', $encargado) }}"
                                        method="POST"
                                        class="encargado-delete-form"
                                        onsubmit="return confirm('¿Está seguro de eliminar este encargado?')"
                                    >

                                        @csrf

                                        @method('DELETE')


                                        <button
                                            type="submit"
                                            class="encargado-action encargado-action-delete"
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
                                class="encargados-empty"
                            >

                                No se encontraron encargados.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINACIÓN --}}

        <div class="pagination">

            {{ $encargados->links() }}

        </div>


    </div>

</div>



<style>

/* =========================================================
   BUSCADOR
   ========================================================= */

.encargados-search {

    display: flex;

    align-items: center;

    gap: 10px;

    width: 100%;

    margin-bottom: 20px;

}


.encargados-search input {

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


.encargados-search input:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


/* =========================================================
   TABLA
   ========================================================= */

.encargados-table-container {

    width: 100%;

    overflow-x: auto;

    overflow-y: hidden;

}


.encargados-table {

    width: 100%;

    min-width: 1050px;

    border-collapse: collapse;

    table-layout: auto;

}


.encargados-table th {

    padding: 14px 16px;

    text-align: left;

    font-size: 12px;

    font-weight: 700;

    color: #4b5563;

    background: #f9fafb;

    border-bottom: 1px solid #e5e7eb;

    white-space: nowrap;

}


.encargados-table td {

    padding: 15px 16px;

    font-size: 13px;

    color: #374151;

    border-bottom: 1px solid #f1f5f9;

    vertical-align: middle;

    white-space: nowrap;

}


.encargados-table tbody tr:hover {

    background: #f9fafb;

}


/* =========================================================
   COLUMNA ACCIONES
   ========================================================= */

.encargados-actions-header {

    width: 270px !important;

    min-width: 270px !important;

    max-width: 270px !important;

    white-space: nowrap !important;

}


.encargados-actions-cell {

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

.encargados-actions {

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

.encargados-actions > a:nth-child(1) {

    grid-column: 1 !important;

    grid-row: 1 !important;

}


/* =========================================================
   EDITAR
   ========================================================= */

.encargados-actions > a:nth-child(2) {

    grid-column: 2 !important;

    grid-row: 1 !important;

}


/* =========================================================
   FORMULARIO ELIMINAR
   ========================================================= */

.encargados-actions > form {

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

.encargado-action {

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

.encargado-action-view {

    color: #2563eb !important;

    background: #eff6ff !important;

    border: 1px solid #bfdbfe !important;

}


.encargado-action-view:hover {

    background: #dbeafe !important;

}


/* =========================================================
   EDITAR
   ========================================================= */

.encargado-action-edit {

    color: #b45309 !important;

    background: #fffbeb !important;

    border: 1px solid #fde68a !important;

}


.encargado-action-edit:hover {

    background: #fef3c7 !important;

}


/* =========================================================
   ELIMINAR
   ========================================================= */

.encargado-action-delete {

    color: #dc2626 !important;

    background: #fef2f2 !important;

    border: 1px solid #fecaca !important;

}


.encargado-action-delete:hover {

    background: #fee2e2 !important;

}


/* =========================================================
   SIN RESULTADOS
   ========================================================= */

.encargados-empty {

    text-align: center !important;

    padding: 40px !important;

    color: #6b7280 !important;

}


/* =========================================================
   RESPONSIVE
   ========================================================= */

@media (max-width: 700px) {

    .encargados-search {

        flex-direction: column;

        align-items: stretch;

    }

    .encargados-search .btn {

        width: 100%;

    }

}

</style>

@endsection