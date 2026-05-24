let mGestion;

/**
 * Comprueba si el modal muestra la vista de incidencia finalizada (dos columnas).
 * @returns  {boolean} true si #bloqueGestionFinalizada está visible.
 */
function esVistaFinalizada() {
    const bloque = document.getElementById('bloqueGestionFinalizada');
    return bloque && !bloque.classList.contains('d-none');
}

/**
 * Formatea una fecha de MySQL para mostrarla en el modal (es-ES).
 * @param {string|null|undefined} valor fecha en BD o cadena vacia
 * @returns {string} Texto localizado, "—" si no hay dato, o el texto original si no es fecha válida.
 */
/**
 * Escapa texto para insertarlo de forma segura en HTML del historial.
 * @param {string|null|undefined} text
 * @returns {string}
 */
function escapeHtmlGestion(text) {
    if (text == null) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

function formatearFechaModal(valor) {
    if (valor == null || String(valor).trim() === '') return '—';
    var texto = String(valor).trim();
    var paraDate = texto.indexOf('T') === -1 ? texto.replace(' ', 'T') : texto;
    var fecha = new Date(paraDate);
    if (isNaN(fecha.getTime())) return texto;
    return fecha.toLocaleString('es-ES');
}

/**
 *  Muestra u oculta el bloque de resolucion final segun el select de estado (vista activa).
 */
function gestionarVisibilidadResolucion() {
    const selectorEstado = document.getElementById('inc_estado');
    const seccionResolucion = document.getElementById('seccion_resolucion');

    if (selectorEstado && seccionResolucion) {
        seccionResolucion.style.display = (selectorEstado.value === 'finalizada') ? 'block' : 'none';
    }
}

/**
 * Muestra el bloque de notificar al cliente solo si el select de estado cambió respecto al valor cargado.
 */
function gestionarVisibilidadNotificarCliente() {
    const bloque = document.getElementById('bloqueNotificarCliente');
    const selectorEstado = document.getElementById('inc_estado');
    const chk = document.getElementById('notificar_cliente');
    if (!bloque || !selectorEstado) return;

    const estadoInicial = String(selectorEstado.dataset.estadoInicial || '');
    const cambioEstado = selectorEstado.value !== estadoInicial;

    bloque.classList.toggle('d-none', !cambioEstado);
    if (chk) {
        chk.checked = cambioEstado;
    }
}

/**
 * Oculta notificación WhatsApp (vista finalizada o sin cambio de estado).
 */
function ocultarNotificarCliente() {
    const bloque = document.getElementById('bloqueNotificarCliente');
    const chk = document.getElementById('notificar_cliente');
    if (bloque) bloque.classList.add('d-none');
    if (chk) chk.checked = false;
}

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('modalGestion');
    if (modal) {
        mGestion = new bootstrap.Modal(modal);
    }

    const btnGuardar = document.getElementById('btnGuardarGestion');
    if (btnGuardar) {
        btnGuardar.addEventListener('click', guardarCambiosIncidencia);
    }

    const selectorEstado = document.getElementById('inc_estado');
    if (selectorEstado) {
        selectorEstado.addEventListener('change', () => {
            gestionarVisibilidadResolucion();
            gestionarVisibilidadNotificarCliente();
        });
    }

    const selPrioridad = document.getElementById('inc_prioridad');
    if (selPrioridad) {
        selPrioridad.addEventListener('change', () => {
            pintarBadgePrioridad('inc_contexto_prioridad', selPrioridad.value);
        });
    }

    const selPrioridadFin = document.getElementById('inc_prioridad_fin');
    if (selPrioridadFin) {
        selPrioridadFin.addEventListener('change', () => {
            pintarBadgePrioridad('inc_lectura_prioridad', selPrioridadFin.value);
        });
    }
});

/**
 * Obtiene una incidencia por API, prepara la vista del modal y lo abre.
 * @param {number|string} id Identificador de la incidencia
 * @returns {Promise<void>}
 */
async function modalGestion(id) {
    try {
        const respuesta = await fetch(`../../app/api/incidencias/obtener_una.php?id=${id}`);
        const datos = await respuesta.json();

        if (!datos || datos.status) {
            console.error("Error al cargar incidencia:", datos?.msg || datos);
            return;
        }

        await configurarVistaModal(datos.estado, datos);
        await cargarHistorial(id);

        if (!mGestion) {
            mGestion = new bootstrap.Modal(document.getElementById('modalGestion'));
        }
        mGestion.show();
    } catch (error) {
        console.error("Error al cargar la incidencia:", error);
    }
}

/**
 * Clases del badge de prioridad (mismos estilos que la tabla de incidencias).
 * @param {string} prioridad
 * @returns {string}
 */
function clasesPrioridadGestion(prioridad) {
    const v = String(prioridad || '').toLowerCase();
    if (v === 'alta') return 'badge rounded-pill badge-admin-prioridad badge-admin-prioridad--alta';
    if (v === 'media') return 'badge rounded-pill badge-admin-prioridad badge-admin-prioridad--media';
    if (v === 'baja') return 'badge rounded-pill badge-admin-prioridad badge-admin-prioridad--baja';
    return 'badge rounded-pill badge-admin-prioridad badge-admin-prioridad--otro';
}

/**
 * Actualiza un badge de prioridad por id de elemento.
 * @param {string} idElemento
 * @param {string} prioridad
 */
function pintarBadgePrioridad(idElemento, prioridad) {
    const el = document.getElementById(idElemento);
    if (!el) return;
    const pr = prioridad || 'media';
    el.className = clasesPrioridadGestion(pr);
    el.textContent = etiquetaLegible(etiquetasPrioridadIncidencia, pr) || pr;
}

/**
 * Rellena el bloque de solo lectura con título, descripción y prioridad del aviso.
 * @param {Object} dato Respuesta de obtener_una.php
 */
function rellenarResumenIncidencia(dato) {
    const elTitulo = document.getElementById('inc_contexto_titulo');
    const elDesc = document.getElementById('inc_contexto_desc');
    if (elTitulo) elTitulo.textContent = dato.titulo || '—';
    if (elDesc) {
        const texto = (dato.descripcion || '').trim();
        elDesc.textContent = texto !== '' ? texto : 'Sin descripción registrada.';
    }
    pintarBadgePrioridad('inc_contexto_prioridad', dato.prioridad || 'media');
}

/**
 * @param {string} prioridad
 * @returns {string}
 */
function prioridadNormalizada(prioridad) {
    const v = String(prioridad || 'media').toLowerCase();
    return ['baja', 'media', 'alta'].includes(v) ? v : 'media';
}

async function configurarVistaModal(estado, dato) {
    const bloqueActiva = document.getElementById('bloqueGestionActiva');
    const bloqueFinalizada = document.getElementById('bloqueGestionFinalizada');
    const esFinalizada = (estado === 'finalizada');
    const btnGuardar = document.getElementById('btnGuardarGestion');

    if (!esFinalizada) {
        rellenarResumenIncidencia(dato);
    }

    if (bloqueActiva) bloqueActiva.classList.toggle('d-none', esFinalizada);
    if (bloqueFinalizada) bloqueFinalizada.classList.toggle('d-none', !esFinalizada);

    const elId = document.getElementById('inc_id');
    if (elId) elId.value = dato.id;

    const elCodigo = document.getElementById('inc_codigo');
    if (elCodigo) elCodigo.textContent = dato.codigo || '';

    if (btnGuardar) {
        btnGuardar.textContent = esFinalizada ? 'Guardar cambios del informe' : 'Actualizar Incidencia';
    }

    if (esFinalizada) {
        ocultarNotificarCliente();
        document.getElementById('inc_lectura_codigo').textContent = dato.codigo || '—';
        document.getElementById('inc_lectura_titulo').textContent = dato.titulo || '—';
        pintarBadgePrioridad('inc_lectura_prioridad', dato.prioridad || 'media');
        document.getElementById('inc_lectura_fecha').textContent = formatearFechaModal(dato.fecha_creacion);
        document.getElementById('inc_lectura_desc').textContent = dato.descripcion || '—';

        const elPriFin = document.getElementById('inc_prioridad_fin');
        if (elPriFin) elPriFin.value = prioridadNormalizada(dato.prioridad);
        const elResFin = document.getElementById('inc_resolucion_fin');
        if (elResFin) elResFin.value = dato.resolucion || '';
        const elDifFin = document.getElementById('inc_dificultad_fin');
        if (elDifFin) elDifFin.value = dato.dificultad || '';
        const elNotaFin = document.getElementById('nota_tecnica_fin');
        if (elNotaFin) elNotaFin.value = '';
    } else {
        const elEstado = document.getElementById('inc_estado');
        if (elEstado) {
            elEstado.value = dato.estado;
            elEstado.dataset.estadoInicial = dato.estado || 'pendiente';
            elEstado.disabled = false;
        }
        const elPri = document.getElementById('inc_prioridad');
        if (elPri) elPri.value = prioridadNormalizada(dato.prioridad);
        const elDif = document.getElementById('inc_dificultad');
        if (elDif) elDif.value = dato.dificultad || '';
        const inputResolucion = document.getElementById('inc_resolucion');
        if (inputResolucion) inputResolucion.value = dato.resolucion || '';
        const elNota = document.getElementById('nota_tecnica');
        if (elNota) elNota.value = '';

        const selTecnico = document.getElementById('inc_tecnico');
        if (selTecnico) {
            await selectTecnicos('inc_tecnico', dato.id_tecnico);
        }
        gestionarVisibilidadResolucion();
        gestionarVisibilidadNotificarCliente();
    }

    const bloqueActivo = document.getElementById('bloqueHistorialModoActiva');
    const bloqueFin = document.getElementById('bloqueHistorialModoFinalizada');
    if (bloqueActivo) bloqueActivo.classList.toggle('d-none', esFinalizada);
    if (bloqueFin) bloqueFin.classList.toggle('d-none', !esFinalizada);

    if (!esFinalizada) {
        const elCollapse = document.getElementById('collapseHistorial');
        if (elCollapse && elCollapse.classList.contains('show')) {
            const bsCollapse = bootstrap.Collapse.getInstance(elCollapse);
            if (bsCollapse) bsCollapse.hide();
        }
    }
}

/**
 * Envia los datos del modal a actualizar_gestion.php; refresca listados e historial si responde OK.
 */
async function guardarCambiosIncidencia() {
    const btnGuardar = document.getElementById('btnGuardarGestion');
    const elId = document.getElementById('inc_id');
    const vistaFin = esVistaFinalizada();

    const elEstado = vistaFin ? null : document.getElementById('inc_estado');
    const elTecnico = document.getElementById('inc_tecnico');
    const elNota = document.getElementById(vistaFin ? 'nota_tecnica_fin' : 'nota_tecnica');
    const elResolucion = document.getElementById(vistaFin ? 'inc_resolucion_fin' : 'inc_resolucion');
    const elDif = document.getElementById(vistaFin ? 'inc_dificultad_fin' : 'inc_dificultad');
    const elPri = document.getElementById(vistaFin ? 'inc_prioridad_fin' : 'inc_prioridad');
    const bloqueNotif = document.getElementById('bloqueNotificarCliente');
    const chkNotif = document.getElementById('notificar_cliente');
    const notifVisible = bloqueNotif && !bloqueNotif.classList.contains('d-none');
    const elNotificacion = (notifVisible && chkNotif && chkNotif.checked) ? 1 : 0;
    const elCodigo = document.getElementById('inc_codigo')?.textContent || '';

    if (!elId) return;

    const estadoEnvio = vistaFin ? 'finalizada' : (elEstado ? elEstado.value : '');
    if (!estadoEnvio) return;

    const incidenciaActual = (typeof todasIncidencias !== 'undefined')
        ? todasIncidencias.find(i => i.id == elId.value)
        : null;

    const estadoPrevio = incidenciaActual ? incidenciaActual.estado : '';

    const valorResolucion = elResolucion ? elResolucion.value.trim() : '';
    const valorDificultad = elDif ? elDif.value : '';

    if (estadoEnvio === 'finalizada' && estadoPrevio !== 'finalizada' && valorResolucion === '') {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion("Por favor, indica la resolución para poder finalizar la incidencia.", 'danger');
        }
        elResolucion?.focus();
        return;
    }

    if (estadoEnvio === 'finalizada' && estadoPrevio !== 'finalizada' && valorDificultad === '') {
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion("Para finalizar, clasifica la dificultad técnica (baja/media/alta).", 'danger');
        }
        elDif?.focus();
        return;
    }

    if (btnGuardar) {
        btnGuardar.disabled = true;
        btnGuardar.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Guardando...';
    }

    const formData = new FormData();
    formData.append('id', elId.value);
    formData.append('estado', estadoEnvio);
    formData.append('id_tecnico', elTecnico ? elTecnico.value : '');
    formData.append('nota_tecnica', elNota ? elNota.value : '');
    formData.append('inc_resolucion', valorResolucion);
    formData.append('inc_dificultad', valorDificultad);
    if (elPri) {
        formData.append('prioridad', elPri.value);
    }
    formData.append('notificar', elNotificacion);
    formData.append('inc_codigo', elCodigo);

    try {
        const res = await fetch('../../app/api/incidencias/actualizar_gestion.php', {
            method: 'POST',
            body: formData
        });

        const respuesta = await res.json();

        if (respuesta.status === 'success') {
            const instanciaModal = bootstrap.Modal.getInstance(document.getElementById('modalGestion'));
            if (instanciaModal) instanciaModal.hide();

            if (typeof mostrarNotificacion === 'function') {
                mostrarNotificacion(respuesta.msg, 'success');
            }

            if (typeof refrescarIncidenciasPanel === 'function') {
                await refrescarIncidenciasPanel();
            }

            if (elNota) elNota.value = '';
            await cargarHistorial(elId.value);

        } else {
            if (typeof mostrarNotificacion === 'function') {
                mostrarNotificacion("Error: " + respuesta.msg, 'danger');
            }
        }
    } catch (error) {
        console.error("Error detectado:", error);
        if (typeof mostrarNotificacion === 'function') {
            mostrarNotificacion("Fallo crítico en el servidor.", 'danger');
        }
    } finally {
        if (btnGuardar) {
            btnGuardar.disabled = false;
            btnGuardar.textContent = esVistaFinalizada() ? 'Guardar cambios del informe' : 'Actualizar Incidencia';
        }
    }
}

/**
 * Elige el div para usar la linea de tiempo con o sin boton
 * @returns {'contenedorHistorialFin'|'contenedorHistorial'|null} null si no existe contenedor (ej. técnico sin historial colapsado).
 */
function idContenedorHistorialActual() {
    if (esVistaFinalizada()) {
        return document.getElementById('contenedorHistorialFin') ? 'contenedorHistorialFin' : null;
    }
    return document.getElementById('contenedorHistorial') ? 'contenedorHistorial' : null;
}

/**
 * Badges de transición de estado para la línea de tiempo del modal de gestión.
 * @param {string} estadoAnterior
 * @param {string} estadoNuevo
 * @returns {string}
 */
function htmlTransicionEstadoHistorial(estadoAnterior, estadoNuevo) {
    if (typeof badgeEstadoHtml === 'function') {
        if (estadoAnterior === estadoNuevo) {
            return badgeEstadoHtml(estadoNuevo);
        }
        return `${badgeEstadoHtml(estadoAnterior)}<i class="bi bi-arrow-right text-muted mx-1" style="font-size: 0.7rem;"></i>${badgeEstadoHtml(estadoNuevo)}`;
    }
    const legible = (e) => escapeHtmlGestion(etiquetaLegible(etiquetasEstadoIncidencia, e));
    if (estadoAnterior === estadoNuevo) {
        return `<span class="badge rounded-pill bg-primary" style="font-size: 0.7rem;">${legible(estadoNuevo)}</span>`;
    }
    return `<span class="badge rounded-pill bg-light text-dark border" style="font-size: 0.7rem;">${legible(estadoAnterior)}</span>
        <i class="bi bi-arrow-right text-muted" style="font-size: 0.7rem;"></i>
        <span class="badge rounded-pill bg-primary" style="font-size: 0.7rem;">${legible(estadoNuevo)}</span>`;
}

/**
 * Pide el historial por API y lo dibuja en el contenedor que devuelve idContenedorHistorialActual()
 * @param {number|string} id Identificador de la incidencia.
 */
async function cargarHistorial(id) {
    const idElem = idContenedorHistorialActual();
    if (!idElem) return;

    const contenedor = document.getElementById(idElem);
    contenedor.innerHTML = `
        <div class="text-center py-3">
            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
            <p class="small text-muted mt-2">Cargando historial...</p>
        </div>`;

    try {
        const res = await fetch(`../../app/api/historial/listar_por_incidencia.php?id=${id}`);
        const historial = await res.json();

        if (historial.length === 0) {
            contenedor.innerHTML = '<p class="text-muted text-center small my-3">No hay actividad registrada para esta incidencia.</p>';
            return;
        }

        let html = '<div class="timeline-container">';
        historial.forEach(item => {
            const fecha = new Date(item.fecha).toLocaleString('es-ES', {
                day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'
            });

            const html_estados = htmlTransicionEstadoHistorial(item.estado_anterior, item.estado_nuevo);

            const resolucionTexto = (item.resolucion_informe || '').trim();
            const bloqueResolucion =
                item.estado_nuevo === 'finalizada' && resolucionTexto
                    ? `<div class="small mb-2 p-2 rounded border border-success" style="background: #f0fdf4;">
                            <div class="fw-semibold text-success" style="font-size: 0.75rem;">
                                <i class="bi bi-check2-square me-1"></i>Resolución final
                            </div>
                            <p class="mb-0 mt-1 text-dark" style="font-size: 0.8rem; white-space: pre-wrap;">${escapeHtmlGestion(resolucionTexto)}</p>
                       </div>`
                    : '';

            const notaVisible = item.nota_tecnica
                ? `<p class="mb-1 small fw-normal" style="color: #212529; white-space: pre-wrap;">${escapeHtmlGestion(item.nota_tecnica)}</p>`
                : bloqueResolucion
                    ? ''
                    : `<p class="mb-1 small text-muted fst-italic" style="font-size: 0.75rem;">Actualización de gestión sin observaciones</p>`;

            html += `
                <div class="mb-3 border-start border-2 ps-3 position-relative" style="border-color: #dee2e6 !important;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold text-dark" style="font-size: 0.85rem;">
                             <i class="bi bi-person-circle me-1"></i>${escapeHtmlGestion(item.nombre_autor || 'Sistema')}
                        </span>
                        <span class="text-muted" style="font-size: 0.7rem;">${fecha}</span>
                    </div>

                    <div class="d-flex align-items-center flex-wrap gap-1 mb-1">
                        ${html_estados}
                        ${item.nombre_tecnico ? `
                            <span class="ms-2 text-muted" style="font-size: 0.7rem;">
                                <i class="bi bi-person-badge me-1"></i>Asignado a: <strong>${escapeHtmlGestion(item.nombre_tecnico)}</strong>
                            </span>
                        ` : ''}
                    </div>

                    ${bloqueResolucion}
                    ${notaVisible}
                </div>`;
        });
        html += '</div>';
        contenedor.innerHTML = html;

    } catch (error) {
        console.error("Error al cargar historial:", error);
        contenedor.innerHTML = '<p class="text-danger small text-center">Error al conectar con el servidor.</p>';
    }
}
