@extends('layouts.app')

@section('title', 'Encargado')

@section('header', 'Información del encargado')

@section('content')

@php
    $estudianteSeleccionado = $estudiantes->firstWhere('id', old('estudiante_id'));
@endphp

<div class="encargado-show-header">

    <div>
        <h1>Información del encargado</h1>

        <p>
            Consulta la información y administra los estudiantes asociados.
        </p>
    </div>

    <div class="encargado-show-header-actions">

        <a
            href="{{ route('encargados.edit', $encargado) }}"
            class="encargado-show-btn encargado-show-btn-secondary"
        >
            Editar
        </a>

        <a
            href="{{ route('encargados.index') }}"
            class="encargado-show-btn encargado-show-btn-primary"
        >
            ← Volver
        </a>

    </div>

</div>

<div class="card encargado-show-card">

    <div class="encargado-show-card-body">

        <div class="encargado-show-profile">

            <div class="encargado-show-avatar">
                {{ strtoupper(substr($encargado->nombre, 0, 1)) }}
            </div>

            <div>

                <div class="encargado-show-name">
                    {{ $encargado->nombre }}
                    {{ $encargado->apellido }}
                </div>

                <div class="encargado-show-contact">
                    {{ $encargado->telefono }}
                </div>

            </div>

        </div>

        <div class="encargado-show-info-grid">

            <div class="encargado-show-info-item">

                <div class="encargado-show-info-label">
                    Nombre completo
                </div>

                <div class="encargado-show-info-value">
                    {{ $encargado->nombre }}
                    {{ $encargado->apellido }}
                </div>

            </div>

            <div class="encargado-show-info-item">

                <div class="encargado-show-info-label">
                    Teléfono
                </div>

                <div class="encargado-show-info-value">
                    {{ $encargado->telefono }}
                </div>

            </div>

            <div class="encargado-show-info-item">

                <div class="encargado-show-info-label">
                    Correo electrónico
                </div>

                <div class="encargado-show-info-value">
                    {{ $encargado->email ?? 'No registrado' }}
                </div>

            </div>

            <div class="encargado-show-info-item">

                <div class="encargado-show-info-label">
                    Estado
                </div>

                <div class="encargado-show-info-value">

                    @if($encargado->activo)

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

<div class="card encargado-show-card">

    <div class="encargado-show-card-header">

        <div>

            <h2>Asociar estudiante</h2>

            <p>
                Vincula un estudiante con este encargado.
            </p>

        </div>

    </div>

    <div class="encargado-show-card-body">

        @if(session('success'))

            <div class="encargado-show-alert encargado-show-alert-success">
                {{ session('success') }}
            </div>

        @endif

        @if(session('error'))

            <div class="encargado-show-alert encargado-show-alert-danger">
                {{ session('error') }}
            </div>

        @endif

        @if($errors->any())

            <div class="encargado-show-alert encargado-show-alert-danger">

                <strong>
                    No se pudo completar la operación.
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
            action="{{ route('encargados.estudiantes.asignar', $encargado) }}"
            method="POST"
            class="encargado-show-form"
        >

            @csrf

            <div class="encargado-show-form-grid">

                <div class="encargado-show-form-group">

                    <label for="buscar_estudiante">
                        Estudiante
                    </label>

                    <input
                        type="text"
                        id="buscar_estudiante"
                        placeholder="Buscar por código o nombre..."
                        autocomplete="off"
                        value="{{ $estudianteSeleccionado ? $estudianteSeleccionado->codigo.' - '.$estudianteSeleccionado->nombre.' '.$estudianteSeleccionado->apellido.' ('.$estudianteSeleccionado->grado.' '.$estudianteSeleccionado->seccion.')' : '' }}"
                    >

                    <input
                        type="hidden"
                        id="estudiante_id"
                        name="estudiante_id"
                        value="{{ old('estudiante_id') }}"
                    >

                    <div
                        id="resultados_estudiantes"
                        class="encargado-show-search-results"
                    >

                        @foreach($estudiantes as $estudiante)

                            @if(!$encargado->estudiantes->contains($estudiante->id))

                                <div
                                    class="encargado-show-search-option"
                                    data-id="{{ $estudiante->id }}"
                                    data-label="{{ $estudiante->codigo }} - {{ $estudiante->nombre }} {{ $estudiante->apellido }} ({{ $estudiante->grado }} {{ $estudiante->seccion }})"
                                    data-text="{{ strtolower($estudiante->codigo.' '.$estudiante->nombre.' '.$estudiante->apellido.' '.$estudiante->grado.' '.$estudiante->seccion) }}"
                                >

                                    <strong>
                                        {{ $estudiante->codigo }}
                                    </strong>

                                    - {{ $estudiante->nombre }}
                                    {{ $estudiante->apellido }}

                                    ({{ $estudiante->grado }}
                                    {{ $estudiante->seccion }})

                                </div>

                            @endif

                        @endforeach

                    </div>

                    <span
                        id="estudiante_seleccionado"
                        class="encargado-show-selected"
                    ></span>

                    @error('estudiante_id')

                        <span class="encargado-show-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

                <div class="encargado-show-form-group">

                    <label for="parentesco">
                        Parentesco
                    </label>

                    <input
                        type="text"
                        id="parentesco"
                        name="parentesco"
                        value="{{ old('parentesco') }}"
                        placeholder="Padre, Madre, Tutor..."
                        required
                    >

                    @error('parentesco')

                        <span class="encargado-show-error">
                            {{ $message }}
                        </span>

                    @enderror

                </div>

            </div>

            <div class="encargado-show-principal">

                <label>

                    <input
                        type="checkbox"
                        name="principal"
                        value="1"
                        {{ old('principal') ? 'checked' : '' }}
                    >

                    <span>
                        Establecer como encargado principal
                    </span>

                </label>

                <p>
                    Si se marca como principal, este encargado será el contacto
                    principal del estudiante.
                </p>

            </div>

            <div class="encargado-show-form-actions">

                <button
                    type="submit"
                    class="encargado-show-btn encargado-show-btn-primary"
                >
                    Asociar estudiante
                </button>

            </div>

        </form>

    </div>

</div>

<div class="card encargado-show-card">

    <div class="encargado-show-card-header">

        <div>

            <h2>Estudiantes asociados</h2>

            <p>
                Estudiantes actualmente vinculados con este encargado.
            </p>

        </div>

        <div class="encargado-show-count">

            {{ $encargado->estudiantes->count() }}

            {{ $encargado->estudiantes->count() == 1 ? 'estudiante' : 'estudiantes' }}

        </div>

    </div>

    <div class="encargado-show-table-container">

        <table class="encargado-show-table">

            <thead>

                <tr>

                    <th>Código</th>
                    <th>Estudiante</th>
                    <th>Grado</th>
                    <th>Parentesco</th>
                    <th>Principal</th>

                    <th class="encargado-show-actions-header">
                        Acciones
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($encargado->estudiantes as $estudiante)

                    <tr>

                        <td>
                            <strong>
                                {{ $estudiante->codigo }}
                            </strong>
                        </td>

                        <td>

                            <div class="encargado-show-student">

                                <div class="encargado-show-student-avatar">
                                    {{ strtoupper(substr($estudiante->nombre, 0, 1)) }}
                                </div>

                                <div>

                                    <div class="encargado-show-student-name">
                                        {{ $estudiante->nombre }}
                                        {{ $estudiante->apellido }}
                                    </div>

                                </div>

                            </div>

                        </td>

                        <td>
                            {{ $estudiante->grado }}
                            {{ $estudiante->seccion }}
                        </td>

                        <td>
                            {{ $estudiante->pivot->parentesco }}
                        </td>

                        <td>

                            @if($estudiante->pivot->principal)

                                <span class="badge badge-success">
                                    Principal
                                </span>

                            @else

                                <span class="badge">
                                    Secundario
                                </span>

                            @endif

                        </td>

                        <td class="encargado-show-actions-cell">

                            <div class="encargado-show-actions">

                                <form
                                    action="{{ route('encargados.estudiantes.quitar', [$encargado, $estudiante]) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Desea desvincular este estudiante?')"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="encargado-show-action-delete"
                                    >
                                        Desvincular
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="6"
                            class="encargado-show-empty"
                        >

                            <div class="encargado-show-empty-icon">
                                —
                            </div>

                            <strong>
                                No hay estudiantes asociados
                            </strong>

                            <p>
                                Utiliza el formulario anterior para asociar
                                un estudiante con este encargado.
                            </p>

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<style>

.encargado-show-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 22px;
}

.encargado-show-header h1 {
    margin: 0 0 5px;
    color: #111827;
    font-size: 25px;
}

.encargado-show-header p {
    margin: 0;
    color: #6b7280;
    font-size: 13px;
}

.encargado-show-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.encargado-show-btn {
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

.encargado-show-btn-primary {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff;
}

.encargado-show-btn-primary:hover {
    background: #1d4ed8;
}

.encargado-show-btn-secondary {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151;
}

.encargado-show-btn-secondary:hover {
    background: #f9fafb;
}

.encargado-show-card {
    overflow: hidden;
    margin-bottom: 20px;
}

.encargado-show-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 19px 22px;
    border-bottom: 1px solid #e5e7eb;
}

.encargado-show-card-header h2 {
    margin: 0 0 4px;
    color: #111827;
    font-size: 16px;
}

.encargado-show-card-header p {
    margin: 0;
    color: #6b7280;
    font-size: 11px;
}

.encargado-show-card-body {
    padding: 22px;
}

.encargado-show-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    padding-bottom: 22px;
    margin-bottom: 22px;
    border-bottom: 1px solid #e5e7eb;
}

.encargado-show-avatar {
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

.encargado-show-name {
    color: #111827;
    font-size: 18px;
    font-weight: 700;
}

.encargado-show-contact {
    margin-top: 4px;
    color: #6b7280;
    font-size: 12px;
}

.encargado-show-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.encargado-show-info-item {
    padding: 15px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f9fafb;
}

.encargado-show-info-label {
    margin-bottom: 6px;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.encargado-show-info-value {
    color: #111827;
    font-size: 13px;
    font-weight: 600;
    word-break: break-word;
}

.encargado-show-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.encargado-show-form-group {
    min-width: 0;
    position: relative;
}

.encargado-show-form-group label {
    display: block;
    margin-bottom: 6px;
    color: #374151;
    font-size: 12px;
    font-weight: 700;
}

.encargado-show-form-group input {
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

.encargado-show-form-group input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
}

.encargado-show-search-results {
    display: none;
    position: absolute;
    top: calc(100% + 2px);
    left: 0;
    right: 0;
    z-index: 100;
    max-height: 250px;
    overflow-y: auto;
    background: #ffffff;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, .10);
}

.encargado-show-search-option {
    padding: 11px 12px;
    color: #374151;
    font-size: 12px;
    cursor: pointer;
    border-bottom: 1px solid #f1f5f9;
    transition: .15s;
}

.encargado-show-search-option:last-child {
    border-bottom: none;
}

.encargado-show-search-option:hover {
    background: #eff6ff;
    color: #1d4ed8;
}

.encargado-show-search-option strong {
    color: #2563eb;
}

.encargado-show-selected {
    display: block;
    margin-top: 6px;
    color: #16a34a;
    font-size: 11px;
    font-weight: 600;
}

.encargado-show-error {
    display: block;
    margin-top: 5px;
    color: #dc2626;
    font-size: 10px;
}

.encargado-show-principal {
    margin-top: 18px;
    padding: 13px 15px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f9fafb;
}

.encargado-show-principal label {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #374151;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}

.encargado-show-principal input {
    width: 16px;
    height: 16px;
    margin: 0;
    cursor: pointer;
}

.encargado-show-principal p {
    margin: 6px 0 0 24px;
    color: #6b7280;
    font-size: 10px;
}

.encargado-show-form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 18px;
}

.encargado-show-alert {
    margin-bottom: 20px;
    padding: 13px 15px;
    border-radius: 8px;
    font-size: 12px;
}

.encargado-show-alert-success {
    border: 1px solid #bbf7d0;
    background: #f0fdf4;
    color: #166534;
}

.encargado-show-alert-danger {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #991b1b;
}

.encargado-show-alert ul {
    margin: 7px 0 0;
    padding-left: 18px;
}

.encargado-show-count {
    padding: 6px 10px;
    border-radius: 20px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.encargado-show-table-container {
    width: 100%;
    overflow-x: auto;
}

.encargado-show-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}

.encargado-show-table th {
    padding: 12px 16px;
    border-bottom: 1px solid #e5e7eb;
    background: #f9fafb;
    color: #6b7280;
    font-size: 10px;
    font-weight: 700;
    text-align: left;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.encargado-show-table td {
    padding: 13px 16px;
    border-bottom: 1px solid #f1f5f9;
    color: #374151;
    font-size: 12px;
    vertical-align: middle;
}

.encargado-show-table tbody tr:hover {
    background: #fafafa;
}

.encargado-show-student {
    display: flex;
    align-items: center;
    gap: 9px;
}

.encargado-show-student-avatar {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #f3f4f6;
    color: #374151;
    font-size: 11px;
    font-weight: 700;
}

.encargado-show-student-name {
    color: #111827;
    font-weight: 600;
}

.encargado-show-actions-header {
    width: 120px;
    text-align: center !important;
}

.encargado-show-actions-cell {
    width: 120px;
    text-align: center;
}

.encargado-show-actions {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
}

.encargado-show-actions form {
    margin: 0;
}

.encargado-show-action-delete {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 30px;
    padding: 0 10px;
    border: 1px solid #fecaca;
    border-radius: 6px;
    background: #ffffff;
    color: #dc2626;
    font-family: Arial, Helvetica, sans-serif;
    font-size: 10px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    transition: .2s;
}

.encargado-show-action-delete:hover {
    background: #fef2f2;
}

.encargado-show-info-value .badge,
.encargado-show-table .badge {
    font-size: 10px;
}

.encargado-show-empty {
    padding: 45px 20px !important;
    text-align: center;
}

.encargado-show-empty-icon {
    margin-bottom: 8px;
    color: #9ca3af;
    font-size: 25px;
}

.encargado-show-empty strong {
    display: block;
    color: #374151;
    font-size: 13px;
}

.encargado-show-empty p {
    margin: 5px 0 0;
    color: #9ca3af;
    font-size: 11px;
}

@media (max-width: 700px) {

    .encargado-show-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .encargado-show-header-actions {
        width: 100%;
    }

    .encargado-show-header-actions .encargado-show-btn {
        flex: 1;
    }

    .encargado-show-info-grid {
        grid-template-columns: 1fr;
    }

    .encargado-show-form-grid {
        grid-template-columns: 1fr;
    }

    .encargado-show-form-actions {
        justify-content: stretch;
    }

    .encargado-show-form-actions .encargado-show-btn {
        width: 100%;
    }

    .encargado-show-card-body {
        padding: 17px;
    }

    .encargado-show-card-header {
        align-items: flex-start;
    }

}

</style>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const formulario = document.querySelector('.encargado-show-form');
    const buscador = document.getElementById('buscar_estudiante');
    const estudianteId = document.getElementById('estudiante_id');
    const resultados = document.getElementById('resultados_estudiantes');
    const seleccionado = document.getElementById('estudiante_seleccionado');

    if (!formulario || !buscador || !estudianteId || !resultados) {
        return;
    }

    const opciones = Array.from(
        resultados.querySelectorAll('.encargado-show-search-option')
    );

    buscador.addEventListener('input', function () {

        const busqueda = this.value.toLowerCase().trim();

        estudianteId.value = '';
        seleccionado.textContent = '';
        resultados.innerHTML = '';

        if (busqueda.length === 0) {
            resultados.style.display = 'none';
            return;
        }

        const encontrados = opciones.filter(function (opcion) {
            return opcion.dataset.text.includes(busqueda);
        });

        if (encontrados.length === 0) {

            resultados.innerHTML = `
                <div class="encargado-show-search-option">
                    No se encontraron estudiantes.
                </div>
            `;

            resultados.style.display = 'block';
            return;
        }

        encontrados.forEach(function (opcion) {

            const elemento = opcion.cloneNode(true);

            elemento.addEventListener('click', function () {

                estudianteId.value = this.dataset.id;
                buscador.value = this.dataset.label;
                seleccionado.textContent = 'Estudiante seleccionado correctamente.';

                resultados.style.display = 'none';

            });

            resultados.appendChild(elemento);

        });

        resultados.style.display = 'block';

    });

    buscador.addEventListener('focus', function () {

        if (this.value.trim() !== '') {
            this.dispatchEvent(new Event('input'));
        }

    });

    document.addEventListener('click', function (event) {

        if (
            !buscador.contains(event.target) &&
            !resultados.contains(event.target)
        ) {
            resultados.style.display = 'none';
        }

    });

    formulario.addEventListener('submit', function (event) {

        if (!estudianteId.value) {

            event.preventDefault();

            alert('Debes buscar y seleccionar un estudiante.');

            buscador.focus();

        }

    });

    if (estudianteId.value) {
        seleccionado.textContent = 'Estudiante seleccionado correctamente.';
    }

});
</script>

@endsection