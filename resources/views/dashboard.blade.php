@extends('layouts.app')

@section('content')

<style>
    .dashboard-container {
        padding: 30px;
        max-width: 1600px;
        margin: 0 auto;
    }

    .dashboard-header {
        margin-bottom: 30px;
    }

    .dashboard-header h1 {
        font-size: 30px;
        font-weight: 800;
        color: #111827;
        margin: 0 0 8px;
    }

    .dashboard-header p {
        font-size: 16px;
        color: #6b7280;
        margin: 0;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }

    .stat-title {
        font-size: 15px;
        font-weight: 600;
        color: #6b7280;
    }

    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: 700;
    }

    .icon-blue {
        background: #eff6ff;
        color: #2563eb;
    }

    .icon-green {
        background: #ecfdf5;
        color: #059669;
    }

    .icon-yellow {
        background: #fffbeb;
        color: #d97706;
    }

    .icon-red {
        background: #fef2f2;
        color: #dc2626;
    }

    .stat-value {
        font-size: 32px;
        line-height: 1;
        font-weight: 800;
        color: #111827;
        margin-bottom: 10px;
    }

    .stat-description {
        font-size: 13px;
        color: #9ca3af;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .dashboard-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 24px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
    }

    .card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
        gap: 12px;
    }

    .card-header h2 {
        font-size: 19px;
        font-weight: 750;
        color: #111827;
        margin: 0;
    }

    .card-header span {
        font-size: 13px;
        color: #9ca3af;
    }

    .chart-container {
        position: relative;
        height: 320px;
    }

    .chart-container-small {
        position: relative;
        height: 320px;
    }

    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .grade-list {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .grade-item {
        width: 100%;
    }

    .grade-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
    }

    .grade-bar {
        width: 100%;
        height: 10px;
        background: #f3f4f6;
        border-radius: 999px;
        overflow: hidden;
    }

    .grade-progress {
        height: 100%;
        border-radius: 999px;
        background: #2563eb;
        transition: width 1.2s ease;
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
    }

    .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        text-decoration: none;
        color: #374151;
        transition: all 0.2s ease;
        background: #ffffff;
    }

    .quick-action:hover {
        border-color: #2563eb;
        background: #eff6ff;
        transform: translateY(-2px);
    }

    .quick-action-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #eff6ff;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
        flex-shrink: 0;
    }

    .quick-action-text strong {
        display: block;
        font-size: 14px;
        color: #111827;
        margin-bottom: 3px;
    }

    .quick-action-text span {
        font-size: 12px;
        color: #9ca3af;
    }

    .export-card {
        margin-bottom: 25px;
    }

    .export-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .export-action {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 17px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        text-decoration: none;
        background: #ffffff;
        transition: all 0.2s ease;
    }

    .export-action:hover {
        border-color: #2563eb;
        background: #eff6ff;
        transform: translateY(-2px);
    }

    .export-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 20px;
        font-weight: 800;
    }

    .export-text strong {
        display: block;
        color: #111827;
        font-size: 14px;
        margin-bottom: 4px;
    }

    .export-text span {
        color: #9ca3af;
        font-size: 12px;
    }

    .activity-card {
        margin-bottom: 25px;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .activity-table {
        width: 100%;
        border-collapse: collapse;
    }

    .activity-table th {
        text-align: left;
        padding: 13px 12px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        font-weight: 700;
        color: #6b7280;
    }

    .activity-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 14px;
        color: #374151;
    }

    .activity-table tr:last-child td {
        border-bottom: none;
    }

    .student-name {
        font-weight: 650;
        color: #111827;
    }

    .student-code {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 3px;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-present {
        background: #ecfdf5;
        color: #047857;
    }

    .badge-late {
        background: #fffbeb;
        color: #b45309;
    }

    .badge-absent {
        background: #fef2f2;
        color: #b91c1c;
    }

    .empty-state {
        text-align: center;
        padding: 45px 20px;
        color: #9ca3af;
        font-size: 14px;
    }

    .system-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .summary-item {
        padding: 16px;
        background: #f9fafb;
        border-radius: 10px;
    }

    .summary-label {
        display: block;
        font-size: 12px;
        color: #9ca3af;
        margin-bottom: 5px;
    }

    .summary-value {
        font-size: 21px;
        font-weight: 750;
        color: #111827;
    }

    @media (max-width: 1100px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 800px) {
        .bottom-grid {
            grid-template-columns: 1fr;
        }

        .system-summary {
            grid-template-columns: 1fr;
        }

        .export-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .dashboard-container {
            padding: 20px 15px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .quick-actions {
            grid-template-columns: 1fr;
        }

        .export-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-header h1 {
            font-size: 25px;
        }
    }

    .dark-mode .dashboard-card,
    .dark-mode .stat-card {
        background: #1f2937;
        border-color: #374151;
    }

    .dark-mode .dashboard-header h1,
    .dark-mode .stat-value,
    .dark-mode .card-header h2,
    .dark-mode .student-name,
    .dark-mode .quick-action-text strong,
    .dark-mode .export-text strong,
    .dark-mode .summary-value {
        color: #f9fafb;
    }

    .dark-mode .dashboard-header p,
    .dark-mode .stat-title,
    .dark-mode .stat-description,
    .dark-mode .card-header span,
    .dark-mode .grade-info,
    .dark-mode .activity-table th,
    .dark-mode .activity-table td,
    .dark-mode .student-code,
    .dark-mode .summary-label {
        color: #d1d5db;
    }

    .dark-mode .quick-action,
    .dark-mode .export-action {
        background: #111827;
        border-color: #374151;
    }

    .dark-mode .quick-action:hover,
    .dark-mode .export-action:hover {
        background: #1e3a5f;
        border-color: #3b82f6;
    }

    .dark-mode .grade-bar {
        background: #374151;
    }

    .dark-mode .summary-item {
        background: #111827;
    }

    .dark-mode .activity-table th,
    .dark-mode .activity-table td {
        border-color: #374151;
    }
</style>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h1>Panel de control</h1>
        <p>Resumen general del sistema de asistencia estudiantil.</p>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Estudiantes</span>
                <div class="stat-icon icon-blue">👥</div>
            </div>

            <div class="stat-value">
                {{ $estudiantesActivos }}
            </div>

            <div class="stat-description">
                {{ $totalEstudiantes }} registrados en total
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Presentes hoy</span>
                <div class="stat-icon icon-green">✓</div>
            </div>

            <div class="stat-value">
                {{ $presentesHoy }}
            </div>

            <div class="stat-description">
                Estudiantes presentes
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Tardanzas</span>
                <div class="stat-icon icon-yellow">!</div>
            </div>

            <div class="stat-value">
                {{ $tardanzasHoy }}
            </div>

            <div class="stat-description">
                Registros con tardanza hoy
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Pendientes de salida</span>
                <div class="stat-icon icon-red">↗</div>
            </div>

            <div class="stat-value">
                {{ $pendientesSalida }}
            </div>

            <div class="stat-description">
                Aún no registran salida
            </div>
        </div>

    </div>

    <div class="dashboard-grid">

        <div class="dashboard-card">

            <div class="card-header">
                <h2>Asistencia de los últimos 7 días</h2>
                <span>Actividad reciente</span>
            </div>

            <div class="chart-container">
                <canvas id="attendanceChart"></canvas>
            </div>

        </div>

        <div class="dashboard-card">

            <div class="card-header">
                <h2>Estado de hoy</h2>
                <span>Distribución</span>
            </div>

            <div class="chart-container-small">
                <canvas id="statusChart"></canvas>
            </div>

        </div>

    </div>

    <div class="bottom-grid">

        <div class="dashboard-card">

            <div class="card-header">
                <h2>Asistencia por grado</h2>
                <span>Hoy</span>
            </div>

            <div class="grade-list">

                @forelse($asistenciasPorGrado as $grado)

                    @php
                        $maxGrado = $asistenciasPorGrado->max('total') ?: 1;
                        $porcentaje = ($grado->total / $maxGrado) * 100;
                    @endphp

                    <div class="grade-item">

                        <div class="grade-info">
                            <span>{{ $grado->grado ?: 'Sin grado' }}</span>
                            <span>{{ $grado->total }}</span>
                        </div>

                        <div class="grade-bar">
                            <div
                                class="grade-progress"
                                style="width: {{ $porcentaje }}%">
                            </div>
                        </div>

                    </div>

                @empty

                    <div class="empty-state">
                        No hay registros de asistencia para hoy.
                    </div>

                @endforelse

            </div>

        </div>

        <div class="dashboard-card">

            <div class="card-header">
                <h2>Acciones rápidas</h2>
                <span>Accesos</span>
            </div>

            <div class="quick-actions">

                @if(in_array(auth()->user()->rol, ['administrador', 'docente']))
                    <a href="{{ route('asistencia.marcador') }}" class="quick-action">
                        <div class="quick-action-icon">QR</div>
                        <div class="quick-action-text">
                            <strong>Registrar asistencia</strong>
                            <span>Escanear estudiante</span>
                        </div>
                    </a>
                @endif

                <a href="{{ route('estudiantes.create') }}" class="quick-action">
                    <div class="quick-action-icon">+</div>
                    <div class="quick-action-text">
                        <strong>Nuevo estudiante</strong>
                        <span>Registrar estudiante</span>
                    </div>
                </a>

                @if(in_array(auth()->user()->rol, ['administrador', 'director']))
                    <a href="{{ route('encargados.create') }}" class="quick-action">
                        <div class="quick-action-icon">+</div>
                        <div class="quick-action-text">
                            <strong>Nuevo encargado</strong>
                            <span>Registrar responsable</span>
                        </div>
                    </a>
                @endif

                <a href="{{ route('asistencias.index') }}" class="quick-action">
                    <div class="quick-action-icon">≡</div>
                    <div class="quick-action-text">
                        <strong>Historial</strong>
                        <span>Consultar asistencias</span>
                    </div>
                </a>

            </div>

        </div>

    </div>

    <div class="dashboard-card export-card">

        <div class="card-header">
            <div>
                <h2>Exportar reportes</h2>
                <span>Descarga la información del sistema en Excel</span>
            </div>
        </div>

        <div class="export-grid">

            @if(in_array(auth()->user()->rol, ['administrador', 'director', 'docente']))

                <a href="{{ route('exportar.estudiantes') }}" class="export-action">
                    <div class="export-icon">👥</div>
                    <div class="export-text">
                        <strong>Estudiantes</strong>
                        <span>Descargar listado de estudiantes</span>
                    </div>
                </a>

                <a href="{{ route('exportar.asistencias') }}" class="export-action">
                    <div class="export-icon">📋</div>
                    <div class="export-text">
                        <strong>Asistencias</strong>
                        <span>Descargar historial de asistencias</span>
                    </div>
                </a>

            @endif

            @if(in_array(auth()->user()->rol, ['administrador', 'director']))

                <a href="{{ route('exportar.encargados') }}" class="export-action">
                    <div class="export-icon">👨‍👩‍👧</div>
                    <div class="export-text">
                        <strong>Encargados</strong>
                        <span>Descargar encargados y estudiantes relacionados</span>
                    </div>
                </a>

                <a href="{{ route('exportar.reporte-general') }}" class="export-action">
                    <div class="export-icon">📊</div>
                    <div class="export-text">
                        <strong>Reporte general</strong>
                        <span>Descargar estadísticas del sistema</span>
                    </div>
                </a>

            @endif

            @if(auth()->user()->rol === 'administrador')

                <a href="{{ route('exportar.usuarios') }}" class="export-action">
                    <div class="export-icon">🔐</div>
                    <div class="export-text">
                        <strong>Usuarios</strong>
                        <span>Descargar listado de usuarios y roles</span>
                    </div>
                </a>

            @endif

        </div>

    </div>

    <div class="dashboard-card activity-card">

        <div class="card-header">
            <h2>Resumen del sistema</h2>
            <span>Estado actual</span>
        </div>

        <div class="system-summary">

            <div class="summary-item">
                <span class="summary-label">Entradas registradas hoy</span>
                <span class="summary-value">{{ $entradasHoy }}</span>
            </div>

            <div class="summary-item">
                <span class="summary-label">Salidas registradas hoy</span>
                <span class="summary-value">{{ $salidasHoy }}</span>
            </div>

            <div class="summary-item">
                <span class="summary-label">Marcadores activos</span>
                <span class="summary-value">
                    {{ $marcadoresActivos }} / {{ $totalMarcadores }}
                </span>
            </div>

        </div>

    </div>

    <div class="dashboard-card activity-card">

        <div class="card-header">
            <h2>Actividad reciente</h2>
            <a
                href="{{ route('asistencias.index') }}"
                style="font-size:13px; color:#2563eb; text-decoration:none;"
            >
                Ver historial completo →
            </a>
        </div>

        <div class="table-wrapper">

            <table class="activity-table">

                <thead>
                    <tr>
                        <th>Estudiante</th>
                        <th>Fecha</th>
                        <th>Entrada</th>
                        <th>Salida</th>
                        <th>Marcador</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($ultimasAsistencias as $asistencia)

                        <tr>

                            <td>
                                <div class="student-name">
                                    {{ $asistencia->estudiante->nombre }}
                                    {{ $asistencia->estudiante->apellido }}
                                </div>

                                <div class="student-code">
                                    {{ $asistencia->estudiante->codigo }}
                                </div>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($asistencia->fecha)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $asistencia->hora_entrada
                                    ? \Carbon\Carbon::parse($asistencia->hora_entrada)->format('h:i A')
                                    : '--' }}
                            </td>

                            <td>
                                {{ $asistencia->hora_salida
                                    ? \Carbon\Carbon::parse($asistencia->hora_salida)->format('h:i A')
                                    : '--' }}
                            </td>

                            <td>
                                {{ $asistencia->marcador->nombre ?? 'Sin marcador' }}
                            </td>

                            <td>

                                @if($asistencia->estado === 'presente')

                                    <span class="badge badge-present">
                                        Presente
                                    </span>

                                @elseif($asistencia->estado === 'tarde')

                                    <span class="badge badge-late">
                                        Tarde
                                    </span>

                                @else

                                    <span class="badge badge-absent">
                                        Ausente
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    No hay registros de asistencia todavía.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const datosDias = @json($asistenciasPorDia);

        const etiquetas = datosDias.map(item => {
            const fecha = new Date(item.fecha + 'T00:00:00');

            return fecha.toLocaleDateString('es-HN', {
                day: '2-digit',
                month: 'short'
            });
        });

        const presentes = datosDias.map(item => Number(item.presentes));
        const tardanzas = datosDias.map(item => Number(item.tardanzas));

        const attendanceCanvas = document.getElementById('attendanceChart');

        if (attendanceCanvas) {
            new Chart(attendanceCanvas, {
                type: 'line',

                data: {
                    labels: etiquetas,
                    datasets: [
                        {
                            label: 'Presentes',
                            data: presentes,
                            borderWidth: 3,
                            tension: 0.4,
                            fill: false,
                            pointRadius: 4,
                            pointHoverRadius: 7
                        },
                        {
                            label: 'Tardanzas',
                            data: tardanzas,
                            borderWidth: 3,
                            tension: 0.4,
                            fill: false,
                            pointRadius: 4,
                            pointHoverRadius: 7
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,

                    animation: {
                        duration: 1600,
                        easing: 'easeOutQuart'
                    },

                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },

                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                },
                                padding: 20
                            }
                        }
                    },

                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                font: {
                                    size: 13
                                }
                            }
                        },

                        x: {
                            ticks: {
                                font: {
                                    size: 13
                                }
                            }
                        }
                    }
                }
            });
        }

        const statusCanvas = document.getElementById('statusChart');

        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',

                data: {
                    labels: [
                        'Presentes',
                        'Tardanzas',
                        'Ausentes'
                    ],

                    datasets: [
                        {
                            data: [
                                {{ $asistenciaPorEstado['presentes'] }},
                                {{ $asistenciaPorEstado['tardanzas'] }},
                                {{ $asistenciaPorEstado['ausentes'] }}
                            ],
                            borderWidth: 2
                        }
                    ]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',

                    animation: {
                        animateRotate: true,
                        animateScale: true,
                        duration: 1400
                    },

                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 14
                                },
                                padding: 18
                            }
                        }
                    }
                }
            });
        }
    });
</script>

@endsection