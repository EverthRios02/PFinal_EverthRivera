/**
 * Panel de incidencias compartido (admin y técnico): carga, KPIs, filtros y tabla.
 */

/** @type {Array} */
let todasIncidencias = [];

/** @type {'admin'|'tecnico'|'cliente'|null} */
let panelIncidenciasRol = null;

const panelIncidencias = {
    admin: {
        api: '../../app/api/incidencias/listar_todas.php',
        mostrarColumnaTecnico: true,
        modoCliente: false,
    },
    tecnico: {
        api: '../../app/api/incidencias/listar_por_tecnico.php',
        mostrarColumnaTecnico: false,
        modoCliente: false,
    },
    cliente: {
        api: '../../app/api/incidencias/listar_por_cliente.php',
        mostrarColumnaTecnico: false,
        modoCliente: true,
    },
};

/**
 * Escapa texto para mostrarlo dentro de HTML de la tabla.
 * @param {string|null|undefined} text Texto de entrada.
 * @returns {string} Texto seguro para innerHTML.
 */
function escapeHtmlPanel(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

/**
 * Convierte la fecha de la base de datos a texto legible en español.
 * @param {string|null|undefined} valor Fecha tal como viene del servidor.
 * @returns {string} HTML con la fecha formateada o un guion si no hay dato.
 */
function formatearFechaCreacionIncidencia(valor) {
    if (valor == null || String(valor).trim() === '') {
        return '—';
    }
    const textoBd = String(valor).trim();
    let paraDate = textoBd;
    if (paraDate.indexOf('T') === -1) {
        paraDate = paraDate.replace(' ', 'T');
    }
    const fecha = new Date(paraDate);
    if (isNaN(fecha.getTime())) {
        return escapeHtmlPanel(textoBd);
    }
    const textoFormateado = fecha.toLocaleString('es-ES');
    return '<span class="text-nowrap" title="' + escapeHtmlPanel(textoBd) + '">' + escapeHtmlPanel(textoFormateado) + '</span>';
}

/**
 * Devuelve el HTML del badge de prioridad (alta, media, baja).
 * @param {string} valor Prioridad de la incidencia.
 * @returns {string} Badge con clases de estilo.
 */
function badgePrioridadHtml(valor) {
    const v = String(valor || '').toLowerCase();
    const texto = escapeHtmlPanel(etiquetaLegible(etiquetasPrioridadIncidencia, valor));
    const iconos = { alta: 'bi-lightning-charge-fill', media: 'bi-dash-lg', baja: 'bi-arrow-down-circle' };
    const icono = iconos[v] ? `<i class="bi ${iconos[v]} me-1" aria-hidden="true"></i>` : '';
    let clasePri = 'badge-admin-prioridad badge-admin-prioridad--otro';
    if (v === 'alta') clasePri = 'badge-admin-prioridad badge-admin-prioridad--alta';
    else if (v === 'media') clasePri = 'badge-admin-prioridad badge-admin-prioridad--media';
    else if (v === 'baja') clasePri = 'badge-admin-prioridad badge-admin-prioridad--baja';
    return '<span class="' + clasePri + '">' + icono + texto + '</span>';
}

/**
 * Devuelve el HTML del badge de estado (pendiente, en curso, finalizada).
 * @param {string} valor Estado de la incidencia.
 * @returns {string} Badge con clases de estilo.
 */
function badgeEstadoHtml(valor) {
    const v = String(valor || '').toLowerCase();
    const label = escapeHtmlPanel(etiquetaLegible(etiquetasEstadoIncidencia, valor));
    const iconos = {
        pendiente: 'bi-hourglass-split',
        en_curso: 'bi-arrow-repeat',
        finalizada: 'bi-check-circle-fill',
    };
    const icono = iconos[v] ? `<i class="bi ${iconos[v]} me-1" aria-hidden="true"></i>` : '';
    let claseEstado = 'badge-admin-estado badge-admin-estado--otro';
    if (v === 'pendiente') claseEstado = 'badge-admin-estado badge-admin-estado--pendiente';
    else if (v === 'en_curso') claseEstado = 'badge-admin-estado badge-admin-estado--en_curso';
    else if (v === 'finalizada') claseEstado = 'badge-admin-estado badge-admin-estado--finalizada';
    return '<span class="' + claseEstado + '">' + icono + label + '</span>';
}

/**
 * HTML del botón que abre el modal de gestión de una incidencia.
 * @param {number|string} id Identificador de la incidencia.
 * @returns {string} Celda con el botón de acciones.
 */
function botonGestionarHtml(id) {
    return `
        <div class="text-center">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="modalGestion(${id})" title="Gestionar incidencia">
                <i class="bi bi-gear-fill"></i>
            </button>
        </div>`;
}

/**
 * Botón ver detalle (panel cliente).
 * @param {number|string} id
 * @returns {string}
 */
function botonVerDetalleClienteHtml(id) {
    return `
        <div class="text-center">
            <button type="button" class="btn btn-sm btn-outline-primary" onclick="verDetalleIncidenciaCliente(${id})" title="Ver detalle">
                <i class="bi bi-eye-fill"></i>
            </button>
        </div>`;
}

/**
 * Define las columnas de la tabla según rol (admin/técnico/cliente).
 * @param {boolean} mostrarTecnico true en panel admin.
 * @param {boolean} [modoCliente=false] true en panel cliente.
 * @returns {Array<Object>} Lista de columnas para crearTabla.
 */
function construirConfiguracionColumnas(mostrarTecnico, modoCliente = false) {
    const cols = [
        {
            titulo: 'Código',
            key: 'codigo_seguimiento',
            formato: (valor) => (valor
                ? htmlConIcono('bi-hash', `<span class="font-monospace">${escapeHtmlPanel(valor)}</span>`, 'text-secondary')
                : '—'),
        },
        {
            titulo: 'Título',
            key: 'titulo',
            formato: (valor) => (valor
                ? htmlConIcono('bi-card-text', `<strong>${escapeHtmlPanel(valor)}</strong>`, 'text-primary')
                : '—'),
        },
    ];
    if (!modoCliente) {
        cols.push({
            titulo: 'Prioridad',
            key: 'prioridad',
            formato: badgePrioridadHtml,
            claseTd: 'd-none d-md-table-cell',
        });
    }
    cols.push(
        { titulo: 'Estado', key: 'estado', formato: badgeEstadoHtml },
        {
            titulo: 'Fecha creación',
            key: 'fecha_creacion',
            formato: (valor) => {
                const html = formatearFechaCreacionIncidencia(valor);
                if (html === '—') return html;
                return (
                    '<span class="tabla-celda-con-icono d-inline-flex align-items-center gap-1 justify-content-center">' +
                    '<i class="bi bi-calendar-event text-muted tabla-celda-con-icono__ico" aria-hidden="true"></i>' +
                    html +
                    '</span>'
                );
            },
            claseTd: 'd-none d-md-table-cell',
        }
    );
    if (mostrarTecnico) {
        cols.push({
            titulo: 'Técnico asignado',
            key: 'nombre',
            formato: (valor) => (valor
                ? htmlConIcono('bi-person-badge', escapeHtmlPanel(valor), 'text-primary')
                : htmlConIcono('bi-person-x', 'Sin asignar', 'text-muted')),
            claseTd: 'd-none d-lg-table-cell',
        });
    }
    cols.push({
        titulo: 'Acciones',
        key: 'id',
        formato: modoCliente ? botonVerDetalleClienteHtml : botonGestionarHtml,
        claseTd: 'incidencias-col-acciones text-center',
    });
    return cols;
}

/** Iconos de cabecera por key de columna (misma fila que el cuerpo de la tabla). */
const iconosCabeceraIncidencia = {
    codigo_seguimiento: 'bi-hash',
    titulo: 'bi-card-text',
    prioridad: 'bi-lightning-charge',
    estado: 'bi-kanban',
    fecha_creacion: 'bi-calendar-event',
    nombre: 'bi-person-badge',
    id: 'bi-gear',
};

/**
 * Pinta el thead de incidencias según la misma configuración que el tbody.
 * @param {boolean} mostrarTecnico
 * @param {boolean} modoCliente
 */
function pintarCabeceraIncidencias(mostrarTecnico, modoCliente = false) {
    const tr = document.getElementById('incidenciasTheadRow');
    if (!tr) return;

    const cols = construirConfiguracionColumnas(mostrarTecnico, modoCliente);
    tr.innerHTML = cols.map((col) => {
        const icono = col.key === 'id' && modoCliente
            ? 'bi-eye'
            : (iconosCabeceraIncidencia[col.key] || 'bi-dot');
        const etiqueta = col.key === 'titulo' && modoCliente ? 'Incidencia' : col.titulo;
        const claseTh = col.claseTd ? ` class="${escapeHtmlPanel(col.claseTd)}"` : '';
        return `<th${claseTh}><i class="bi ${icono} me-1" aria-hidden="true"></i>${escapeHtmlPanel(etiqueta)}</th>`;
    }).join('');
}

/**
 * Actualiza los números de las tarjetas Pendientes, En curso y Finalizadas.
 * @param {Array} lista Incidencias cargadas en memoria.
 */
function actualizarKpisIncidencias(lista) {
    const p = document.getElementById('p');
    const c = document.getElementById('c');
    const f = document.getElementById('f');
    const items = Array.isArray(lista) ? lista : [];
    if (p) p.textContent = items.filter((i) => i.estado === 'pendiente').length;
    if (c) c.textContent = items.filter((i) => i.estado === 'en_curso').length;
    if (f) f.textContent = items.filter((i) => i.estado === 'finalizada').length;
}

/**
 * Tarjetas del listado en móvil (sustituyen la tabla en pantallas &lt; md).
 * @param {Array} lista Incidencias filtradas.
 * @param {{ modoCliente: boolean, mostrarColumnaTecnico: boolean }} cfg
 */
function pintarIncidenciasCards(lista, cfg) {
    const cont = document.getElementById('incidenciasCards');
    if (!cont) return;

    cont.innerHTML = '';
    const modoCliente = cfg.modoCliente;
    const mostrarTecnico = cfg.mostrarColumnaTecnico;

    lista.forEach((item) => {
        const card = document.createElement('article');
        card.className = 'card incidencia-card mb-2 border shadow-sm';

        const codigo = escapeHtmlPanel(item.codigo_seguimiento || '—');
        const titulo = escapeHtmlPanel(item.titulo || '—');
        const btnAccion = modoCliente
            ? botonVerDetalleClienteHtml(item.id)
            : botonGestionarHtml(item.id);

        let lineaTecnico = '';
        if (mostrarTecnico) {
            const nombreTec = item.nombre
                ? escapeHtmlPanel(item.nombre)
                : 'Sin asignar';
            lineaTecnico = `<p class="small text-muted mb-0 mt-2"><i class="bi bi-person-badge me-1" aria-hidden="true"></i>${nombreTec}</p>`;
        }

        card.innerHTML = `
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <span class="badge bg-light text-dark border font-monospace d-inline-flex align-items-center gap-1">
                        <i class="bi bi-hash text-secondary" aria-hidden="true"></i>${codigo}
                    </span>
                    ${btnAccion}
                </div>
                <h3 class="h6 fw-semibold mb-2 text-dark incidencia-card__titulo d-flex align-items-start gap-2">
                    <i class="bi bi-card-text text-primary flex-shrink-0 mt-1" aria-hidden="true"></i>
                    <span>${titulo}</span>
                </h3>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    ${badgeEstadoHtml(item.estado)}
                    ${modoCliente ? '' : badgePrioridadHtml(item.prioridad)}
                </div>
                ${lineaTecnico}
            </div>`;

        cont.appendChild(card);
    });
}

/**
 * Muestra u oculta el aviso vacío y alterna tabla (desktop) / tarjetas (móvil).
 * @param {boolean} visible true = sin resultados.
 */
function mostrarVacioIncidencias(visible) {
    const tabla = document.getElementById('tablaContenedor');
    const cards = document.getElementById('incidenciasCards');
    const vacio = document.getElementById('mensajeVacio');

    if (tabla) {
        if (visible) {
            tabla.classList.add('d-none');
            tabla.classList.remove('d-md-block');
        } else {
            tabla.classList.add('d-none', 'd-md-block');
        }
    }

    if (cards) {
        if (visible) {
            cards.innerHTML = '';
            cards.classList.add('d-none');
            cards.classList.remove('d-md-none');
        } else {
            cards.classList.remove('d-none');
            cards.classList.add('d-md-none');
        }
    }

    if (vacio) vacio.classList.toggle('d-none', !visible);
}

/**
 * Filtra las incidencias en memoria por estado y prioridad y repinta la tabla.
 */
/**
 * Rellena el desplegable de técnicos (panel admin).
 */
async function poblarFiltroTecnicoAdmin() {
    const sel = document.getElementById('filtroTecnico');
    if (!sel || panelIncidenciasRol !== 'admin') return;

    const valorGuardado = sel.value;

    sel.innerHTML = '';
    const optTodos = document.createElement('option');
    optTodos.value = 'todos';
    optTodos.textContent = 'Todos los técnicos';
    sel.appendChild(optTodos);

    const optSin = document.createElement('option');
    optSin.value = 'sin_asignar';
    optSin.textContent = 'Sin asignar';
    sel.appendChild(optSin);

    try {
        const res = await fetch('../../app/api/usuarios/listar.php?rol=tecnico');
        const usuarios = await res.json();
        if (Array.isArray(usuarios)) {
            usuarios
                .filter((u) => u.rol === 'tecnico' && u.activo !== 0 && u.activo !== '0')
                .sort((a, b) => String(a.nombre || '').localeCompare(String(b.nombre || ''), 'es'))
                .forEach((t) => {
                    const opt = document.createElement('option');
                    opt.value = String(t.id);
                    opt.textContent = t.nombre || `Técnico #${t.id}`;
                    sel.appendChild(opt);
                });
        }
    } catch (e) {
        console.error('No se pudo cargar técnicos para el filtro:', e);
    }

    const valoresValidos = Array.from(sel.options).map((o) => o.value);
    sel.value = valoresValidos.includes(valorGuardado) ? valorGuardado : 'todos';
}

function aplicarFiltroIncidencias() {
    const filtroEstado = document.getElementById('filtroEstado')?.value || 'todos';
    const filtroPrioridad = document.getElementById('filtroPrioridad')?.value || 'todos';
    const filtroTecnico = document.getElementById('filtroTecnico')?.value || 'todos';
    const cfg = panelIncidencias[panelIncidenciasRol];
    if (!cfg) return;

    let datosFiltrados = todasIncidencias.slice();
    if (filtroEstado !== 'todos') {
        datosFiltrados = datosFiltrados.filter((i) => i.estado === filtroEstado);
    }
    if (filtroPrioridad !== 'todos') {
        const pr = filtroPrioridad.toLowerCase();
        datosFiltrados = datosFiltrados.filter(
            (i) => String(i.prioridad || '').toLowerCase() === pr
        );
    }
    if (cfg.mostrarColumnaTecnico && filtroTecnico !== 'todos') {
        if (filtroTecnico === 'sin_asignar') {
            datosFiltrados = datosFiltrados.filter(
                (i) => i.id_tecnico == null || i.id_tecnico === '' || Number(i.id_tecnico) === 0
            );
        } else {
            datosFiltrados = datosFiltrados.filter(
                (i) => String(i.id_tecnico) === String(filtroTecnico)
            );
        }
    }

    pintarCabeceraIncidencias(cfg.mostrarColumnaTecnico, cfg.modoCliente);

    if (datosFiltrados.length === 0) {
        const tbody = document.getElementById('incidencias');
        if (tbody) tbody.innerHTML = '';
        mostrarVacioIncidencias(true);
    } else {
        mostrarVacioIncidencias(false);
        crearTabla(
            datosFiltrados,
            construirConfiguracionColumnas(cfg.mostrarColumnaTecnico, cfg.modoCliente),
            'incidencias',
            null
        );
        pintarIncidenciasCards(datosFiltrados, cfg);
    }
}

/**
 * Pide el listado al API del rol actual, actualiza KPIs y aplica el filtro de la tabla.
 */
async function cargarPanelIncidencias() {
    const cfg = panelIncidencias[panelIncidenciasRol];
    if (!cfg) return;

    try {
        const response = await fetch(cfg.api);
        const datos = await response.json();

        if (!Array.isArray(datos)) {
            todasIncidencias = [];
            actualizarKpisIncidencias([]);
            mostrarVacioIncidencias(true);
            return;
        }

        todasIncidencias = datos;
        actualizarKpisIncidencias(datos);
        if (panelIncidenciasRol === 'admin') {
            await poblarFiltroTecnicoAdmin();
        }
        aplicarFiltroIncidencias();
    } catch (error) {
        console.error('Error al cargar incidencias:', error);
        todasIncidencias = [];
        actualizarKpisIncidencias([]);
        mostrarVacioIncidencias(true);
    }
}

/**
 * Prepara el panel de incidencias del dashboard (KPIs, filtros, tabla) y carga los datos.
 * @param {'admin'|'tecnico'|'cliente'} rol Qué API y columnas usar.
 */
function initPanelIncidencias(rol) {
    panelIncidenciasRol = rol;

    const cfgInit = panelIncidencias[rol];
    if (cfgInit) {
        pintarCabeceraIncidencias(cfgInit.mostrarColumnaTecnico, cfgInit.modoCliente);
    }

    const filtroEstado = document.getElementById('filtroEstado');
    const filtroPrioridad = document.getElementById('filtroPrioridad');
    const filtroTecnico = document.getElementById('filtroTecnico');
    if (filtroEstado && !filtroEstado.dataset.listenerIncidencias) {
        filtroEstado.dataset.listenerIncidencias = '1';
        filtroEstado.addEventListener('change', aplicarFiltroIncidencias);
    }
    if (filtroPrioridad && !filtroPrioridad.dataset.listenerIncidencias) {
        filtroPrioridad.dataset.listenerIncidencias = '1';
        filtroPrioridad.addEventListener('change', aplicarFiltroIncidencias);
    }
    if (filtroTecnico && !filtroTecnico.dataset.listenerIncidencias) {
        filtroTecnico.dataset.listenerIncidencias = '1';
        filtroTecnico.addEventListener('change', aplicarFiltroIncidencias);
    }

    if (rol === 'admin') {
        poblarFiltroTecnicoAdmin();
    }

    return cargarPanelIncidencias();
}

/**
 * Vuelve a cargar la tabla de incidencias (por ejemplo tras guardar en el modal).
 */
async function refrescarIncidenciasPanel() {
    if (!panelIncidenciasRol) return;
    await cargarPanelIncidencias();
}


/**
 * Recarga incidencias en modo admin (compatibilidad con código que llama a esta función).
 */
async function cargarIncidenciasAdmin() {
    if (panelIncidenciasRol !== 'admin') {
        panelIncidenciasRol = 'admin';
    }
    await cargarPanelIncidencias();
}

/**
 * Recarga incidencias en modo técnico (compatibilidad con código que llama a esta función).
 */
async function cargarIncidenciasTecn() {
    if (panelIncidenciasRol !== 'tecnico') {
        panelIncidenciasRol = 'tecnico';
    }
    await cargarPanelIncidencias();
}

