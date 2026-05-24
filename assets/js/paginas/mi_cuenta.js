/**
 * Panel Mi cuenta (cliente, técnico y admin).
 * Requiere window.MI_PERFIL opcional desde PHP; usa mi_perfil.php como respaldo.
 */

const ids_pass_nuevas = ['mi_cuenta_pass_actual', 'mi_cuenta_pass_nueva'];

function limpiarMensajeMiCuenta() {
    const msg = document.getElementById('miCuentaMensaje');
    if (msg) {
        msg.textContent = '';
        msg.className = 'd-none';
    }
}

function avisoMiCuenta(texto, tipo = 'danger') {
    limpiarMensajeMiCuenta();
    if (typeof mostrarNotificacion === 'function') {
        mostrarNotificacion(texto, tipo);
    }
}

/**
 * @param {string} id
 * @param {string|number|null|undefined} val
 */
function setCampoMiCuenta(id, val) {
    const el = document.getElementById(id);
    if (el) el.value = val ?? '';
}

/** Nunca precargar contraseñas. */
function limpiarCamposContrasenaMiCuenta() {
    ids_pass_nuevas.forEach((id) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.value = '';
        el.defaultValue = '';
    });
}

/**
 * @param {{ id?: number|string, nombre?: string, email?: string, telefono?: string }} perfil
 */
function rellenarFormularioMiCuenta(perfil) {
    if (!perfil?.id) return;

    setCampoMiCuenta('mi_cuenta_id', perfil.id);
    setCampoMiCuenta('mi_cuenta_nombre', perfil.nombre);
    setCampoMiCuenta('mi_cuenta_email', perfil.email);
    setCampoMiCuenta('mi_cuenta_telefono', perfil.telefono);

    const emailEl = document.getElementById('mi_cuenta_email');
    if (emailEl && perfil.email) {
        emailEl.defaultValue = String(perfil.email);
    }

    limpiarCamposContrasenaMiCuenta();
}

async function cargarMiCuenta() {
    const form = document.getElementById('formMiCuenta');
    if (!form) return;

    if (window.MI_PERFIL?.id) {
        rellenarFormularioMiCuenta(window.MI_PERFIL);
    }

    try {
        const res = await fetch('../../app/api/usuarios/mi_perfil.php');
        const json = await res.json();
        if (json.status !== 'success' || !json.data) return;

        window.MI_PERFIL = json.data;
        rellenarFormularioMiCuenta(json.data);
    } catch (e) {
        console.error('Mi cuenta:', e);
    }
}

/**
 * @param {SubmitEvent} ev
 */
async function guardarMiCuenta(ev) {
    ev.preventDefault();
    limpiarMensajeMiCuenta();
    const btn = document.getElementById('btnGuardarMiCuenta');

    const nombre = document.getElementById('mi_cuenta_nombre')?.value?.trim() || '';
    const email = document.getElementById('mi_cuenta_email')?.value?.trim() || '';
    const telefono = document.getElementById('mi_cuenta_telefono')?.value?.trim() || '';
    const V = window.ValidacionFormulario;

    if (!nombre) {
        avisoMiCuenta('El nombre es obligatorio.');
        return;
    }
    if (!V?.esEmailValido(email)) {
        avisoMiCuenta('Introduce un correo electrónico válido.');
        return;
    }
    if (telefono && V && !V.esTelefonoValido(telefono, false)) {
        avisoMiCuenta('El teléfono no tiene un formato válido (mínimo 9 dígitos).');
        return;
    }

    const payload = {
        id: document.getElementById('mi_cuenta_id')?.value,
        nombre,
        email,
        telefono,
    };

    const passActual = document.getElementById('mi_cuenta_pass_actual')?.value || '';
    const passNueva = document.getElementById('mi_cuenta_pass_nueva')?.value || '';
    if (passActual || passNueva) {
        if (!passActual || !passNueva) {
            avisoMiCuenta('Para cambiar la contraseña, rellena la actual y la nueva.');
            return;
        }
        payload.pass_actual = passActual;
        payload.nueva_pass = passNueva;
    }

    if (btn) btn.disabled = true;

    try {
        const res = await fetch('../../app/api/usuarios/actualizar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data.status === 'success') {
            const cambioPass = Boolean(passActual && passNueva);
            const perfil = window.MI_PERFIL || {};
            const soloContrasena = cambioPass
                && payload.nombre === (perfil.nombre ?? '')
                && payload.email === (perfil.email ?? '')
                && (payload.telefono || '') === (perfil.telefono || '');
            let textoToast = 'Datos de cuenta actualizados correctamente.';
            if (soloContrasena) {
                textoToast = 'Contraseña actualizada correctamente.';
            } else if (cambioPass) {
                textoToast = 'Datos y contraseña actualizados correctamente.';
            }
            avisoMiCuenta(textoToast, 'success');
            window.MI_PERFIL = {
                ...window.MI_PERFIL,
                id: payload.id,
                nombre: payload.nombre,
                email: payload.email,
                telefono: payload.telefono,
            };
            rellenarFormularioMiCuenta(window.MI_PERFIL);
        } else {
            throw new Error(data.msg || 'Error al guardar');
        }
    } catch (e) {
        avisoMiCuenta(e.message || 'Error al guardar.');
    } finally {
        if (btn) btn.disabled = false;
    }
}

/** Inicializa el panel Mi cuenta si existe en la página. */
function initMiCuenta() {
    const form = document.getElementById('formMiCuenta');
    if (!form) return;

    cargarMiCuenta();
    form.addEventListener('submit', guardarMiCuenta);

    document.querySelector('[data-bs-target="#seccion-cuenta"]')?.addEventListener('shown.bs.tab', () => {
        if (window.MI_PERFIL?.id) {
            rellenarFormularioMiCuenta(window.MI_PERFIL);
        } else {
            limpiarCamposContrasenaMiCuenta();
        }
    });
}
