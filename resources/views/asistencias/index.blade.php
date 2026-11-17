
@extends('layouts.app')

@section('title', 'Historial de asistencias')

@section('header', 'Historial de asistencias')

@section('content')

<div class="page-header asistencia-index-header">
    <div>
        <h1>Historial de asistencias</h1>
        <p>Consulta y administra los registros de asistencia de los estudiantes.</p>
    </div>

    <div class="asistencia-register-actions">
        <a href="{{ route('asistencia.entradas') }}" class="asistencia-register-btn">
            + Registrar entrada
        </a>

        <a href="{{ route('asistencia.salidas') }}" class="asistencia-register-btn asistencia-exit-btn">
            + Registrar salida
        </a>
    </div>
</div>

@if(session('success'))
    <div class="asistencia-alert asistencia-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="asistencia-alert asistencia-alert-error">
        {{ session('error') }}
    </div>
@endif

<div class="card asistencia-filters-card">
    <div class="asistencia-card-header">
        <div>
            <h2>Filtros de búsqueda</h2>
            <p>Utiliza los filtros para localizar registros específicos.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('asistencias.index') }}" class="asistencia-filters-form">
        <div class="asistencia-filters-grid">
            <div class="asistencia-form-group">
                <label for="buscar">Estudiante</label>
                <input
                    type="text"
                    id="buscar"
                    name="buscar"
                    value="{{ $buscar }}"
                    placeholder="Código, nombre o apellido"
                >
            </div>

            <div class="asistencia-form-group">
                <label for="fecha">Fecha</label>
                <input
                    type="date"
                    id="fecha"
                    name="fecha"
                    value="{{ $fecha }}"
                >
            </div>

            <div class="asistencia-form-group">
                <label for="grado">Grado</label>
                <select id="grado" name="grado">
                    <option value="">Todos</option>

                    @foreach($grados as $item)
                        <option value="{{ $item }}" {{ $grado == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="asistencia-form-group">
                <label for="seccion">Sección</label>
                <select id="seccion" name="seccion">
                    <option value="">Todas</option>

                    @foreach($secciones as $item)
                        <option value="{{ $item }}" {{ $seccion == $item ? 'selected' : '' }}>
                            {{ $item }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="asistencia-form-group">
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="">Todos</option>

                    <option value="presente" {{ $estado == 'presente' ? 'selected' : '' }}>
                        Presente
                    </option>

                    <option value="tarde" {{ $estado == 'tarde' ? 'selected' : '' }}>
                        Tarde
                    </option>

                    <option value="ausente" {{ $estado == 'ausente' ? 'selected' : '' }}>
                        Ausente
                    </option>
                </select>
            </div>

            <div class="asistencia-form-group">
                <label for="marcador">Marcador</label>
                <select id="marcador" name="marcador">
                    <option value="">Todos</option>

                    @foreach($marcadores as $item)
                        <option value="{{ $item->id }}" {{ $marcador == $item->id ? 'selected' : '' }}>
                            {{ $item->nombre }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="asistencia-filter-actions">
            <button type="submit" class="asistencia-btn asistencia-btn-primary">
                Buscar
            </button>

            <a href="{{ route('asistencias.index') }}" class="asistencia-btn asistencia-btn-secondary">
                Limpiar filtros
            </a>
        </div>
    </form>
</div>

<div class="card asistencia-table-card">
    <div class="asistencia-card-header">
        <div>
            <h2>Registros</h2>
            <p>
                {{ $asistencias->total() }}
                registro{{ $asistencias->total() == 1 ? '' : 's' }}
                encontrado{{ $asistencias->total() == 1 ? '' : 's' }}
            </p>
        </div>
    </div>

    @if($asistencias->count())
        <div class="asistencia-table-wrapper">
            <table class="asistencia-table">
                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Estado</th>
                        <th>Marcador</th>
                        <th class="asistencia-actions-header">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($asistencias as $asistencia)
                        <tr>
                            <td>
                                <div class="asistencia-student-cell">
                                    <div class="asistencia-avatar">
                                        {{ strtoupper(
                                            substr($asistencia->estudiante->nombre, 0, 1) .
                                            substr($asistencia->estudiante->apellido, 0, 1)
                                        ) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $asistencia->estudiante->nombre }}
                                            {{ $asistencia->estudiante->apellido }}
                                        </strong>

                                        <span>
                                            {{ $asistencia->estudiante->codigo }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $asistencia->estudiante->grado }}</td>

                            <td>{{ $asistencia->estudiante->seccion }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($asistencia->hora_entrada)
                                    <span class="asistencia-time-entry">
                                        {{ substr($asistencia->hora_entrada, 0, 5) }}
                                    </span>
                                @else
                                    <span class="asistencia-empty-value">—</span>
                                @endif
                            </td>

                            <td>
                                @if($asistencia->hora_salida)
                                    <span class="asistencia-time-exit">
                                        {{ substr($asistencia->hora_salida, 0, 5) }}
                                    </span>
                                @else
                                    <span class="asistencia-no-exit">
                                        Sin salida
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($asistencia->estado === 'presente')
                                    <span class="asistencia-badge asistencia-badge-success">
                                        Presente
                                    </span>
                                @elseif($asistencia->estado === 'tarde')
                                    <span class="asistencia-badge asistencia-badge-warning">
                                        Tarde
                                    </span>
                                @else
                                    <span class="asistencia-badge asistencia-badge-danger">
                                        Ausente
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($asistencia->marcador)
                                    {{ $asistencia->marcador->nombre }}
                                @else
                                    <span class="asistencia-empty-value">—</span>
                                @endif
                            </td>

                            <td class="asistencia-actions-cell">
                                @if($asistencia->exists)
                                    <div class="asistencia-actions">
                                        <a
                                            href="{{ route('asistencias.show', $asistencia) }}"
                                            class="asistencia-action asistencia-action-view"
                                        >
                                            Ver
                                        </a>

                                        <a
                                            href="{{ route('asistencias.edit', $asistencia) }}"
                                            class="asistencia-action asistencia-action-edit"
                                        >
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('asistencias.destroy', $asistencia) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Está seguro de eliminar este registro de asistencia? Esta acción no se puede deshacer.');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="asistencia-action asistencia-action-delete"
                                            >
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="asistencia-no-actions">
                                        Sin registro
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="asistencia-pagination">
            {{ $asistencias->links() }}
        </div>
    @else
        <div class="asistencia-empty-state">
            <div class="asistencia-empty-icon">—</div>

            <h3>No hay registros</h3>

            <p>
                No se encontraron asistencias con los filtros seleccionados.
            </p>

            <a href="{{ route('asistencias.index') }}" class="asistencia-btn asistencia-btn-secondary">
                Ver todos los registros
            </a>
        </div>
    @endif
</div>

<style>
.asistencia-index-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.asistencia-index-header h1 {
    margin: 0 0 5px;
    color: #111827;
    font-size: 25px;
}

.asistencia-index-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.asistencia-register-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.asistencia-register-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    padding: 0 15px;
    border-radius: 7px;
    background: #2563eb;
    color: #ffffff;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    white-space: nowrap;
    transition: .2s;
}

.asistencia-register-btn:hover {
    background: #1d4ed8;
}

.asistencia-exit-btn {
    background: #d97706;
    border-color: #d97706;
    color: #ffffff;
}

.asistencia-exit-btn:hover {
    background: #b45309;
}

.asistencia-alert {
    padding: 12px 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-size: 12px;
}

.asistencia-alert-success {
    background: #dcfce7;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.asistencia-alert-error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.asistencia-filters-card,
.asistencia-table-card {
    overflow: hidden;
}

.asistencia-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 19px 22px;
    border-bottom: 1px solid #e5e7eb;
}

.asistencia-card-header h2 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 16px;
}

.asistencia-card-header p {
    margin: 0;
    color: #6b7280;
    font-size: 12px;
}

.asistencia-filters-form {
    padding: 22px;
}

.asistencia-filters-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.asistencia-form-group {
    min-width: 0;
}

.asistencia-form-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.asistencia-form-group input,
.asistencia-form-group select {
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
    transition: .2s;
}

.asistencia-form-group input:focus,
.asistencia-form-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.asistencia-filter-actions {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
}

.asistencia-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 37px;
    padding: 0 15px;
    border-radius: 7px;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: .2s;
}

.asistencia-btn-primary {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff;
}

.asistencia-btn-primary:hover {
    background: #1d4ed8;
}

.asistencia-btn-secondary {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.asistencia-btn-secondary:hover {
    background: #f9fafb;
}

.asistencia-table-wrapper {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
}

.asistencia-table {
    width: 100%;
    min-width: 1250px;
    border-collapse: collapse;
}

.asistencia-table th {
    padding: 13px 16px;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.asistencia-table td {
    padding: 13px 16px;
    border-bottom: 1px solid #f0f0f0;
    color: #374151;
    font-size: 12px;
    white-space: nowrap;
    vertical-align: middle;
}

.asistencia-table tbody tr:hover {
    background: #f9fafb;
}

.asistencia-student-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.asistencia-avatar {
    width: 35px;
    height: 35px;
    min-width: 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eff6ff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 800;
}

.asistencia-student-cell strong {
    display: block;
    color: #111827;
    font-size: 12px;
}

.asistencia-student-cell span {
    display: block;
    margin-top: 3px;
    color: #9ca3af;
    font-size: 10px;
}

.asistencia-time-entry {
    color: #166534;
    font-weight: 700;
}

.asistencia-time-exit {
    color: #92400e;
    font-weight: 700;
}

.asistencia-no-exit {
    color: #9ca3af;
    font-size: 11px;
}

.asistencia-empty-value {
    color: #9ca3af;
}

.asistencia-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.asistencia-badge-success {
    background: #dcfce7;
    color: #166534;
}

.asistencia-badge-warning {
    background: #fef3c7;
    color: #92400e;
}

.asistencia-badge-danger {
    background: #fee2e2;
    color: #991b1b;
}

.asistencia-actions-header,
.asistencia-actions-cell {
    width: 245px !important;
    min-width: 245px !important;
    max-width: 245px !important;
}

.asistencia-actions {
    display: grid !important;
    grid-template-columns: 55px 65px 85px !important;
    grid-template-rows: 32px !important;
    column-gap: 7px !important;
    align-items: center !important;
    justify-content: start !important;
    width: 219px !important;
    min-width: 219px !important;
    max-width: 219px !important;
    height: 32px !important;
    margin: 0 !important;
    padding: 0 !important;
}

.asistencia-actions > a:nth-child(1) {
    grid-column: 1 !important;
    grid-row: 1 !important;
}

.asistencia-actions > a:nth-child(2) {
    grid-column: 2 !important;
    grid-row: 1 !important;
}

.asistencia-actions > form {
    grid-column: 3 !important;
    grid-row: 1 !important;
    display: block !important;
    width: 85px !important;
    min-width: 85px !important;
    max-width: 85px !important;
    height: 32px !important;
    margin: 0 !important;
    padding: 0 !important;
}

.asistencia-action {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    height: 32px !important;
    min-height: 32px !important;
    max-height: 32px !important;
    margin: 0 !important;
    padding: 0 !important;
    border-radius: 6px !important;
    box-sizing: border-box !important;
    font-family: Arial, Helvetica, sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    line-height: 1 !important;
    text-align: center !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    cursor: pointer !important;
}

.asistencia-action-view {
    border: 1px solid #bfdbfe !important;
    background: #eff6ff !important;
    color: #2563eb !important;
}

.asistencia-action-view:hover {
    background: #dbeafe !important;
}

.asistencia-action-edit {
    border: 1px solid #fde68a !important;
    background: #fffbeb !important;
    color: #b45309 !important;
}

.asistencia-action-edit:hover {
    background: #fef3c7 !important;
}

.asistencia-action-delete {
    border: 1px solid #fecaca !important;
    background: #fef2f2 !important;
    color: #dc2626 !important;
}

.asistencia-action-delete:hover {
    background: #fee2e2 !important;
}

.asistencia-no-actions {
    color: #9ca3af;
    font-size: 11px;
}

.asistencia-pagination {
    padding: 19px 22px;
}

.asistencia-empty-state {
    padding: 65px 20px;
    text-align: center;
}

.asistencia-empty-icon {
    width: 55px;
    height: 55px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 14px;
    border-radius: 50%;
    background: #f3f4f6;
    color: #9ca3af;
    font-size: 22px;
}

.asistencia-empty-state h3 {
    margin: 0 0 6px;
    color: #374151;
    font-size: 16px;
}

.asistencia-empty-state p {
    margin: 0 0 18px;
    color: #6b7280;
    font-size: 12px;
}

@media (max-width: 900px) {
    .asistencia-filters-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .asistencia-index-header {
        align-items: stretch;
        flex-direction: column;
    }

    .asistencia-register-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .asistencia-register-btn {
        width: 100%;
    }

    .asistencia-filters-grid {
        grid-template-columns: 1fr;
    }

    .asistencia-filter-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .asistencia-filter-actions .asistencia-btn {
        width: 100%;
    }
}
</style>

@endsection