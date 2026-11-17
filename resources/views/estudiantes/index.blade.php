
@extends('layouts.app')

@section('title', 'Estudiantes')

@section('header', 'Gestión de estudiantes')

@section('content')

<div class="page-header">

    <div>
        <h1>Estudiantes</h1>

        <p>
            Administra los estudiantes registrados en el sistema.
        </p>
    </div>

    <a
        href="{{ route('estudiantes.create') }}"
        class="btn btn-primary"
    >
        + Nuevo estudiante
    </a>

</div>

<div class="card">

    <div class="card-body">

        <form
            method="GET"
            action="{{ route('estudiantes.index') }}"
            class="estudiantes-search"
        >

            <input
                type="text"
                name="buscar"
                value="{{ $buscar }}"
                placeholder="Buscar por código, nombre, apellido, grado o sección..."
            >

            <select
                name="orden"
                class="estudiantes-order-select"
                onchange="this.form.submit()"
            >
                <option value="apellido_asc"
                    {{ $orden === 'apellido_asc' ? 'selected' : '' }}>
                    Apellido: A - Z
                </option>

                <option value="apellido_desc"
                    {{ $orden === 'apellido_desc' ? 'selected' : '' }}>
                    Apellido: Z - A
                </option>

                <option value="nombre_asc"
                    {{ $orden === 'nombre_asc' ? 'selected' : '' }}>
                    Nombre: A - Z
                </option>

                <option value="nombre_desc"
                    {{ $orden === 'nombre_desc' ? 'selected' : '' }}>
                    Nombre: Z - A
                </option>

                <option value="codigo_asc"
                    {{ $orden === 'codigo_asc' ? 'selected' : '' }}>
                    Código: menor a mayor
                </option>

                <option value="codigo_desc"
                    {{ $orden === 'codigo_desc' ? 'selected' : '' }}>
                    Código: mayor a menor
                </option>
            </select>

            <button
                type="submit"
                class="btn btn-primary"
            >
                Buscar
            </button>

            @if($buscar)

                <a
                    href="{{ route('estudiantes.index', ['orden' => $orden]) }}"
                    class="btn btn-secondary"
                >
                    Limpiar
                </a>

            @endif

        </form>

        <div class="table-container estudiantes-table-container">

            <table class="estudiantes-table">

                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Estado</th>
                        <th class="estudiantes-actions-header">
                            Acciones
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($estudiantes as $estudiante)

                        <tr>

                            <td>
                                <strong>
                                    {{ $estudiante->codigo }}
                                </strong>
                            </td>

                            <td>
                                {{ $estudiante->nombre }}
                                {{ $estudiante->apellido }}
                            </td>

                            <td>
                                {{ $estudiante->grado }}
                            </td>

                            <td>
                                {{ $estudiante->seccion }}
                            </td>

                            <td>

                                @if($estudiante->activo)

                                    <span class="badge badge-success">
                                        Activo
                                    </span>

                                @else

                                    <span class="badge badge-danger">
                                        Inactivo
                                    </span>

                                @endif

                            </td>

                            <td class="estudiantes-actions-cell">

                                <div class="estudiantes-actions">

                                    <a
                                        href="{{ route('estudiantes.show', $estudiante) }}"
                                        class="estudiante-action estudiante-action-view"
                                    >
                                        Ver
                                    </a>

                                    <a
                                        href="{{ route('estudiantes.edit', $estudiante) }}"
                                        class="estudiante-action estudiante-action-edit"
                                    >
                                        Editar
                                    </a>

                                    <form
                                        action="{{ route('estudiantes.destroy', $estudiante) }}"
                                        method="POST"
                                        class="estudiante-delete-form"
                                        onsubmit="return confirm('¿Está seguro de eliminar este estudiante?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="estudiante-action estudiante-action-delete"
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
                                class="estudiantes-empty"
                            >
                                No se encontraron estudiantes.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $estudiantes->links() }}
        </div>

    </div>

</div>

<style>

.estudiantes-search {
    display: flex;
    align-items: center;
    gap: 10px;
    width: 100%;
    margin-bottom: 20px;
}

.estudiantes-search input {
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

.estudiantes-search input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.estudiantes-order-select {
    height: 40px;
    min-width: 175px;
    padding: 0 10px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: #ffffff;
    color: #374151;
    font-size: 12px;
    cursor: pointer;
    outline: none;
}

.estudiantes-order-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.estudiantes-table-container {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
}

.estudiantes-table {
    width: 100%;
    min-width: 1050px;
    border-collapse: collapse;
    table-layout: auto;
}

.estudiantes-table th {
    padding: 14px 16px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: #4b5563;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    white-space: nowrap;
}

.estudiantes-table td {
    padding: 15px 16px;
    font-size: 13px;
    color: #374151;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    white-space: nowrap;
}

.estudiantes-table tbody tr:hover {
    background: #f9fafb;
}

.estudiantes-actions-header {
    width: 270px !important;
    min-width: 270px !important;
    max-width: 270px !important;
    white-space: nowrap !important;
}

.estudiantes-actions-cell {
    width: 270px !important;
    min-width: 270px !important;
    max-width: 270px !important;
    padding-left: 14px !important;
    padding-right: 14px !important;
    white-space: nowrap !important;
}

.estudiantes-actions {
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

.estudiantes-actions > a:nth-child(1) {
    grid-column: 1 !important;
    grid-row: 1 !important;
}

.estudiantes-actions > a:nth-child(2) {
    grid-column: 2 !important;
    grid-row: 1 !important;
}

.estudiantes-actions > form {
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

.estudiante-action {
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

.estudiante-action-view {
    color: #2563eb !important;
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
}

.estudiante-action-view:hover {
    background: #dbeafe !important;
}

.estudiante-action-edit {
    color: #b45309 !important;
    background: #fffbeb !important;
    border: 1px solid #fde68a !important;
}

.estudiante-action-edit:hover {
    background: #fef3c7 !important;
}

.estudiante-action-delete {
    color: #dc2626 !important;
    background: #fef2f2 !important;
    border: 1px solid #fecaca !important;
}

.estudiante-action-delete:hover {
    background: #fee2e2 !important;
}

.estudiantes-empty {
    text-align: center !important;
    padding: 40px !important;
    color: #6b7280 !important;
}

@media (max-width: 700px) {

    .estudiantes-search {
        flex-direction: column;
        align-items: stretch;
    }

    .estudiantes-search input,
    .estudiantes-search select,
    .estudiantes-search .btn {
        width: 100%;
        box-sizing: border-box;
    }

}

</style>

@endsection