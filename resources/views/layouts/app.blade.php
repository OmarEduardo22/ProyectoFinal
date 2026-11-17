
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Sistema de Asistencia')
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        body {
            min-height: 100vh;
            font-size: 18px !important;
        }

        .app-container {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            width: 250px;
            min-width: 250px;
            min-height: 100vh;
            background: #111827;
            color: #ffffff;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid #374151;
        }

        .sidebar-header h2 {
            margin: 0;
            font-size: 22px !important;
            font-weight: 700;
        }

        .sidebar-header p {
            margin: 6px 0 0;
            color: #9ca3af;
            font-size: 14px !important;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 12px;
        }

        .nav-title {
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0 10px;
            margin-bottom: 9px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 13px;
            margin-bottom: 4px;
            border-radius: 7px;
            color: #d1d5db;
            text-decoration: none;
            font-size: 17px !important;
            transition: all .2s ease;
            gap: 12px;
        }

        .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 25px;
            min-width: 25px;
            font-size: 19px;
        }

        .nav-link:hover {
            background: #1f2937;
            color: #ffffff;
        }

        .nav-link.active {
            background: #2563eb;
            color: #ffffff;
        }

        .sidebar-footer {
            padding: 14px 12px;
            border-top: 1px solid #374151;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            width: 100%;
            padding: 12px 13px;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: #fca5a5;
            font-family: Arial, Helvetica, sans-serif;
            text-align: left;
            cursor: pointer;
            transition: all .2s ease;
            gap: 12px;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, .18);
            color: #ffffff;
        }

        .main-container {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        .topbar {
            min-height: 70px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 30px;
            gap: 15px;
        }

        .topbar-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-name {
            font-size: 15px !important;
            font-weight: 600;
            color: #374151;
        }

        .user-role {
            font-size: 13px !important;
            color: #6b7280;
        }

        .btn-logout-top {
            padding: 8px 14px;
            border: 1px solid #fecaca;
            border-radius: 7px;
            background: #fef2f2;
            color: #dc2626;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px !important;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s ease;
        }

        .btn-logout-top:hover {
            background: #fee2e2;
        }

        .theme-form {
            margin: 0;
        }

        .theme-toggle {
            min-height: 40px;
            padding: 8px 13px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            color: #374151;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 15px !important;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s ease;
            white-space: nowrap;
        }

        .theme-toggle:hover {
            background: #e5e7eb;
        }

        .content {
            width: 100%;
            padding: 30px;
        }

        .page-container {
            width: 100%;
            max-width: 100%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 25px;
            gap: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 32px !important;
            font-weight: 700;
            color: #111827;
        }

        .page-description {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 18px !important;
        }

        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
        }

        .card-body {
            padding: 22px;
        }

        .table-container {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 1100px;
            border-collapse: collapse;
            table-layout: auto;
        }

        th {
            padding: 15px 16px;
            text-align: left;
            font-size: 16px !important;
            font-weight: 700;
            color: #4b5563;
            background: #f9fafb;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 16px;
            font-size: 17px !important;
            color: #374151;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 40px;
            padding: 0 16px;
            border-radius: 7px;
            border: 1px solid transparent;
            text-decoration: none;
            font-size: 17px !important;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: all .2s ease;
        }

        .btn-primary {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #ffffff;
            color: #374151;
            border-color: #d1d5db;
        }

        .btn-secondary:hover {
            background: #f9fafb;
        }

        .btn-danger {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
        }

        .btn-danger:hover {
            background: #b91c1c;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-label {
            font-size: 17px !important;
            font-weight: 600;
            color: #374151;
        }

        .form-control {
            width: 100%;
            min-height: 42px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            background: #ffffff;
            color: #111827;
            font-size: 17px !important;
            outline: none;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
        }

        .form-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 20px;
        }

        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 11px;
            border-radius: 999px;
            font-size: 14px !important;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-success {
            color: #166534;
            background: #dcfce7;
        }

        .badge-danger {
            color: #991b1b;
            background: #fee2e2;
        }

        .badge-warning {
            color: #92400e;
            background: #fef3c7;
        }

        .actions-cell {
            width: 290px !important;
            min-width: 290px !important;
            max-width: 290px !important;
            padding-left: 14px !important;
            padding-right: 14px !important;
            white-space: nowrap !important;
        }

        .actions-header {
            width: 290px !important;
            min-width: 290px !important;
            max-width: 290px !important;
            white-space: nowrap !important;
        }

        .action-buttons {
            display: grid !important;
            grid-template-columns: 65px 75px 85px !important;
            grid-template-rows: 36px !important;
            column-gap: 8px !important;
            align-items: center !important;
            justify-content: start !important;
            width: 241px !important;
            min-width: 241px !important;
            max-width: 241px !important;
            height: 36px !important;
            min-height: 36px !important;
            max-height: 36px !important;
            margin: 0 !important;
            padding: 0 !important;
            white-space: nowrap !important;
        }

        .action-buttons > a:nth-child(1) {
            grid-column: 1 !important;
            grid-row: 1 !important;
        }

        .action-buttons > a:nth-child(2) {
            grid-column: 2 !important;
            grid-row: 1 !important;
        }

        .action-buttons > form {
            grid-column: 3 !important;
            grid-row: 1 !important;
            display: block !important;
            width: 85px !important;
            min-width: 85px !important;
            max-width: 85px !important;
            height: 36px !important;
            min-height: 36px !important;
            max-height: 36px !important;
            margin: 0 !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        .action-btn {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: none !important;
            height: 36px !important;
            min-height: 36px !important;
            max-height: 36px !important;
            padding: 0 8px !important;
            margin: 0 !important;
            box-sizing: border-box !important;
            border-radius: 7px !important;
            font-family: Arial, Helvetica, sans-serif !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            line-height: 1 !important;
            text-align: center !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            cursor: pointer !important;
            transition: all .2s ease !important;
        }

        .action-btn.view {
            color: #2563eb !important;
            border: 1px solid #bfdbfe !important;
            background: #eff6ff !important;
        }

        .action-btn.view:hover {
            background: #dbeafe !important;
        }

        .action-btn.edit {
            color: #b45309 !important;
            border: 1px solid #fde68a !important;
            background: #fffbeb !important;
        }

        .action-btn.edit:hover {
            background: #fef3c7 !important;
        }

        .action-btn.delete {
            color: #dc2626 !important;
            border: 1px solid #fecaca !important;
            background: #fef2f2 !important;
        }

        .action-btn.delete:hover {
            background: #fee2e2 !important;
        }

        .action-buttons form,
        .action-buttons form button {
            box-sizing: border-box !important;
        }

        .action-buttons form button {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 17px !important;
            font-weight: 500;
        }

        .alert-success {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .pagination-container {
            padding: 18px 20px;
            border-top: 1px solid #e5e7eb;
        }

        p,
        span,
        label,
        li,
        small,
        strong,
        div {
            font-size: 18px;
        }

        h1 {
            font-size: 32px !important;
        }

        h2 {
            font-size: 26px !important;
        }

        h3 {
            font-size: 22px !important;
        }

        h4 {
            font-size: 20px !important;
        }

        input,
        select,
        textarea {
            font-size: 17px !important;
        }

        .form-select {
            font-size: 17px !important;
        }

        label {
            font-size: 17px !important;
        }

        button {
            font-size: 17px !important;
        }

        .pagination,
        .pagination a,
        .pagination span {
            font-size: 16px !important;
        }

        small {
            font-size: 15px !important;
        }

        .estudiantes-index-table td {
            font-size: 18px !important;
        }

        .estudiantes-index-table td strong,
        .estudiantes-index-table td a {
            font-size: 19px !important;
        }

        .encargados-index-table td {
            font-size: 18px !important;
        }

        .encargados-index-table td strong,
        .encargados-index-table td a {
            font-size: 19px !important;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .main-container {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-width: 100%;
                min-height: auto;
            }

            .main-container {
                margin-left: 0;
                width: 100%;
            }

            .app-container {
                display: block;
            }

            .topbar {
                padding: 12px 15px;
                flex-wrap: wrap;
                height: auto;
            }

            .topbar-title {
                width: 100%;
            }

            .user-info {
                width: 100%;
                flex-wrap: wrap;
                gap: 10px;
            }

            .content {
                padding: 15px;
            }

            .theme-toggle {
                padding: 8px 10px;
            }
        }

        body.dark-mode {
            background: #111827 !important;
            color: #e5e7eb !important;
        }

        body.dark-mode .main-container,
        body.dark-mode .content {
            background: #111827 !important;
            color: #e5e7eb !important;
        }

        body.dark-mode .topbar {
            background: #1f2937 !important;
            border-color: #374151 !important;
        }

        body.dark-mode .topbar-title,
        body.dark-mode .user-name,
        body.dark-mode .page-title,
        body.dark-mode h1,
        body.dark-mode h2,
        body.dark-mode h3,
        body.dark-mode h4 {
            color: #f9fafb !important;
        }

        body.dark-mode .user-role,
        body.dark-mode .page-description {
            color: #9ca3af !important;
        }

        body.dark-mode .card,
        body.dark-mode .card-body {
            background: #1f2937 !important;
            border-color: #374151 !important;
            color: #e5e7eb !important;
        }

        body.dark-mode table {
            background: #1f2937 !important;
        }

        body.dark-mode th {
            background: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode td {
            background: #1f2937 !important;
            color: #e5e7eb !important;
            border-color: #374151 !important;
        }

        body.dark-mode tbody tr:hover,
        body.dark-mode tbody tr:hover td {
            background: #374151 !important;
        }

        body.dark-mode .form-control,
        body.dark-mode input,
        body.dark-mode select,
        body.dark-mode textarea {
            background: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode input::placeholder,
        body.dark-mode textarea::placeholder {
            color: #9ca3af !important;
        }

        body.dark-mode .form-label,
        body.dark-mode label {
            color: #e5e7eb !important;
        }

        body.dark-mode .btn-secondary {
            background: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode .btn-secondary:hover {
            background: #4b5563 !important;
        }

        body.dark-mode .pagination-container {
            background: #1f2937 !important;
            border-color: #374151 !important;
            color: #e5e7eb !important;
        }

        body.dark-mode .pagination a,
        body.dark-mode .pagination span {
            color: #e5e7eb !important;
        }

        body.dark-mode .action-btn.view {
            background: #1e3a5f !important;
            color: #93c5fd !important;
            border-color: #1d4ed8 !important;
        }

        body.dark-mode .action-btn.edit {
            background: #422006 !important;
            color: #fcd34d !important;
            border-color: #92400e !important;
        }

        body.dark-mode .action-btn.delete {
            background: #450a0a !important;
            color: #fca5a5 !important;
            border-color: #991b1b !important;
        }

        body.dark-mode .alert-success {
            background: #064e3b !important;
            color: #a7f3d0 !important;
            border-color: #047857 !important;
        }

        body.dark-mode .alert-error {
            background: #450a0a !important;
            color: #fecaca !important;
            border-color: #991b1b !important;
        }

        body.dark-mode .badge-success {
            background: #064e3b !important;
            color: #a7f3d0 !important;
        }

        body.dark-mode .badge-danger {
            background: #450a0a !important;
            color: #fecaca !important;
        }

        body.dark-mode .badge-warning {
            background: #451a03 !important;
            color: #fcd34d !important;
        }

        body.dark-mode .btn-logout-top {
            background: #450a0a !important;
            color: #fca5a5 !important;
            border-color: #991b1b !important;
        }

        body.dark-mode .theme-toggle {
            background: #374151 !important;
            color: #f9fafb !important;
            border-color: #4b5563 !important;
        }

        body.dark-mode .theme-toggle:hover {
            background: #4b5563 !important;
        }

        body.dark-mode hr {
            border-color: #374151 !important;
        }

        body.dark-mode .bg-white {
            background: #1f2937 !important;
        }

        body.dark-mode .text-gray-500,
        body.dark-mode .text-gray-600,
        body.dark-mode .text-gray-700 {
            color: #d1d5db !important;
        }

        body.dark-mode .border-gray-200,
        body.dark-mode .border-gray-300 {
            border-color: #374151 !important;
        }
        
    </style>
</head>

<body class="{{ auth()->user()->modo_nocturno ? 'dark-mode' : '' }}">

<div class="app-container">

    <aside class="sidebar">

        <div class="sidebar-header">
            <h2>
                Sistema de Asistencia
            </h2>

            <p>
                Control estudiantil
            </p>
        </div>

        <nav class="sidebar-nav">

            <div class="nav-title">
                Principal
            </div>

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'director' ||
                auth()->user()->rol === 'docente'
            )
                <a
                    href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                >
                    <span class="nav-icon">📊</span>
                    Dashboard
                </a>
            @endif

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'director' ||
                auth()->user()->rol === 'docente'
            )
                <a
                    href="{{ route('estudiantes.index') }}"
                    class="nav-link {{ request()->routeIs('estudiantes.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">🎓</span>
                    Estudiantes
                </a>
            @endif

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'director'
            )
                <a
                    href="{{ route('encargados.index') }}"
                    class="nav-link {{ request()->routeIs('encargados.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">👨‍👩‍👧</span>
                    Encargados
                </a>
            @endif

            @if(auth()->user()->rol === 'administrador')
                <a
                    href="{{ route('marcadores.index') }}"
                    class="nav-link {{ request()->routeIs('marcadores.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">📍</span>
                    Marcadores
                </a>
            @endif

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'docente'
            )
                <a
                    href="{{ route('asistencia.marcador') }}"
                    class="nav-link {{ request()->routeIs('asistencia.marcador') ? 'active' : '' }}"
                >
                    <span class="nav-icon">📝</span>
                    Registrar asistencia
                </a>
            @endif

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'director' ||
                auth()->user()->rol === 'docente'
            )
                <a
                    href="{{ route('asistencias.index') }}"
                    class="nav-link {{ request()->routeIs('asistencias.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">📋</span>
                    Historial de asistencia
                </a>
            @endif

            @if(
                auth()->user()->rol === 'administrador' ||
                auth()->user()->rol === 'director'
            )
                <a
                    href="{{ route('configuracion.index') }}"
                    class="nav-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">⚙️</span>
                    Configuración
                </a>
            @endif

            @if(auth()->user()->rol === 'administrador')
                <a
                    href="{{ route('usuarios.index') }}"
                    class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}"
                >
                    <span class="nav-icon">👥</span>
                    Usuarios
                </a>
            @endif

        </nav>

        <div class="sidebar-footer">

            <form
                method="POST"
                action="{{ route('logout') }}"
                onsubmit="return confirm('¿Deseas cerrar sesión?')"
            >
                @csrf

                <button type="submit" class="btn-logout">
                    <span class="nav-icon">🚪</span>
                    Cerrar sesión
                </button>
            </form>

        </div>

    </aside>

    <main class="main-container">

        <header class="topbar">

            <div class="topbar-title">
                Sistema de Asistencia
            </div>

            <div class="user-info">

                <form
                    method="POST"
                    action="{{ route('tema.update') }}"
                    class="theme-form"
                >
                    @csrf

                    <input
                        type="hidden"
                        name="modo_nocturno"
                        value="{{ auth()->user()->modo_nocturno ? 0 : 1 }}"
                    >
                </form>

                <div>
                    <div class="user-name">
                        {{ auth()->user()->name }}
                    </div>

                    <div class="user-role">
                        {{ ucfirst(auth()->user()->rol) }}
                    </div>
                </div>

                <form
                    method="POST"
                    action="{{ route('logout') }}"
                    onsubmit="return confirm('¿Deseas cerrar sesión?')"
                >
                    @csrf

                    <button type="submit" class="btn-logout-top">
                        Salir
                    </button>
                </form>

            </div>

        </header>

        <section class="content">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </section>

    </main>

</div>

</body>

</html>