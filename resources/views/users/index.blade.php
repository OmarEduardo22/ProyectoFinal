@extends('layouts.app')

@section('title', 'Usuarios')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Usuarios</h1>
        <p class="page-description">Administra los usuarios del sistema de asistencia.</p>
    </div>

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">+ Nuevo usuario</a>
</div>

<div class="card">
    <div class="card-body">

        <div class="table-container">
            <table style="min-width:0;">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Creado</th>
                        <th style="width:190px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td><strong>{{ $usuario->name }}</strong></td>
                            <td>{{ $usuario->email }}</td>
                            <td>
                                <span class="badge badge-success">
                                    {{ ucfirst($usuario->rol) }}
                                </span>
                            </td>
                            <td>{{ $usuario->created_at?->format('d/m/Y') }}</td>
                            <td>
                                <div class="usuarios-actions">

                                    {{-- EDITAR --}}
                                    <a href="{{ route('usuarios.edit', $usuario) }}"
                                       class="action-btn edit">
                                        Editar
                                    </a>

                                    {{-- ELIMINAR (no aparece en tu propio usuario) --}}
                                    @if($usuario->id !== auth()->id())
                                        <form action="{{ route('usuarios.destroy', $usuario) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Está seguro de eliminar este usuario?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete">
                                                Eliminar
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:40px; color:#6b7280;">
                                No hay usuarios registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-container">
            {{ $usuarios->links() }}
        </div>

    </div>
</div>

<style>
.usuarios-actions {
    display: grid;
    grid-template-columns: 75px 85px;
    grid-template-rows: 36px;
    column-gap: 8px;
    align-items: center;
    justify-content: start;
    width: 168px;
    height: 36px;
}

.usuarios-actions form {
    margin: 0;
    padding: 0;
    width: 85px;
    height: 36px;
}
</style>

@endsection