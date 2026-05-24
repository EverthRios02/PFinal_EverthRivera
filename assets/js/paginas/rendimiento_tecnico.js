let chartEficienciaTecnicoInstancia = null;
let chartEstadosTecnicoInstancia = null;
/** @type {null|{ filtro_fecha_activo: boolean, desde: string|null, hasta: string|null }} */
let metaEstadisticasTecnicoUltima = null;

const etiquetasEstado = { pendiente: 'Pendiente', en_curso: 'En curso', finalizada: 'Finalizada' };
const ordenDificultad = ['baja', 'media', 'alta'];

/**
 * Query con desde/hasta si ambos inputs del técnico tienen valor (Y-m-d).
 * @returns {string}
 */
function queryStringEstadisticasTecnico() {
    const elD = document.getElementById('tecnicoEstadisticasDesde');
    const elH = document.getElementById('tecnicoEstadisticasHasta');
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
 * @returns {string}
 */
function formatearFechaInputHtmlTecnico(d) {
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
}

/**
 * Rellena los inputs de fechas del técnico si están vacíos.
 * @param {number} [dias=30]
 */
function inicializarFechasPorDefectoEstadisticasTecnico(dias = 30) {
    const hasta = new Date();
    const desde = new Date(hasta);
    desde.setDate(desde.getDate() - dias);
    const elD = document.getElementById('tecnicoEstadisticasDesde');
    const elH = document.getElementById('tecnicoEstadisticasHasta');
    if (elD && !String(elD.value || '').trim()) {
        elD.value = formatearFechaInputHtmlTecnico(desde);
    }
    if (elH && !String(elH.value || '').trim()) {
        elH.value = formatearFechaInputHtmlTecnico(hasta);
    }
}

/**
 * Aplica preset de N días y recarga el panel.
 * @param {number} n
 */
function aplicarPresetEstadisticasTecnicoDias(n) {
    const hasta = new Date();
    const desde = new Date(hasta);
    desde.setDate(desde.getDate() - n);
    const elD = document.getElementById('tecnicoEstadisticasDesde');
    const elH = document.getElementById('tecnicoEstadisticasHasta');
    if (elD) elD.value = formatearFechaInputHtmlTecnico(desde);
    if (elH) elH.value = formatearFechaInputHtmlTecnico(hasta);
    recargarPanelEstadisticasTecnico().then(() => cerrarCollapseFiltroEstadisticasTecnico());
}

/**
 * Texto corto del período activo para la cabecera del desplegable.
 * @returns {string}
 */
function textoResumenFiltroEstadisticasTecnico() {
    if (!metaEstadisticasTecnicoUltima || !metaEstadisticasTecnicoUltima.filtro_fecha_activo) {
        return 'Todo el historial';
    }
    return `${metaEstadisticasTecnicoUltima.desde} → ${metaEstadisticasTecnicoUltima.hasta}`;
}

/**
 * Actualiza el resumen del filtro en la cabecera colapsable.
 */
function actualizarLeyendaRangoEstadisticasTecnico() {
    const el = document.getElementById('tecnicoFiltroResumen');
    if (el) el.textContent = textoResumenFiltroEstadisticasTecnico();
}

/**
 * Cierra el panel desplegable del filtro de fechas.
 */
function cerrarCollapseFiltroEstadisticasTecnico() {
    const panel = document.getElementById('collapseFiltroEstadisticasTecnico');
    if (!panel || typeof bootstrap === 'undefined') return;
    const inst = bootstrap.Collapse.getInstance(panel) || new bootstrap.Collapse(panel, { toggle: false });
    inst.hide();
}

/**
 * Enlaza botones y presets del bloque de fechas del técnico.
 */
function inicializarControlesEstadisticasTecnico() {
    document.getElementById('btnTecnicoEstadisticasAplicar')?.addEventListener('click', async () => {
        await recargarPanelEstadisticasTecnico();
        cerrarCollapseFiltroEstadisticasTecnico();
    });
    document.getElementById('btnTecnicoEstadisticasTodo')?.addEventListener('click', async () => {
        const elD = document.getElementById('tecnicoEstadisticasDesde');
        const elH = document.getElementById('tecnicoEstadisticasHasta');
        if (elD) elD.value = '';
        if (elH) elH.value = '';
        await recargarPanelEstadisticasTecnico();
        cerrarCollapseFiltroEstadisticasTecnico();
    });
    document.querySelectorAll('[data-tecnico-preset-dias]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const n = parseInt(btn.getAttribute('data-tecnico-preset-dias'), 10);
            if (Number.isFinite(n) && n > 0) {
                aplicarPresetEstadisticasTecnicoDias(n);
            }
        });
    });
}

/**
 * Escapa texto para innerHTML.
 * @param {string|null|undefined} text
 * @returns {string}
 */
function escapeHtmlTecnico(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

/**
 * Color del donut según estado.
 * @param {string} estado
 * @returns {string}
 */
function colorEstadoIncidencia(estado) {
    const n = String(estado || '').toLowerCase();
    if (n === 'pendiente') return '#fd0d0d';
    if (n === 'en_curso') return '#364096';
    if (n === 'finalizada') return '#309c42';
    return '#6c757d';
}

/**
 * Pinta contadores de colas personales.
 * @param {{ pendientes_antiguas?: number, alta_abierta?: number, en_curso_largo?: number }} colas
 */
function pintarColasTecnico(colas) {
    const set = (id, val) => {
        const n = document.getElementById(id);
        if (n) n.textContent = String(val ?? '0');
    };
    set('tecnico-cola-pendientes', colas.pendientes_antiguas);
    set('tecnico-cola-alta', colas.alta_abierta);
    set('tecnico-cola-en-curso', colas.en_curso_largo);
}

/**
 * Pinta las 4 tarjetas KPI.
 * @param {{ resueltas?: number, tiempo_medio?: number, indice_global?: number, abiertas?: number }} kpis
 */
function pintarKpisTecnico(kpis) {
    const fmtNum = (v, opts) => {
        const n = Number(v);
        return Number.isFinite(n) ? n.toLocaleString('es-ES', opts) : '0';
    };
    const set = (id, text) => {
        const el = document.getElementById(id);
        if (el) el.textContent = text;
    };
    set('tecnico-kpi-resueltas', fmtNum(kpis.resueltas, { maximumFractionDigits: 0 }));
    set('tecnico-kpi-tiempo', fmtNum(kpis.tiempo_medio, { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
    set('tecnico-kpi-indice', fmtNum(kpis.indice_global, { minimumFractionDigits: 4, maximumFractionDigits: 6 }));
    set('tecnico-kpi-abiertas', fmtNum(kpis.abiertas, { maximumFractionDigits: 0 }));
}

const iconosDificultadTecnico = { baja: 'bi-arrow-down-circle', media: 'bi-dash-lg', alta: 'bi-arrow-up-circle' };

/**
 * Formatea una fila de dificultad para tabla y tarjetas.
 * @param {{ dificultad: string, resueltas: number, horas_totales: number, indice_eficiencia: number }} r
 * @returns {{ difHtml: string, resHtml: string, horasHtml: string, idxHtml: string, iconoDif: string, etiquetaDif: string }}
 */
function formatearFilaDificultadTecnico(r) {
    const difRaw = String(r.dificultad || '').toLowerCase();
    const iconoDif = iconosDificultadTecnico[difRaw] || 'bi-layers';
    const etiquetaDif = escapeHtmlTecnico(String(r.dificultad || '').toUpperCase());
    const difHtml = htmlConIcono(iconoDif, etiquetaDif, 'text-primary');
    const res = Number(r.resueltas ?? 0);
    const horas = Number(r.horas_totales ?? 0);
    const idx = Number(r.indice_eficiencia ?? 0);
    const resHtml = Number.isFinite(res) ? res.toLocaleString('es-ES') : '—';
    const horasHtml = Number.isFinite(horas)
        ? horas.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
        : '—';
    const idxHtml = Number.isFinite(idx)
        ? idx.toLocaleString('es-ES', { minimumFractionDigits: 4, maximumFractionDigits: 6 })
        : '—';
    return { difHtml, resHtml, horasHtml, idxHtml, iconoDif, etiquetaDif };
}

/**
 * @param {string} etiqueta
 * @param {string} valorHtml
 * @param {string} iconoBi
 * @param {string} [claseValor]
 * @returns {string}
 */
function metricaDificultadCardHtml(etiqueta, valorHtml, iconoBi, claseValor = '') {
    return `<div class="col-6">
        <div class="carga-tecnico-card__metrica d-flex align-items-start gap-2">
            <i class="bi ${iconoBi} text-primary tabla-celda-con-icono__ico flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div class="min-w-0">
                <span class="text-muted d-block small">${etiqueta}</span>
                <span class="fw-semibold ${claseValor}">${valorHtml}</span>
            </div>
        </div>
    </div>`;
}

/**
 * Alterna tabla (desktop) / tarjetas (móvil) y el aviso vacío.
 * @param {boolean} vacio true = sin datos en el período.
 */
function alternarVistaDificultadTecnico(vacio) {
    const wrap = document.getElementById('dificultadTecnicoTablaWrap');
    const cards = document.getElementById('dificultadTecnicoCards');
    const aviso = document.getElementById('tecnicoEstadisticasVacio');

    if (wrap) {
        if (vacio) {
            wrap.classList.add('d-none');
            wrap.classList.remove('d-md-block');
        } else {
            wrap.classList.add('d-none', 'd-md-block');
        }
    }

    if (cards) {
        if (vacio) {
            cards.innerHTML = '';
            cards.classList.add('d-none');
            cards.classList.remove('d-md-none');
        } else {
            cards.classList.remove('d-none');
            cards.classList.add('d-md-none');
        }
    }

    if (aviso) aviso.classList.toggle('d-none', !vacio);
}

/**
 * Tarjetas de detalle por dificultad (móvil).
 * @param {Array<{ dificultad: string, resueltas: number, horas_totales: number, indice_eficiencia: number }>} filas
 */
function pintarDificultadTecnicoCards(filas) {
    const cont = document.getElementById('dificultadTecnicoCards');
    if (!cont) return;

    cont.innerHTML = '';
    filas.forEach((r) => {
        const { resHtml, horasHtml, idxHtml, iconoDif, etiquetaDif } = formatearFilaDificultadTecnico(r);
        const card = document.createElement('article');
        card.className = 'card carga-tecnico-card dificultad-tecnico-card mb-2 border shadow-sm';
        card.innerHTML = `
            <div class="card-body p-3">
                <h3 class="h6 fw-semibold mb-0 pb-2 border-bottom d-flex align-items-center gap-2">
                    <i class="bi ${iconoDif} text-primary" aria-hidden="true"></i>
                    ${etiquetaDif}
                </h3>
                <div class="row g-2 mt-2">
                    ${metricaDificultadCardHtml('Resueltas', resHtml, 'bi-check-circle', 'text-success')}
                    ${metricaDificultadCardHtml('Horas totales (h)', horasHtml, 'bi-clock', 'text-muted')}
                    ${metricaDificultadCardHtml('Índice', idxHtml, 'bi-speedometer2', 'font-monospace small text-primary')}
                </div>
            </div>`;
        cont.appendChild(card);
    });
}

/**
 * Rellena la tabla por dificultad y las tarjetas en móvil.
 * @param {Array<{ dificultad: string, resueltas: number, horas_totales: number, indice_eficiencia: number }>} filas
 */
function pintarTablaDificultadTecnico(filas) {
    const tbody = document.getElementById('tablaDificultadTecnico');
    if (!tbody) return;

    if (!Array.isArray(filas) || filas.length === 0) {
        tbody.innerHTML = '';
        alternarVistaDificultadTecnico(true);
        return;
    }

    alternarVistaDificultadTecnico(false);
    tbody.innerHTML = filas.map((r) => {
        const { difHtml, resHtml, horasHtml, idxHtml } = formatearFilaDificultadTecnico(r);
        return `
            <tr>
                <td>${difHtml}</td>
                <td class="text-center">${htmlConIcono('bi-check-circle', resHtml, 'text-success')}</td>
                <td class="text-center">${htmlConIcono('bi-clock', horasHtml, 'text-muted')}</td>
                <td class="text-center font-monospace small">${htmlConIcono('bi-speedometer2', idxHtml, 'text-primary')}</td>
            </tr>
        `;
    }).join('');
    pintarDificultadTecnicoCards(filas);
}

/**
 * Donut de estados de incidencias asignadas al técnico.
 * @param {Array<{ estado: string, total: number }>} porEstado
 */
function pintarChartEstadosTecnico(porEstado) {
    const canvas = document.getElementById('chartEstadosTecnico');
    if (!canvas || typeof Chart === 'undefined') return;

    const lista = Array.isArray(porEstado) ? porEstado : [];
    if (chartEstadosTecnicoInstancia) chartEstadosTecnicoInstancia.destroy();

    chartEstadosTecnicoInstancia = new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: lista.map((e) => etiquetasEstado[e.estado] || e.estado),
            datasets: [{
                data: lista.map((e) => Number(e.total ?? 0)),
                backgroundColor: lista.map((e) => colorEstadoIncidencia(e.estado)),
            }],
        },
        options: { responsive: true, maintainAspectRatio: false },
    });
}

/**
 * Barras de resueltas por dificultad (baja, media, alta).
 * @param {Array<{ dificultad: string, resueltas: number }>} filas
 */
function pintarChartEficienciaTecnico(filas) {
    const canvas = document.getElementById('chartEficienciaTecnico');
    if (!canvas || typeof Chart === 'undefined') return;

    const map = new Map((Array.isArray(filas) ? filas : []).map((x) => [String(x.dificultad), x]));
    const labels = ordenDificultad.map((d) => d.toUpperCase());
    const resueltas = ordenDificultad.map((d) => Number(map.get(d)?.resueltas ?? 0));
    const colores = ['#198754', '#ffc107', '#dc3545'];

    if (chartEficienciaTecnicoInstancia) chartEficienciaTecnicoInstancia.destroy();

    chartEficienciaTecnicoInstancia = new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [{
                label: 'Incidencias resueltas',
                data: resueltas,
                backgroundColor: colores,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
}

/**
 * Carga el resumen completo del técnico (KPIs, colas, gráficos, tabla).
 */
async function recargarPanelEstadisticasTecnico() {
    const qs = queryStringEstadisticasTecnico();
    const path = qs
        ? `../../app/api/estadisticas/resumen_tecnico.php?${qs}`
        : '../../app/api/estadisticas/resumen_tecnico.php';

    try {
        const res = await fetch(path);
        const datos = await res.json();

        metaEstadisticasTecnicoUltima = datos && datos.meta ? datos.meta : null;
        actualizarLeyendaRangoEstadisticasTecnico();

        if (!datos || datos.status !== 'success' || !datos.data) return;

        const { kpis, por_dificultad, colas, por_estado } = datos.data;

        if (colas) pintarColasTecnico(colas);
        if (kpis) pintarKpisTecnico(kpis);
        pintarTablaDificultadTecnico(por_dificultad);
        pintarChartEstadosTecnico(por_estado);
        pintarChartEficienciaTecnico(por_dificultad);
    } catch (e) {
        console.error('Error cargando estadísticas del técnico:', e);
    }
}
