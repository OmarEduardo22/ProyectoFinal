@extends('layouts.app')

@section('title', 'Registrar asistencia')

@section('header', 'Control de asistencia')

@section('content')

<div class="page-header">

    <div>

        <h1>Registrar asistencia</h1>

        <p>
            Escanea el código QR del carnet del estudiante para registrar su entrada o salida.
        </p>

    </div>

</div>


<div class="attendance-layout">


    <div class="card scanner-card">

        <div class="scanner-content">

            <div class="scanner-icon">
                QR
            </div>

            <h2>
                Escanear carnet
            </h2>

            <p class="scanner-description">
                Acerque el carnet al lector QR. El código será procesado automáticamente.
            </p>


            <div class="scanner-form">

                <label for="codigo">
                    Código del estudiante
                </label>

                <input
                    type="text"
                    id="codigo"
                    placeholder="Escanea gafete"
                    autocomplete="off"
                    autofocus
                >

            </div>


            <div
                class="scanner-status"
                id="scannerStatus"
            >
                <span class="status-dot"></span>

                Lector listo para escanear
            </div>


            <div class="marker-info">

                <div class="marker-info-icon">
                    ✓
                </div>

                <div>

                    <strong>
                        Marcador activo
                    </strong>

                    <span>
                        MAR-001 · Entrada principal
                    </span>

                </div>

            </div>

        </div>

    </div>


    <div class="card result-card">

        <div class="result-header">

            <div>

                <h2>
                    Resultado
                </h2>

                <p>
                    Información de la última marcación
                </p>

            </div>

            <span
                class="status-badge"
                id="statusBadge"
            >
                Esperando
            </span>

        </div>


        <div id="resultado">

            <div class="empty-result">

                <div class="empty-icon">
                    QR
                </div>

                <h3>
                    Esperando estudiante
                </h3>

                <p>
                    Escanea un carnet para mostrar la información de la asistencia.
                </p>

            </div>

        </div>

    </div>

</div>



<div class="attendance-info">

    <div class="card info-card">

        <div class="info-icon entry">
            →
        </div>

        <div>

            <h3>
                Entrada
            </h3>

            <p>
                La primera lectura del día registra automáticamente la hora de entrada.
            </p>

        </div>

    </div>


    <div class="card info-card">

        <div class="info-icon exit">
            ←
        </div>

        <div>

            <h3>
                Salida
            </h3>

            <p>
                La segunda lectura del mismo estudiante registra la hora de salida.
            </p>

        </div>

    </div>


    <div class="card info-card">

        <div class="info-icon marker">
            ✓
        </div>

        <div>

            <h3>
                Marcador
            </h3>

            <p>
                Este dispositivo está configurado actualmente como MAR-001.
            </p>

        </div>

    </div>

</div>



<div
    class="attendance-toast"
    id="toast"
></div>



<style>


.attendance-layout {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 20px;

    margin-bottom: 20px;

}


.scanner-card {

    min-height: 430px;

    display: flex;

    align-items: center;

    justify-content: center;

    padding: 40px;

}


.scanner-content {

    width: 100%;

    max-width: 520px;

    text-align: center;

}


.scanner-icon {

    width: 78px;

    height: 78px;

    margin: 0 auto 20px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 16px;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    color: #2563eb;

    font-size: 22px;

    font-weight: 800;

}


.scanner-content h2 {

    margin-bottom: 8px;

    color: #111827;

    font-size: 22px;

}


.scanner-description {

    margin-bottom: 28px;

    color: #6b7280;

    font-size: 13px;

    line-height: 1.5;

}


.scanner-form {

    text-align: left;

}


.scanner-form label {

    display: block;

    margin-bottom: 7px;

    color: #374151;

    font-size: 14px;

    font-weight: 700;

}


.scanner-form input {

    width: 100%;

    height: 54px;

    padding: 0 16px;

    border: 1px solid #d1d5db;

    border-radius: 8px;

    background: #ffffff;

    color: #111827;

    font-size: 18px;

    text-align: center;

    outline: none;

    transition: .2s;

}


.scanner-form input:focus {

    border-color: #2563eb;

    box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);

}


.scanner-status {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    margin-top: 15px;

    color: #6b7280;

    font-size: 14px;

}


.status-dot {

    width: 8px;

    height: 8px;

    border-radius: 50%;

    background: #22c55e;

}



.marker-info {

    display: flex;

    align-items: center;

    gap: 12px;

    margin-top: 25px;

    padding: 14px;

    background: #f9fafb;

    border: 1px solid #e5e7eb;

    border-radius: 9px;

    text-align: left;

}


.marker-info-icon {

    width: 34px;

    height: 34px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 8px;

    background: #ecfdf5;

    color: #16a34a;

    font-size: 14px;

    font-weight: 700;

}


.marker-info strong {

    display: block;

    margin-bottom: 3px;

    color: #374151;

    font-size: 14px;

}


.marker-info span {

    display: block;

    color: #6b7280;

    font-size: 13px;

}


.result-card {

    min-height: 430px;

    padding: 25px;

}


.result-header {

    display: flex;

    align-items: center;

    justify-content: space-between;

    gap: 15px;

    padding-bottom: 17px;

    margin-bottom: 20px;

    border-bottom: 1px solid #e5e7eb;

}


.result-header h2 {

    margin-bottom: 4px;

    color: #111827;

    font-size: 20px;

}


.result-header p {

    color: #9ca3af;

    font-size: 14px;

}


.status-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    min-width: 75px;

    padding: 6px 10px;

    border-radius: 20px;

    background: #f3f4f6;

    color: #6b7280;

    font-size: 13px;

    font-weight: 700;

    white-space: nowrap;

}



.empty-result {

    min-height: 315px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    text-align: center;

}


.empty-icon {

    width: 70px;

    height: 70px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 16px;

    border-radius: 50%;

    background: #f3f4f6;

    color: #9ca3af;

    font-size: 18px;

    font-weight: 800;

}


.empty-result h3 {

    margin-bottom: 6px;

    color: #4b5563;

    font-size: 18px;

}


.empty-result p {

    max-width: 270px;

    color: #9ca3af;

    font-size: 14px;

    line-height: 1.5;

}


.student-result {

    padding: 5px 10px;

    text-align: center;

}


.student-avatar {

    width: 72px;

    height: 72px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin: 5px auto 14px;

    border-radius: 50%;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    color: #2563eb;

    font-size: 23px;

    font-weight: 800;

}


.student-result h2 {

    margin-bottom: 4px;

    color: #111827;

    font-size: 24px;

}


.student-code {

    margin-bottom: 16px;

    color: #6b7280;

    font-size: 14px;

}


.attendance-type {

    display: inline-flex;

    align-items: center;

    padding: 8px 16px;

    margin-bottom: 18px;

    border-radius: 20px;

    background: #ecfdf5;

    color: #166534;

    font-size: 14px;

    font-weight: 700;

}


.attendance-type.exit {

    background: #fffbeb;

    color: #92400e;

}


.student-info {

    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 10px;

}


.info-box {

    padding: 12px;

    background: #f9fafb;

    border: 1px solid #e5e7eb;

    border-radius: 8px;

}


.info-box span {

    display: block;

    margin-bottom: 4px;

    color: #9ca3af;

    font-size: 13px;

}


.info-box strong {

    color: #374151;

    font-size: 15px;

}


.time-box {

    margin-top: 10px;

    padding: 13px;

    border-radius: 8px;

    background: #eff6ff;

}


.time-box span {

    display: block;

    margin-bottom: 4px;

    color: #6b7280;

    font-size: 13px;

}


.time-box strong {

    color: #1d4ed8;

    font-size: 24px;

}


.error-result {

    min-height: 315px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    text-align: center;

}


.error-icon {

    width: 60px;

    height: 60px;

    display: flex;

    align-items: center;

    justify-content: center;

    margin-bottom: 15px;

    border-radius: 50%;

    background: #fef2f2;

    border: 1px solid #fecaca;

    color: #dc2626;

    font-size: 24px;

    font-weight: 800;

}


.error-result h3 {

    margin-bottom: 6px;

    color: #991b1b;

    font-size: 18px;

}


.error-result p {

    max-width: 300px;

    color: #6b7280;

    font-size: 14px;

    line-height: 1.5;

}


.attendance-info {

    display: grid;

    grid-template-columns: repeat(3, 1fr);

    gap: 20px;

}


.info-card {

    display: flex;

    align-items: flex-start;

    gap: 13px;

    padding: 18px;

}


.info-icon {

    width: 38px;

    height: 38px;

    flex-shrink: 0;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 9px;

    font-size: 16px;

    font-weight: 800;

}


.info-icon.entry {

    background: #eff6ff;

    color: #2563eb;

}


.info-icon.exit {

    background: #fffbeb;

    color: #d97706;

}


.info-icon.marker {

    background: #ecfdf5;

    color: #16a34a;

}


.info-card h3 {

    margin-bottom: 5px;

    color: #374151;

    font-size: 16px;

}


.info-card p {

    color: #6b7280;

    font-size: 14px;

    line-height: 1.5;

}


.attendance-toast {

    position: fixed;

    top: 85px;

    right: 25px;

    z-index: 1000;

    max-width: 450px;

    padding: 14px 18px;

    border-radius: 8px;

    background: #111827;

    color: #ffffff;

    font-size: 15px;

    opacity: 0;

    transform: translateY(-10px);

    pointer-events: none;

    transition: .25s;

}


.attendance-toast.show {

    opacity: 1;

    transform: translateY(0);

}


@media (max-width: 950px) {

    .attendance-layout {

        grid-template-columns: 1fr;

    }


    .attendance-info {

        grid-template-columns: 1fr;

    }

}


@media (max-width: 600px) {

    .scanner-card {

        padding: 25px 18px;

    }


    .result-card {

        padding: 20px;

    }


    .student-info {

        grid-template-columns: 1fr;

    }


    .result-header {

        align-items: flex-start;

    }

}

</style>



<script>

const input = document.getElementById('codigo');

const resultado = document.getElementById('resultado');

const statusBadge = document.getElementById('statusBadge');

const scannerStatus = document.getElementById('scannerStatus');

const toast = document.getElementById('toast');

let temporizador;

let procesando = false;
let ultimoCodigo = '';
let ultimoEscaneo = 0;
const BLOQUEO_ESCANEO = 3000;


input.addEventListener('input', function () {

    clearTimeout(temporizador);

    const codigo = input.value.trim();


    if (!codigo || procesando) {

        return;

    }


    scannerStatus.innerHTML = `
        <span class="status-dot"></span>
        Procesando código...
    `;


    temporizador = setTimeout(() => {

        registrarAsistencia();

    }, 150);

});


async function registrarAsistencia() {

    const codigo = input.value.trim();


    if (!codigo || procesando) {

        return;

    }


    procesando = true;

    statusBadge.textContent = 'Procesando';


    try {

        const csrf = document.querySelector(
            'meta[name="csrf-token"]'
        );


        if (!csrf) {

            throw new Error(
                'No se encontró el token CSRF.'
            );

        }


        const respuesta = await fetch(
            '{{ route('asistencia.registrar') }}',
            {

                method: 'POST',

                headers: {

                    'Content-Type': 'application/json',

                    'Accept': 'application/json',

                    'X-CSRF-TOKEN':
                        csrf.getAttribute('content'),

                    'X-Requested-With':
                        'XMLHttpRequest'

                },

                body: JSON.stringify({

                    codigo: codigo,

                    marcador_codigo: 'MAR-001'

                })

            }
        );


        let datos;


        try {

            datos = await respuesta.json();

        } catch (error) {

            throw new Error(
                `El servidor respondió con HTTP ${respuesta.status}, pero no devolvió una respuesta válida.`
            );

        }


        console.log(
            'Respuesta del servidor:',
            datos
        );


        if (!respuesta.ok) {

            throw new Error(
                datos.message ||
                `Error del servidor: HTTP ${respuesta.status}`
            );

        }


        if (datos.success) {

            const esEntrada =
                datos.tipo === 'entrada';


            const tipo = esEntrada
                ? 'Entrada'
                : 'Salida';


            const hora = esEntrada
                ? datos.asistencia.hora_entrada
                : datos.asistencia.hora_salida;


            const inicial =
                datos.estudiante.nombre.charAt(0) +
                datos.estudiante.apellido.charAt(0);


            resultado.innerHTML = `

                <div class="student-result">

                    <div class="student-avatar">
                        ${inicial}
                    </div>


                    <h2>
                        ${datos.estudiante.nombre}
                        ${datos.estudiante.apellido}
                    </h2>


                    <div class="student-code">
                        ${datos.estudiante.codigo}
                    </div>


                    <div class="attendance-type ${esEntrada ? '' : 'exit'}">
                        ✓ ${tipo} registrada
                    </div>


                    <div class="student-info">

                        <div class="info-box">

                            <span>
                                Grado
                            </span>

                            <strong>
                                ${datos.estudiante.grado}
                            </strong>

                        </div>


                        <div class="info-box">

                            <span>
                                Sección
                            </span>

                            <strong>
                                ${datos.estudiante.seccion}
                            </strong>

                        </div>

                    </div>


                    <div class="time-box">

                        <span>
                            Hora de ${tipo.toLowerCase()}
                        </span>

                        <strong>
                            ${hora}
                        </strong>

                    </div>

                </div>

            `;


            statusBadge.textContent = tipo;


            scannerStatus.innerHTML = `
                <span class="status-dot"></span>
                Registro realizado correctamente
            `;


            mostrarToast(
                `${tipo} registrada correctamente`
            );


        } else {

            mostrarError(
                datos.message ||
                'No se pudo registrar la asistencia.'
            );

        }


    } catch (error) {

        console.error(
            'Error al registrar asistencia:',
            error
        );


        mostrarError(
            error.message ||
            'No se pudo conectar con el servidor.'
        );


    } finally {

        input.value = '';

        procesando = false;


        setTimeout(() => {

            input.focus();


            scannerStatus.innerHTML = `
                <span class="status-dot"></span>
                Lector listo para escanear
            `;

        }, 300);

    }

}


function mostrarError(mensaje) {

    resultado.innerHTML = `

        <div class="error-result">

            <div class="error-icon">
                !
            </div>


            <h3>
                No se pudo registrar
            </h3>


            <p>
                ${mensaje}
            </p>

        </div>

    `;


    statusBadge.textContent = 'Error';


    scannerStatus.innerHTML = `
        <span class="status-dot"></span>
        Revise el código e intente nuevamente
    `;


    mostrarToast(mensaje);

}


function mostrarToast(mensaje) {

    toast.textContent = mensaje;

    toast.classList.add('show');


    setTimeout(() => {

        toast.classList.remove('show');

    }, 3000);

}


window.addEventListener('load', () => {

    input.focus();

});


document.addEventListener('click', () => {

    input.focus();

});

</script>

@endsection