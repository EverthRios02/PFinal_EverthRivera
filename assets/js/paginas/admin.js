// Globales
let chartEstadosInstancia = null;
let chartPrioridadesInstancia = null;
let chartRankingEficienciaInstancia = null;
/** @type {null|{ filtro_fecha_activo: boolean, desde: string|null, hasta: string|null }} */
let metaEstadisticasUltima = null;

/**
 * Query con desde/hasta si ambos inputs tienen valor (Y-m-d).
 * @returns {string}
 */
function queryStringEstadisticas() {
    const elD = document.getElementById('estadisticasDesde');
    const elH = document.getElementById('estadisticasHasta');
    const desde = elD ? String(elD.value || '').trim() : '';
    const hasta = elH ? String(elH.value || '').trim() : '';
    if (!desde || !hasta) {
        return '';
    }
    return `desde=${encodeURIComponent(desde)}&hasta=${encodeURIComponent(hasta)}`;
}

/**
 * Pasa una fecha a texto para un input type="date" (aaaa-mm-dd).
 * @param {Date} d Fecha a formatear.
 * @returns {string} Fecha en formato YYYY-MM-DD.
 */
function formatearFechaInputHtml(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

/**
 * Rellena los inputs de estadísticas con un rango por defecto si están vacíos.
 * @param {number} [dias=30] Cuántos días hacia atrás desde hoy.
 */
function inicializarFechasPorDefectoEstadisticas(dias = 30) {
    const hasta = new Date();
    const desde = new Date(hasta);
    desde.setDate(desde.getDate() - dias);
    const elD = document.getElementById('estadisticasDesde');
    const elH = document.getElementById('estadisticasHasta');
    if (elD && !String(elD.value || '').trim()) {
        elD.value = formatearFechaInputHtml(desde);
    }
    if (elH && !String(elH.value || '').trim()) {
        elH.value = formatearFechaInputHtml(hasta);
    }
}

/**
 * Aplica un rango de los últimos N días y vuelve a cargar las estadísticas.
 * @param {number} n Número de días (por ejemplo 7, 30 o 90).
 */
function aplicarPresetEstadisticasDias(n) {
    const hasta = new Date();
    const desde = new Date(hasta);
    desde.setDate(desde.getDate() - n);
    const elD = document.getElementById('estadisticasDesde');
    const elH = document.getElementById('estadisticasHasta');
    if (elD) elD.value = formatearFechaInputHtml(desde);
    if (elH) elH.value = formatearFechaInputHtml(hasta);
    recargarPanelEstadisticas().then(() => cerrarCollapseFiltroEstadisticasAdmin());
}

/**
 * Texto corto del período activo para la cabecera del desplegable.
 * @returns {string}
 */
function textoResumenFiltroEstadisticasAdmin() {
    if (!metaEstadisticasUltima || !metaEstadisticasUltima.filtro_fecha_activo) {
        return 'Todo el historial';
    }
    return `${metaEstadisticasUltima.desde} → ${metaEstadisticasUltima.hasta}`;
}

/**
 * Actualiza el resumen del filtro en la cabecera colapsable.
 */
function actualizarLeyendaRangoEstadisticas() {
    const el = document.getElementById('adminFiltroResumen');
    if (el) el.textContent = textoResumenFiltroEstadisticasAdmin();
}

/**
 * Cierra el panel desplegable del filtro de fechas.
 */
function cerrarCollapseFiltroEstadisticasAdmin() {
    const panel = document.getElementById('collapseFiltroEstadisticasAdmin');
    if (!panel || typeof bootstrap === 'undefined') return;
    const inst = bootstrap.Collapse.getInstance(panel) || new bootstrap.Collapse(panel, { toggle: false });
    inst.hide();
}

/**
 * Enlaza botones y presets del bloque de fechas en la pestaña Estadísticas.
 */
function inicializarControlesEstadisticas() {
    document.getElementById('btnEstadisticasAplicar')?.addEventListener('click', async () => {
        await recargarPanelEstadisticas();
        cerrarCollapseFiltroEstadisticasAdmin();
    });
    document.getElementById('btnEstadisticasTodo')?.addEventListener('click', async () => {
        const elD = document.getElementById('estadisticasDesde');
        const elH = document.getElementById('estadisticasHasta');
        if (elD) elD.value = '';
        if (elH) elH.value = '';
        await recargarPanelEstadisticas();
        cerrarCollapseFiltroEstadisticasAdmin();
    });
    document.querySelectorAll('[data-preset-dias]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const n = parseInt(btn.getAttribute('data-preset-dias'), 10);
            if (Number.isFinite(n) && n > 0) {
                aplicarPresetEstadisticasDias(n);
            }
        });
    });
}

/**
 * Pide los contadores de atención (sin asignar, pendientes, etc.) y los muestra en las tarjetas.
 */
/**
 * Formatea un número entero para la tabla de carga.
 * @param {unknown} val
 * @returns {string}
 */
function fmtEnteroCarga(val) {
    const n = Number(val);
    return Number.isFinite(n) ? n.toLocaleString('es-ES') : '0';
}

/**
 * @param {string} etiqueta
 * @param {unknown} valor
 * @param {string} iconoBi Clase completa ej. "bi-hourglass-split"
 * @param {string} [claseValor]
 * @returns {string}
 */
function metricaCargaCardHtml(etiqueta, valor, iconoBi, claseValor = '') {
    return `<div class="col-6">
        <div class="carga-tecnico-card__metrica d-flex align-items-start gap-2">
            <i class="bi ${iconoBi} text-primary tabla-celda-con-icono__ico flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div class="min-w-0">
                <span class="text-muted d-block small">${etiqueta}</span>
                <span class="fw-semibold ${claseValor}">${fmtEnteroCarga(valor)}</span>
            </div>
        </div>
    </div>`;
}

const metricasCargaTecnicoDef = [
    { key: 'pendientes', label: 'Pendientes', icon: 'bi-hourglass-split' },
    { key: 'en_curso', label: 'En curso', icon: 'bi-arrow-repeat' },
    { key: 'abiertas', label: 'Abiertas', icon: 'bi-folder2-open', claseValor: (r) => (Number(r.abiertas ?? 0) > 0 ? 'text-primary' : 'text-muted') },
    { key: 'finalizadas', label: 'Finalizadas', icon: 'bi-check-circle', claseValor: () => 'text-muted' },
    { key: 'prioridad_alta', label: 'Prioridad alta', icon: 'bi-lightning-charge-fill' },
    { key: 'prioridad_media', label: 'Prioridad media', icon: 'bi-dash-lg' },
    { key: 'prioridad_baja', label: 'Prioridad baja', icon: 'bi-arrow-down-circle' },
    { key: 'total_asignadas', label: 'Total asignadas', icon: 'bi-collection', claseValor: () => 'text-muted' },
];

/**
 * Tarjetas de carga por técnico (móvil).
 * @param {Array<Object>} filas
 */
function pintarCargaTecnicosCards(filas) {
    const cont = document.getElementById('cargaTecnicosCards');
    const wrap = document.getElementById('cargaTecnicosTablaWrap');
    if (!cont) return;

    cont.innerHTML = '';
    filas.forEach((r) => {
        const card = document.createElement('article');
        card.className = 'card carga-tecnico-card mb-2 border shadow-sm';
        card.innerHTML = `
            <div class="card-body p-3">
                <h3 class="h6 fw-semibold mb-0 pb-2 border-bottom d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge text-primary" aria-hidden="true"></i>
                    ${escapeHtml(String(r.tecnico ?? '—'))}
                </h3>
                <div class="row g-2 mt-2">
                    ${metricasCargaTecnicoDef.map((m) => metricaCargaCardHtml(
                        m.label,
                        r[m.key],
                        m.icon,
                        typeof m.claseValor === 'function' ? m.claseValor(r) : (m.claseValor || '')
                    )).join('')}
                </div>
            </div>`;
        cont.appendChild(card);
    });

    cont.classList.remove('d-none');
    cont.classList.add('d-md-none');
    if (wrap) wrap.classList.add('d-none', 'd-md-block');
}

/**
 * Mensaje de error o vacío en tabla (desktop) y tarjetas (móvil).
 * @param {string} mensaje
 * @param {'danger'|'muted'} tipo
 */
function mostrarMensajeCargaTecnicos(mensaje, tipo = 'muted') {
    const tbody = document.getElementById('tablaCargaTecnicos');
    const cards = document.getElementById('cargaTecnicosCards');
    const wrap = document.getElementById('cargaTecnicosTablaWrap');
    const clase = tipo === 'danger' ? 'text-danger' : 'text-muted';

    if (tbody) {
        tbody.innerHTML = `<tr><td colspan="9" class="text-center ${clase} small py-3">${escapeHtml(mensaje)}</td></tr>`;
    }
    if (cards) {
        cards.innerHTML = `<p class="text-center ${clase} small py-3 mb-0">${escapeHtml(mensaje)}</p>`;
        cards.classList.remove('d-none');
        cards.classList.add('d-md-none');
    }
    if (wrap) wrap.classList.add('d-none', 'd-md-block');
}

/**
 * Carga la tabla de incidencias asignadas por técnico (estado y prioridad).
 */
async function cargarCargaTecnicosAdmin() {
    const tbody = document.getElementById('tablaCargaTecnicos');
    if (!tbody) return;

    try {
        const res = await fetch('../../app/api/estadisticas/carga_tecnicos.php');
        const json = await res.json();

        if (!json || json.status !== 'success' || !Array.isArray(json.data)) {
            mostrarMensajeCargaTecnicos('No se pudo cargar la carga por técnico.', 'danger');
            return;
        }

        const filas = json.data;
        if (filas.length === 0) {
            mostrarMensajeCargaTecnicos('No hay técnicos activos.', 'muted');
            return;
        }

        tbody.innerHTML = filas.map((r) => {
            const nombre = escapeHtml(String(r.tecnico ?? '—'));
            const abiertas = Number(r.abiertas ?? 0);
            const claseAbiertas = abiertas > 0 ? 'fw-bold text-primary' : 'text-muted';

            return `
                <tr>
                    <td class="fw-semibold text-start">${htmlConIcono('bi-person-badge', nombre, 'text-primary')}</td>
                    <td class="text-center">${fmtEnteroCarga(r.pendientes)}</td>
                    <td class="text-center">${fmtEnteroCarga(r.en_curso)}</td>
                    <td class="text-center ${claseAbiertas}">${fmtEnteroCarga(r.abiertas)}</td>
                    <td class="text-center text-muted">${fmtEnteroCarga(r.finalizadas)}</td>
                    <td class="text-center">${fmtEnteroCarga(r.prioridad_alta)}</td>
                    <td class="text-center">${fmtEnteroCarga(r.prioridad_media)}</td>
                    <td class="text-center">${fmtEnteroCarga(r.prioridad_baja)}</td>
                    <td class="text-center text-muted">${fmtEnteroCarga(r.total_asignadas)}</td>
                </tr>
            `;
        }).join('');

        pintarCargaTecnicosCards(filas);
    } catch (e) {
        console.error('Carga técnicos:', e);
        mostrarMensajeCargaTecnicos('Error al cargar.', 'danger');
    }
}

async function cargarColasAdmin() {
    try {
        const res = await fetch('../../app/api/estadisticas/colas.php');
        const datos = await res.json();
        if (!datos || datos.status !== 'success' || !datos.data) return;
        const d = datos.data;
        const set = (id, val) => {
            const n = document.getElementById(id);
            if (n) n.textContent = String(val ?? '0');
        };
        set('cola-sin-asignar', d.sin_asignar);
        set('cola-pendientes', d.pendientes_antiguas);
        set('cola-alta', d.alta_abierta);
        set('cola-en-curso', d.en_curso_largo);
    } catch (e) {
        console.error('Colas estadísticas:', e);
    }
}

/**
 * Vuelve a cargar gráficos globales, ranking de técnicos y tarjetas de colas.
 */
async function recargarPanelEstadisticas() {
    await cargarEstadisticasAdmin();
    await Promise.all([
        cargarRendimientoAdmin(),
        cargarColasAdmin(),
        cargarCargaTecnicosAdmin(),
    ]);
}

/**
 * Escapa texto para insertarlo en HTML sin romper etiquetas.
 * @param {string|null|undefined} text Texto de entrada.
 * @returns {string} Texto seguro para innerHTML.
 */
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

/**
 * Hace una petición GET y devuelve el JSON (usado sobre todo en estadísticas).
 * @param {string} path URL del endpoint.
 * @returns {Object|Array|null} Respuesta parseada o null si falla la petición.
 */
async function cargarIncidencias(path) {
    try {
        const response = await fetch(path);
        return await response.json();
    } catch (error) {
        console.error("Error en la petición:", error);
        return null;
    }
}

/**
 * Carga resumen global y dibuja los gráficos de estado y prioridad según el rango de fechas.
 */
async function cargarEstadisticasAdmin() {
    const qs = queryStringEstadisticas();
    const path = qs
        ? `../../app/api/estadisticas/globales.php?${qs}`
        : '../../app/api/estadisticas/globales.php';
    const datos = await cargarIncidencias(path);

    metaEstadisticasUltima = datos && datos.meta ? datos.meta : null;
    actualizarLeyendaRangoEstadisticas();

    if (datos && datos.status === 'success' && datos.data) {
        const estadisticas = document.getElementById('tiempo-medio');
        if (estadisticas) {
            const n = Number(datos.data.tiempo_medio);
            estadisticas.textContent = Number.isFinite(n)
                ? n.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                : String(datos.data.tiempo_medio ?? '0');
        }

        const nombreFormateados = { pendiente: 'Pendiente', en_curso: 'En curso', finalizada: 'Finalizada' };

        const porEstado = Array.isArray(datos.data.estado) ? datos.data.estado : [];
        const grafico1 = document.getElementById('chartEstados');
        if (grafico1) {
            if (chartEstadosInstancia) chartEstadosInstancia.destroy();
            chartEstadosInstancia = new Chart(grafico1, {
                type: 'doughnut',
                data: {
                    labels: porEstado.map((e) => nombreFormateados[e.estado] || e.estado),
                    datasets: [{
                        data: porEstado.map((e) => e.total),
                        backgroundColor: porEstado.map((e) => {
                            const n = String(e.estado || '').toLowerCase();
                            return n === 'pendiente' ? '#fd0d0d' : n === 'en_curso' ? '#364096' : n === 'finalizada' ? '#309c42' : '#6c757d';
                        }),
                    }],
                },
                options: { responsive: true, maintainAspectRatio: false },
            });
        }

        const porPri = Array.isArray(datos.data.prioridades) ? datos.data.prioridades : [];
        const grafico2 = document.getElementById('chartPrioridades');
        if (grafico2) {
            if (chartPrioridadesInstancia) chartPrioridadesInstancia.destroy();
            chartPrioridadesInstancia = new Chart(grafico2, {
                type: 'bar',
                data: {
                    labels: porPri.map((p) => String(p.prioridad || '').toUpperCase()),
                    datasets: [{
                        label: 'Incidencias',
                        data: porPri.map((p) => p.total),
                        backgroundColor: porPri.map((p) => {
                            const pr = String(p.prioridad || '').toLowerCase();
                            return pr === 'alta' ? '#dc3545' : pr === 'media' ? '#ffc107' : '#198754';
                        }),
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                },
            });
        }
    }
}

/**
 * Carga el ranking de técnicos y actualiza el gráfico de eficiencia (sin tabla).
 */
async function cargarRendimientoAdmin() {
    const qs = queryStringEstadisticas();
    const path = qs
        ? `../../app/api/estadisticas/rendimiento_admin.php?${qs}`
        : '../../app/api/estadisticas/rendimiento_admin.php';
    const datos = await cargarIncidencias(path);

    if (!datos || datos.status !== 'success' || !Array.isArray(datos.data)) return;

    const ranking = datos.data;

    const canvas = document.getElementById('chartRankingEficiencia');
    if (!canvas) return;

    const labels = ranking.map(r => String(r.tecnico ?? '—'));
    const indices = ranking.map(r => Number(r.indice_eficiencia ?? 0));
    const horasTotales = ranking.map(r => Number(r.horas_totales ?? 0));

    if (chartRankingEficienciaInstancia) chartRankingEficienciaInstancia.destroy();

    chartRankingEficienciaInstancia = new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Horas totales',
                    data: horasTotales,
                    backgroundColor: 'rgba(108, 117, 125, 0.85)',
                    borderColor: '#5c636a',
                    borderWidth: 1,
                    yAxisID: 'y',
                    order: 2
                },
                {
                    label: 'Índice de eficiencia',
                    data: indices,
                    backgroundColor: 'rgba(13, 202, 240, 0.85)',
                    borderColor: '#0aa2c0',
                    borderWidth: 1,
                    yAxisID: 'y1',
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        afterBody(tooltipItems) {
                            const i = tooltipItems[0]?.dataIndex;
                            if (i === undefined || !ranking[i]) return [];
                            const n = Number(ranking[i].resueltas ?? 0);
                            return [`Resueltas: ${Number.isFinite(n) ? n.toLocaleString('es-ES') : '—'}`];
                        },
                        label(ctx) {
                            let label = ctx.dataset.label ? `${ctx.dataset.label}: ` : '';
                            const raw = ctx.raw;
                            if (ctx.dataset.yAxisID === 'y1') {
                                label += Number(raw).toLocaleString('es-ES', {
                                    minimumFractionDigits: 4,
                                    maximumFractionDigits: 8
                                });
                            } else {
                                label += `${Number(raw).toLocaleString('es-ES', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                })} h`;
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    ticks: { maxRotation: 40, minRotation: 0, autoSkip: true }
                },
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: true,
                    title: { display: true, text: 'Horas' },
                    grid: { color: 'rgba(0, 0, 0, 0.06)' }
                },
                y1: {
                    type: 'linear',
                    position: 'right',
                    beginAtZero: true,
                    title: { display: true, text: 'Índice' },
                    grid: { drawOnChartArea: false }
                }
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initPanelIncidencias('admin');
    if (typeof initMiCuenta === 'function') {
        initMiCuenta();
    }
    inicializarControlesEstadisticas();
    recargarPanelEstadisticas();

    const buscarUser = document.getElementById('buscarUsuario');
    const filtroRol = document.getElementById('filtroRol');
    if (buscarUser) buscarUser.addEventListener('keyup', cargarUsuarios);
    if (filtroRol) filtroRol.addEventListener('change', cargarUsuarios);
});

setInterval(() => {
    refrescarIncidenciasPanel();
    cargarColasAdmin();
    cargarCargaTecnicosAdmin();
}, 60000);
