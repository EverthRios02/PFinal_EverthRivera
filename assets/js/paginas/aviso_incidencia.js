/**
 * Utilidades de pestañas del dashboard (nueva incidencia, mi cuenta).
 */

/**
 * Activa una pestaña del dashboard por selector.
 * @param {string} targetSelector Ej. #seccion-nueva
 */
function activarTabDashboard(targetSelector) {
    const btn = document.querySelector(`[data-bs-target="${targetSelector}"]`);
    if (btn && typeof bootstrap !== 'undefined') {
        bootstrap.Tab.getOrCreateInstance(btn).show();
    }
}

/**
 * Activa pestañas según ?tab= o hash en la URL.
 */
function activarTabsDashboardSiCorresponde() {
    const tabParam = new URLSearchParams(window.location.search).get('tab');
    let target = window.location.hash;

    if (tabParam === 'nueva') {
        target = '#seccion-nueva';
    } else if (tabParam === 'cuenta') {
        target = '#seccion-cuenta';
    }

    if (target === '#seccion-nueva' || target === '#seccion-cuenta') {
        activarTabDashboard(target);
    }
}

/**
 * @param {SubmitEvent} ev
 */
function validarFormularioAviso(ev) {
    const V = window.ValidacionFormulario;
    if (!V) return true;

    const nombre = document.getElementById('aviso_nombre')?.value?.trim() || '';
    const telefono = document.getElementById('aviso_telefono')?.value?.trim() || '';
    const titulo = document.getElementById('aviso_titulo')?.value?.trim() || '';
    const ubicacion = document.getElementById('aviso_ubicacion')?.value?.trim() || '';
    const descripcion = document.getElementById('aviso_descripcion')?.value?.trim() || '';

    if (!nombre || !titulo || !ubicacion || !descripcion) {
        ev.preventDefault();
        alert('Completa todos los campos obligatorios.');
        return false;
    }
    if (!V.esTelefonoValido(telefono, true)) {
        ev.preventDefault();
        alert('Introduce un teléfono válido (mínimo 9 dígitos, con o sin prefijo +34).');
        return false;
    }
    return true;
}

/**
 * Etiqueta flotante en textarea (Bootstrap no siempre detecta :placeholder-shown).
 * @param {HTMLTextAreaElement|null} textarea
 */
function sincronizarFloatingDescripcion(textarea) {
    const wrap = textarea?.closest('.form-floating');
    if (!wrap) return;

    const actualizar = () => {
        wrap.classList.toggle('form-floating--filled', textarea.value.trim().length > 0);
    };

    textarea.addEventListener('input', actualizar);
    actualizar();
}

document.addEventListener('DOMContentLoaded', () => {
    activarTabsDashboardSiCorresponde();

    const formAviso = document.getElementById('formNuevaIncidencia');
    if (formAviso) {
        formAviso.addEventListener('submit', validarFormularioAviso);
    }

    sincronizarFloatingDescripcion(document.getElementById('aviso_descripcion'));
});
