@php
    $esEntrada = $tipo === 'entrada';
    $titulo = $esEntrada ? 'Registrar entrada' : 'Registrar salida';
    $accion = $esEntrada ? 'entrada' : 'salida';
    $descripcion = $esEntrada
        ? 'Escanea el carnet del estudiante para registrar su entrada.'
        : 'Escanea el carnet del estudiante para registrar su salida.';
@endphp

<div class="page-header">
    <div>
        <h1>{{ $titulo }}</h1>
        <p>{{ $descripcion }}</p>
    </div>
</div>

<div class="attendance-layout">
    <div class="card scanner-card">
        <div class="scanner-content">
            <div class="scanner-icon">QR</div>

            <h2>Escanear carnet</h2>

            <p class="scanner-description">
                Acerque el carnet al lector QR. El código será procesado automáticamente.
            </p>

            <div class="scanner-form">
                <label for="codigo">Código del estudiante</label>

                <input
                    type="text"
                    id="codigo"
                    placeholder="Escanea gafete"
                    autocomplete="off"
                    autofocus
                >
            </div>

            <div class="scanner-status" id="scannerStatus">
                <span class="status-dot"></span>
                Lector listo para escanear
            </div>

            <div class="marker-info">
                <div class="marker-info-icon">✓</div>
                <div>
                    <strong>Marcador activo</strong>
                    <span>MAR-001 · Entrada principal</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card result-card">
        <div class="result-header">
            <div>
                <h2>Resultado</h2>
                <p>Información del último registro</p>
            </div>

            <span class="status-badge" id="statusBadge">
                Esperando
            </span>
        </div>

        <div id="resultado">
            <div class="empty-result">
                <div class="empty-icon">QR</div>
                <h3>Esperando estudiante</h3>
                <p>
                    Escanea un carnet para mostrar la información del registro.
                </p>
            </div>
        </div>
    </div>
</div>

<div class="attendance-info">
    <div class="card info-card">
        <div class="info-icon {{ $esEntrada ? 'entry' : 'marker' }}">
            {{ $esEntrada ? '→' : '✓' }}
        </div>
        <div>
            <h3>{{ $esEntrada ? 'Registro de entrada' : 'Marcador' }}</h3>
            <p>
                {{ $esEntrada
                    ? 'Esta pantalla registra únicamente la hora de entrada del estudiante.'
                    : 'Esta pantalla registra únicamente la hora de salida del estudiante.' }}
            </p>
        </div>
    </div>

    <div class="card info-card">
        <div class="info-icon exit">←</div>
        <div>
            <h3>Validación</h3>
            <p>
                {{ $esEntrada
                    ? 'No se permite registrar dos entradas para el mismo estudiante en un día.'
                    : 'Solo se permite registrar la salida si el estudiante tiene una entrada registrada.' }}
            </p>
        </div>
    </div>

    <div class="card info-card">
        <div class="info-icon marker">✓</div>
        <div>
            <h3>Marcador activo</h3>
            <p>Este dispositivo utiliza el código MAR-001.</p>
        </div>
    </div>
</div>

<div class="attendance-toast" id="toast"></div>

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

.marker-info strong,
.marker-info span {
    display: block;
}

.marker-info strong {
    margin-bottom: 3px;
    color: #374151;
    font-size: 14px;
}

.marker-info span {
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

.empty-result,
.error-result {
    min-height: 315px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.empty-icon,
.error-icon {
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

.empty-result p,
.error-result p {
    max-width: 300px;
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

.info-box span,
.time-box span {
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

.time-box strong {
    color: #1d4ed8;
    font-size: 24px;
}

.error-icon {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #dc2626;
    font-size: 24px;
}

.error-result h3 {
    margin-bottom: 6px;
    color: #991b1b;
    font-size: 18px;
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
    .attendance-layout,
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

const rutaRegistro = @json($rutaRegistro);
const tipoRegistro = @json($accion);

let temporizador;
let procesando = false;

function escaparHTML(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, caracter => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[caracter]);
}

input.addEventListener('input', function () {
    clearTimeout(temporizador);

    const codigo = input.value.trim();

    if (!codigo || procesando) {
        return;
    }

    scannerStatus.innerHTML = '<span class="status-dot"></span> Procesando código...';

    temporizador = setTimeout(registrarAsistencia, 150);
});

async function registrarAsistencia() {
    const codigo = input.value.trim();

    if (!codigo || procesando) {
        return;
    }

    procesando = true;
    statusBadge.textContent = 'Procesando';

    try {
        const csrf = document.querySelector('meta[name="csrf-token"]');

        if (!csrf) {
            throw new Error('No se encontró el token CSRF.');
        }

        const respuesta = await fetch(rutaRegistro, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf.getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                codigo: codigo,
                marcador_codigo: 'MAR-001'
            })
        });

        const datos = await respuesta.json();

        if (!respuesta.ok || !datos.success) {
            throw new Error(datos.message || `Error del servidor: HTTP ${respuesta.status}`);
        }

        mostrarResultado(datos);

        statusBadge.textContent = tipoRegistro.charAt(0).toUpperCase() + tipoRegistro.slice(1);
        scannerStatus.innerHTML = '<span class="status-dot"></span> Registro realizado correctamente';

        mostrarToast(datos.message);
    } catch (error) {
        mostrarError(error.message || 'No se pudo conectar con el servidor.');
    } finally {
        input.value = '';
        procesando = false;

        setTimeout(() => {
            input.focus();
            scannerStatus.innerHTML = '<span class="status-dot"></span> Lector listo para escanear';
        }, 300);
    }
}

function mostrarResultado(datos) {
    const estudiante = datos.estudiante;
    const asistencia = datos.asistencia;
    const esEntrada = tipoRegistro === 'entrada';
    const hora = esEntrada ? asistencia.hora_entrada : asistencia.hora_salida;
    const inicial = (estudiante.nombre.charAt(0) + estudiante.apellido.charAt(0)).toUpperCase();
    const tipo = esEntrada ? 'Entrada' : 'Salida';

    resultado.innerHTML = `
        <div class="student-result">
            <div class="student-avatar">${escaparHTML(inicial)}</div>
            <h2>${escaparHTML(estudiante.nombre)} ${escaparHTML(estudiante.apellido)}</h2>
            <div class="student-code">${escaparHTML(estudiante.codigo)}</div>
            <div class="attendance-type ${esEntrada ? '' : 'exit'}">
                ✓ ${tipo} registrada
            </div>
            <div class="student-info">
                <div class="info-box">
                    <span>Grado</span>
                    <strong>${escaparHTML(estudiante.grado || 'No registrado')}</strong>
                </div>
                <div class="info-box">
                    <span>Sección</span>
                    <strong>${escaparHTML(estudiante.seccion || 'No registrada')}</strong>
                </div>
            </div>
            <div class="time-box">
                <span>Hora de ${tipo.toLowerCase()}</span>
                <strong>${escaparHTML(hora)}</strong>
            </div>
        </div>
    `;
}

function mostrarError(mensaje) {
    resultado.innerHTML = `
        <div class="error-result">
            <div class="error-icon">!</div>
            <h3>No se pudo registrar</h3>
            <p>${escaparHTML(mensaje)}</p>
        </div>
    `;

    statusBadge.textContent = 'Error';
    scannerStatus.innerHTML = '<span class="status-dot"></span> Revise el código e intente nuevamente';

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

// Recuperar el foco del lector solo cuando se hace clic
// fuera de enlaces, botones y otros elementos interactivos.
document.addEventListener('click', (event) => {
    if (event.target.closest('a, button, input, select, textarea, form')) {
        return;
    }

    input.focus();
});
</script>
