/**
 * Pide datos a una URL y devuelve el JSON (uso genérico en varias pantallas).
 * @param {string} path URL del endpoint.
 * @returns {Object|Array|null} Respuesta del servidor o null si hay error.
 */
async function cargarIncidencias(path) {
    try {
        const respuesta = await fetch (path);
        const datos = await respuesta.json();
        return datos;
    } catch (error) {
        console.error('Error al cargar los datos', error); 
       return null
    }
}

/**
 * Rellena un tbody con filas según la configuración de columnas.
 * @param {Array<Object>} datos Filas a mostrar.
 * @param {Array<Object>} configuracion Definición de columnas (key, formato, etc.).
 * @param {string} idContenedor id del tbody (por ejemplo "incidencias").
 * @param {Function|null} funcion Si se pasa, añade una columna extra con botón de gestión.
 */
function crearTabla(datos, configuracion, idContenedor,funcion) {
    const tabla =  document.getElementById(idContenedor);
    if(!tabla) return;
    tabla.innerHTML = '';
    datos.forEach(elemento => {
        const fila  =  document.createElement('tr');
        configuracion.forEach( titulo =>{
            const td = document.createElement('td');
            const valorOriginal = elemento[titulo.key];
            if (titulo.claseTd) {
                titulo.claseTd.split(/\s+/).filter(Boolean).forEach((c) => td.classList.add(c));
            }
            if(typeof titulo.formato === 'function'){
                td.innerHTML = titulo.formato(valorOriginal);
            }
            else{
                td.textContent = valorOriginal || '---';
            }
            fila.appendChild(td);
        });
        if(funcion){
            const tdBtn = document.createElement('td');
            tdBtn.classList.add('text-center');
            const btn = crearBoton(funcion, elemento.id);
            if (btn) {
                tdBtn.appendChild(btn);
                fila.appendChild(tdBtn);
            }
        }
        tabla.appendChild(fila);
    });
}

/**
 * Crea el botón con icono de engranaje que llama a una función al hacer clic.
 * @param {Function} nombreFuncion Función a ejecutar (por ejemplo modalGestion).
 * @param {number|string} idBoton Id que se pasa a esa función.
 * @returns {HTMLButtonElement|undefined} El botón creado, o undefined si la función no es válida.
 */
function crearBoton(nombreFuncion, idBoton){
    if(typeof nombreFuncion !== 'function') return;

    const boton = document.createElement('button');
    boton.type = 'button';
    boton.classList.add('btn', 'btn-sm', 'btn-outline-primary');
    boton.title = 'Gestionar incidencia';
    boton.innerHTML = '<i class="bi bi-gear-fill"></i>';
    boton.dataset.id = idBoton;
    boton.addEventListener('click', () => { nombreFuncion(idBoton); });
    return boton;
}

/**
 * Rellena un select con los técnicos activos del sistema.
 * @param {string} idSelect id del elemento select en el HTML.
 * @param {number|string|null} [idAsignado=null] Técnico que debe quedar preseleccionado.
 */
async function selectTecnicos(idSelect, idAsignado = null) {
    const select = document.getElementById(idSelect);
    if(!select) return;

    try {
        const res = await fetch('../../app/api/usuarios/listar.php');
        const tecnicos = await res.json();

        select.innerHTML = '<option value="">Sin asignar / Seleccionar...</option>';

        tecnicos.forEach(t => {
            // Solo añadimos si es técnico
            if(t.rol === 'tecnico') {
                const seleccion = (t.id == idAsignado) ? 'selected' : '';
                select.innerHTML += `<option value="${t.id}" ${seleccion}>${t.nombre}</option>`;
            }
        });
    } catch (error) {
        console.error("Error al cargar técnicos: ", error);
    }
}
/** @type {object|null} Instancia Bootstrap Toast reutilizada */
let toastNotificacionInstancia = null;

const clasesToast = ['toast-notificacion--success', 'toast-notificacion--danger', 'toast-notificacion--warning'];

const configToast = {
    success: {
        clase: 'toast-notificacion--success',
        icon: 'bi-check-circle-fill',
        titulo: 'Correcto',
        cerrarBlanco: true,
    },
    danger: {
        clase: 'toast-notificacion--danger',
        icon: 'bi-x-circle-fill',
        titulo: 'Error',
        cerrarBlanco: true,
    },
    warning: {
        clase: 'toast-notificacion--warning',
        icon: 'bi-exclamation-triangle-fill',
        titulo: 'Aviso',
        cerrarBlanco: true,
    },
};

/**
 * @param {string} [tipo]
 * @returns {'success'|'danger'|'warning'}
 */
function normalizarTipoToast(tipo) {
    const t = String(tipo || 'success').toLowerCase();
    if (t === 'danger' || t === 'error' || t === 'fallo') return 'danger';
    if (t === 'warning' || t === 'warn' || t === 'advertencia') return 'warning';
    return 'success';
}

/**
 * Muestra una notificación Toast (éxito, error o advertencia).
 * @param {string} mensaje Texto a mostrar.
 * @param {string} [tipo='success'] success | danger | warning (también error, advertencia).
 */
function mostrarNotificacion(mensaje, tipo = 'success') {
    const toastEl = document.getElementById('toastNotificacion');
    const toastMsg = document.getElementById('toastMensaje');
    const toastIcon = document.getElementById('toastIcon');
    const toastTitulo = document.getElementById('toastTitulo');
    const toastCerrar = document.getElementById('toastCerrar');

    if (!toastEl || !toastMsg) {
        console.error('No se encontró el HTML del Toast');
        return;
    }

    const clave = normalizarTipoToast(tipo);
    const cfg = configToast[clave];

    toastEl.classList.remove(...clasesToast);
    toastEl.classList.add(cfg.clase);

    if (toastIcon) {
        toastIcon.className = `bi ${cfg.icon} toast-notificacion__icon`;
    }
    if (toastTitulo) {
        toastTitulo.textContent = cfg.titulo;
    }
    if (toastCerrar) {
        toastCerrar.classList.toggle('btn-close-white', cfg.cerrarBlanco);
    }

    toastMsg.textContent = mensaje;

    if (typeof bootstrap === 'undefined') return;

    if (!toastNotificacionInstancia) {
        toastNotificacionInstancia = bootstrap.Toast.getOrCreateInstance(toastEl);
    }
    toastNotificacionInstancia.show();
}

/** Textos legibles para valores guardados en BD (solo presentación). */
const etiquetasRol = {
    admin: 'Administrador',
    tecnico: 'Técnico',
    cliente_fijo: 'Cliente',
};

const etiquetasEstadoIncidencia = {
    pendiente: 'Pendiente',
    en_curso: 'En curso',
    finalizada: 'Finalizada',
};

const etiquetasPrioridadIncidencia = {
    alta: 'Alta',
    media: 'Media',
    baja: 'Baja',
};

/**
 * @param {Record<string, string>} mapa
 * @param {string|null|undefined} clave Valor tal como viene de la BD.
 * @returns {string}
 */
function etiquetaLegible(mapa, clave) {
    if (clave == null || String(clave).trim() === '' || clave === '—') return '—';
    const s = String(clave);
    return mapa[s] || mapa[s.toLowerCase()] || s;
}

/**
 * Celda o bloque con icono Bootstrap (tablas y tarjetas).
 * @param {string} iconoBi Clase bi-* sin prefijo "bi " (ej. "bi-person").
 * @param {string} contenidoHtml
 * @param {string} [claseIcono='text-muted']
 * @returns {string}
 */
function htmlConIcono(iconoBi, contenidoHtml, claseIcono = 'text-muted') {
    if (!iconoBi) return contenidoHtml;
    return (
        `<span class="tabla-celda-con-icono d-inline-flex align-items-center gap-1">` +
        `<i class="bi ${iconoBi} ${claseIcono} tabla-celda-con-icono__ico" aria-hidden="true"></i>` +
        `<span>${contenidoHtml}</span></span>`
    );
}

document.addEventListener('DOMContentLoaded', () => {
    const hash = window.location.hash;
    if (!hash) return;
    const trigger = document.querySelector(`[data-bs-target="${hash}"]`);
    if (trigger && typeof bootstrap !== 'undefined') {
        new bootstrap.Tab(trigger).show();
    }
});