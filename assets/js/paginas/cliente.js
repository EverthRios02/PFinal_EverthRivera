/**
 * Dashboard cliente fijo: mis incidencias, nueva incidencia y cuenta.
 */

const estadoCliente = {
    pendiente: 'Pendiente',
    en_curso: 'En curso',
    finalizada: 'Finalizada',
};

/**
 * Escapa texto para HTML.
 * @param {string|null|undefined} text
 * @returns {string}
 */
function escapeHtmlCliente(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

/**
 * Formatea fecha legible en español.
 * @param {string|null|undefined} valor
 * @returns {string}
 */
function formatearFechaCliente(valor) {
    if (!valor || String(valor).trim() === '') return '—';
    const t = String(valor).trim().replace(' ', 'T');
    const d = new Date(t);
    if (isNaN(d.getTime())) return escapeHtmlCliente(valor);
    return d.toLocaleString('es-ES');
}

/**
 * HTML de badges de transición de estado (mismo criterio visual que gestión).
 * @param {string} estadoAnterior
 * @param {string} estadoNuevo
 * @returns {string}
 */
function htmlTransicionEstadoCliente(estadoAnterior, estadoNuevo) {
    if (estadoAnterior === estadoNuevo) {
        return typeof badgeEstadoHtml === 'function'
            ? badgeEstadoHtml(estadoNuevo)
            : escapeHtmlCliente(estadoCliente[estadoNuevo] || estadoNuevo);
    }
    const ant = typeof badgeEstadoHtml === 'function'
        ? badgeEstadoHtml(estadoAnterior)
        : escapeHtmlCliente(estadoCliente[estadoAnterior] || estadoAnterior);
    const nue = typeof badgeEstadoHtml === 'function'
        ? badgeEstadoHtml(estadoNuevo)
        : escapeHtmlCliente(estadoCliente[estadoNuevo] || estadoNuevo);
    return `${ant}<i class="bi bi-arrow-right text-muted mx-1" style="font-size: 0.7rem;"></i>${nue}`;
}

/**
 * Pinta la línea de tiempo de estados en el contenedor del modal cliente.
 * @param {Array<{ estado_anterior: string, estado_nuevo: string, fecha: string }>} historial
 */
function pintarHistorialClienteEnModal(historial) {
    const contenedor = document.getElementById('detalleClienteHistorial');
    const vacio = document.getElementById('detalleClienteHistorialVacio');
    if (!contenedor) return;

    const items = Array.isArray(historial) ? historial : [];
    if (items.length === 0) {
        contenedor.innerHTML = '';
        contenedor.classList.add('d-none');
        vacio?.classList.remove('d-none');
        return;
    }

    contenedor.classList.remove('d-none');
    vacio?.classList.add('d-none');
    let html = '<div class="timeline-container">';
    items.forEach((item) => {
        const fechaRaw = item.fecha ? String(item.fecha).trim().replace(' ', 'T') : '';
        const fechaObj = new Date(fechaRaw);
        const fechaTxt = !isNaN(fechaObj.getTime())
            ? fechaObj.toLocaleString('es-ES', { day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit' })
            : escapeHtmlCliente(item.fecha || '—');

        html += `
            <div class="mb-2 border-start border-2 ps-2 position-relative" style="border-color: #dee2e6 !important;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-1 mb-0">
                    <span class="fw-semibold text-dark" style="font-size: 0.8rem;">
                        <i class="bi bi-arrow-repeat me-1"></i>Cambio de estado
                    </span>
                    <span class="text-muted" style="font-size: 0.7rem;">${fechaTxt}</span>
                </div>
                <div class="d-flex align-items-center flex-wrap gap-1">
                    ${htmlTransicionEstadoCliente(item.estado_anterior, item.estado_nuevo)}
                </div>
            </div>`;
    });
    html += '</div>';
    contenedor.innerHTML = html;
}

/**
 * Abre el modal de detalle y carga datos + historial de estados.
 * @param {number|string} id
 */
async function verDetalleIncidenciaCliente(id) {
    const modalEl = document.getElementById('modalDetalleIncidenciaCliente');
    const cargando = document.getElementById('detalleClienteCargando');
    const contenido = document.getElementById('detalleClienteContenido');
    if (!modalEl) return;

    if (cargando) {
        cargando.classList.remove('d-none');
        cargando.innerHTML = `
            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
            <p class="small text-muted mt-2 mb-0">Cargando detalle…</p>`;
    }
    if (contenido) contenido.classList.add('d-none');

    bootstrap.Modal.getOrCreateInstance(modalEl).show();

    try {
        const [resDet, resHist] = await Promise.all([
            fetch(`../../app/api/incidencias/detalle_cliente.php?id=${encodeURIComponent(id)}`),
            fetch(`../../app/api/historial/listar_cliente.php?id=${encodeURIComponent(id)}`),
        ]);

        const detJson = await resDet.json();
        const histJson = await resHist.json();

        if (!detJson || detJson.status !== 'success' || !detJson.data) {
            throw new Error(detJson?.msg || 'No se pudo cargar el detalle');
        }

        const d = detJson.data;
        const setText = (elId, text) => {
            const el = document.getElementById(elId);
            if (el) el.textContent = text;
        };

        setText('detalleClienteCodigoTitulo', d.codigo_seguimiento || '—');

        const elEstado = document.getElementById('detalleClienteEstado');
        if (elEstado) {
            elEstado.innerHTML = typeof badgeEstadoHtml === 'function'
                ? badgeEstadoHtml(d.estado)
                : escapeHtmlCliente(estadoCliente[d.estado] || d.estado);
        }

        setText('detalleClienteTitulo', d.titulo || '—');
        setText('detalleClienteUbicacion', d.ubicacion || '—');
        setText('detalleClienteFecha', formatearFechaCliente(d.fecha_creacion));

        const elDesc = document.getElementById('detalleClienteDescripcion');
        if (elDesc) elDesc.textContent = d.descripcion || '—';

        const wrapRes = document.getElementById('detalleClienteResolucionWrap');
        const elRes = document.getElementById('detalleClienteResolucion');
        if (d.resolucion && String(d.resolucion).trim() !== '') {
            wrapRes?.classList.remove('d-none');
            if (elRes) elRes.textContent = d.resolucion;
        } else {
            wrapRes?.classList.add('d-none');
            if (elRes) elRes.textContent = '';
        }

        pintarHistorialClienteEnModal(Array.isArray(histJson) ? histJson : []);

        cargando?.classList.add('d-none');
        contenido?.classList.remove('d-none');
    } catch (e) {
        console.error(e);
        if (cargando) {
            cargando.innerHTML = '<p class="text-danger small mb-0">No se pudo cargar el detalle.</p>';
            cargando.classList.remove('d-none');
        }
    }
}

document.addEventListener('DOMContentLoaded', () => {
    initPanelIncidencias('cliente');
    if (typeof initMiCuenta === 'function') {
        initMiCuenta();
    }
});

setInterval(() => {
    if (panelIncidenciasRol === 'cliente') {
        refrescarIncidenciasPanel();
    }
}, 60000);
