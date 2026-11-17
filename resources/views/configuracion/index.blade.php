@extends('layouts.app')

@section('content')

<div class="configuracion-page">

    <div class="configuracion-header">
        <div>
            <h1>Configuración</h1>
            <p>Configura los parámetros utilizados para el registro de asistencia.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="configuracion-alert configuracion-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="configuracion-alert configuracion-alert-error">
            <strong>Revisa los siguientes datos:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="configuracion-card">

        <div class="configuracion-card-header">
            <div>
                <h2>Horario de asistencia</h2>
                <p>
                    Estos valores determinan cuándo una entrada se considera
                    presente o tarde.
                </p>
            </div>
        </div>

        <form
            method="POST"
            action="{{ route('configuracion.update') }}"
        >
            @csrf
            @method('PUT')

            <div class="configuracion-grid">

                <div class="configuracion-field">
                    <label for="hora_entrada">
                        Hora de entrada
                    </label>

                    <input
                        type="time"
                        id="hora_entrada"
                        name="hora_entrada"
                        value="{{ old('hora_entrada', $horaEntrada?->valor ?? '07:00') }}"
                        required
                    >

                    <span>
                        Hora a partir de la cual comienza el horario escolar.
                    </span>
                </div>

                <div class="configuracion-field">
                    <label for="tolerancia_entrada">
                        Tolerancia
                    </label>

                    <div class="configuracion-input-group">
                        <input
                            type="number"
                            id="tolerancia_entrada"
                            name="tolerancia_entrada"
                            value="{{ old('tolerancia_entrada', $tolerancia?->valor ?? 10) }}"
                            min="0"
                            max="120"
                            required
                        >

                        <span>minutos</span>
                    </div>

                    <span>
                        Tiempo adicional permitido antes de marcar como tarde.
                    </span>
                </div>

            </div>

            <div class="configuracion-info">
                <strong>Instrucciones:</strong>

                <p>
                    Tiene una hora de entrada para registrar el marcaje, una vez se exceda la tolerancia permitida esta sera tomada como entrada tarde.
                </p>
            </div>

            <div class="configuracion-actions">
                <button type="submit" class="configuracion-button">
                    Guardar configuración
                </button>
            </div>

        </form>

    </div>

</div>

<style>

.configuracion-page {
    max-width: 1100px;
    margin: 0 auto;
}

.configuracion-header {
    margin-bottom: 25px;
}

.configuracion-header h1 {
    margin: 0;
    font-size: 30px;
    font-weight: 700;
}

.configuracion-header p {
    margin: 8px 0 0;
    font-size: 15px;
    color: #64748b;
}

.configuracion-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(15, 23, 42, 0.05);
}

.configuracion-card-header {
    padding: 25px 30px;
    border-bottom: 1px solid #e2e8f0;
}

.configuracion-card-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
}

.configuracion-card-header p {
    margin: 7px 0 0;
    color: #64748b;
    font-size: 14px;
}

.configuracion-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 25px;
    padding: 30px;
}

.configuracion-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.configuracion-field label {
    font-size: 15px;
    font-weight: 600;
}

.configuracion-field input {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 16px;
    background: #ffffff;
}

.configuracion-field input:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.configuracion-field > span {
    font-size: 13px;
    color: #64748b;
}

.configuracion-input-group {
    display: flex;
    align-items: center;
    gap: 10px;
}

.configuracion-input-group input {
    flex: 1;
}

.configuracion-input-group span {
    font-size: 14px;
    color: #475569;
}

.configuracion-info {
    margin: 0 30px 30px;
    padding: 18px 20px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}

.configuracion-info strong {
    font-size: 14px;
}

.configuracion-info p {
    margin: 7px 0 0;
    font-size: 14px;
    line-height: 1.6;
    color: #475569;
}

.configuracion-actions {
    padding: 20px 30px;
    border-top: 1px solid #e2e8f0;
    display: flex;
    justify-content: flex-end;
}

.configuracion-button {
    border: none;
    border-radius: 8px;
    padding: 12px 20px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    background: #2563eb;
    color: #ffffff;
}

.configuracion-button:hover {
    opacity: 0.9;
}

.configuracion-alert {
    padding: 14px 18px;
    border-radius: 9px;
    margin-bottom: 20px;
    font-size: 14px;
}

.configuracion-alert-success {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
}

.configuracion-alert-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.configuracion-alert ul {
    margin: 8px 0 0;
    padding-left: 20px;
}

@media (max-width: 700px) {

    .configuracion-grid {
        grid-template-columns: 1fr;
    }

    .configuracion-card-header,
    .configuracion-grid {
        padding: 20px;
    }

    .configuracion-info {
        margin: 0 20px 20px;
    }

    .configuracion-actions {
        padding: 18px 20px;
    }

    .configuracion-button {
        width: 100%;
    }
}

</style>

@endsection