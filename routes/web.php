<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\EncargadoController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\ExportacionController;
use App\Http\Controllers\MarcadorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:administrador,director,docente'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::post('/preferencias/tema', function (Request $request) {
        $datos = $request->validate([
            'modo_nocturno' => ['required', 'boolean'],
        ]);

        $request->user()->update([
            'modo_nocturno' => $datos['modo_nocturno'],
        ]);

        return back();
    })->name('tema.update');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{user}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])->name('usuarios.destroy');
});

Route::resource('estudiantes', EstudianteController::class)
    ->middleware(['auth', 'role:administrador,director,docente']);

Route::resource('encargados', EncargadoController::class)
    ->middleware(['auth', 'role:administrador,director']);

Route::post('/encargados/{encargado}/estudiantes', [EncargadoController::class, 'asignarEstudiante'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('encargados.estudiantes.asignar');

Route::delete('/encargados/{encargado}/estudiantes/{estudiante}', [EncargadoController::class, 'quitarEstudiante'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('encargados.estudiantes.quitar');

Route::resource('marcadores', MarcadorController::class)
    ->parameters(['marcadores' => 'marcador'])
    ->middleware(['auth', 'role:administrador']);

Route::middleware(['auth', 'role:administrador,docente'])->group(function () {
    Route::get('/asistencia/entradas', function () {
        return view('asistencia.entradas');
    })->name('asistencia.entradas');

    Route::post('/asistencia/entradas/registrar', [AsistenciaController::class, 'registrarEntrada'])
        ->name('asistencia.entradas.registrar');

    Route::get('/asistencia/salidas', function () {
        return view('asistencia.salidas');
    })->name('asistencia.salidas');

    Route::post('/asistencia/salidas/registrar', [AsistenciaController::class, 'registrarSalida'])
        ->name('asistencia.salidas.registrar');

    Route::get('/asistencia/marcador', function () {
        return redirect()->route('asistencia.entradas');
    })->name('asistencia.marcador');
});

Route::get('/asistencias', [AsistenciaController::class, 'index'])
    ->middleware(['auth', 'role:administrador,director,docente'])
    ->name('asistencias.index');

Route::get('/asistencias/{asistencia}', [AsistenciaController::class, 'show'])
    ->middleware(['auth', 'role:administrador,director,docente'])
    ->name('asistencias.show');

Route::get('/asistencias/{asistencia}/edit', [AsistenciaController::class, 'edit'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('asistencias.edit');

Route::put('/asistencias/{asistencia}', [AsistenciaController::class, 'update'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('asistencias.update');

Route::delete('/asistencias/{asistencia}', [AsistenciaController::class, 'destroy'])
    ->middleware(['auth', 'role:administrador'])
    ->name('asistencias.destroy');

Route::middleware(['auth', 'role:administrador,director,docente'])->group(function () {
    Route::get('/exportar/estudiantes', [ExportacionController::class, 'estudiantes'])
        ->name('exportar.estudiantes');

    Route::get('/exportar/asistencias', [ExportacionController::class, 'asistencias'])
        ->name('exportar.asistencias');
});

Route::middleware(['auth', 'role:administrador,director'])->group(function () {
    Route::get('/exportar/encargados', [ExportacionController::class, 'encargados'])
        ->name('exportar.encargados');

    Route::get('/exportar/reporte-general', [ExportacionController::class, 'reporteGeneral'])
        ->name('exportar.reporte-general');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/exportar/usuarios', [ExportacionController::class, 'usuarios'])
        ->name('exportar.usuarios');
});

Route::get('/configuracion', [ConfiguracionController::class, 'index'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('configuracion.index');

Route::put('/configuracion', [ConfiguracionController::class, 'update'])
    ->middleware(['auth', 'role:administrador,director'])
    ->name('configuracion.update');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';