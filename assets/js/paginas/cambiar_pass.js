const min_longitud_pass = 6;
const ids_campos_pass = ['pass_actual', 'pass1', 'pass2'];

function limpiarMensajeCambiarPass() {
    const msg = document.getElementById('cambiarPassMensaje');
    if (msg) {
        msg.textContent = '';
        msg.className = 'd-none';
    }
}

/**
 * @param {string} texto
 * @param {'success'|'danger'|'warning'} [tipo='danger']
 */
function avisoCambiarPass(texto, tipo = 'danger') {
    limpiarMensajeCambiarPass();
    if (typeof mostrarNotificacion === 'function') {
        mostrarNotificacion(texto, tipo);
    }
}

/**
 * @param {string} id
 */
function marcarInvalido(id) {
    document.getElementById(id)?.classList.add('is-invalid');
}

/**
 * Limpia estado de error visual en los campos.
 */
function limpiarErroresCamposCambiarPass() {
    ids_campos_pass.forEach((id) => {
        document.getElementById(id)?.classList.remove('is-invalid');
    });
}

/**
 * @returns {string|null} Mensaje de error o null si es válido
 */
function validarFormularioCambiarPass() {
    const actual = document.getElementById('pass_actual')?.value ?? '';
    const p1 = document.getElementById('pass1')?.value ?? '';
    const p2 = document.getElementById('pass2')?.value ?? '';

    limpiarErroresCamposCambiarPass();

    if (!actual.trim()) {
        marcarInvalido('pass_actual');
        return 'Indica la contraseña actual.';
    }
    if (!p1.trim()) {
        marcarInvalido('pass1');
        return 'Indica la nueva contraseña.';
    }
    if (!p2.trim()) {
        marcarInvalido('pass2');
        return 'Confirma la nueva contraseña.';
    }
    if (p1.length < min_longitud_pass) {
        marcarInvalido('pass1');
        marcarInvalido('pass2');
        return `La nueva contraseña debe tener al menos ${min_longitud_pass} caracteres.`;
    }
    if (p1 !== p2) {
        marcarInvalido('pass1');
        marcarInvalido('pass2');
        return 'Las contraseñas nuevas no coinciden.';
    }
    if (actual === p1) {
        marcarInvalido('pass1');
        return 'La nueva contraseña debe ser distinta de la actual.';
    }
    return null;
}

const formCambiarPass = document.getElementById('formCambiarPass');
if (formCambiarPass) {
    formCambiarPass.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');

        const error = validarFormularioCambiarPass();
        if (error) {
            avisoCambiarPass(error);
            return;
        }

        if (!formCambiarPass.checkValidity()) {
            formCambiarPass.classList.add('was-validated');
            avisoCambiarPass('Revisa los campos del formulario.');
            return;
        }

        limpiarErroresCamposCambiarPass();
        limpiarMensajeCambiarPass();

        btn.disabled = true;
        try {
            const res = await fetch('../../app/api/usuarios/actualizar.php', {
                method: 'POST',
                body: new FormData(formCambiarPass),
            });

            const datos = await res.json();

            if (datos.status === 'success') {
                avisoCambiarPass('¡Contraseña actualizada! Redirigiendo…', 'success');
                setTimeout(() => {
                    window.location.href = '../../index.php';
                }, 1500);
            } else {
                throw new Error(datos.msg || 'No se pudo actualizar la contraseña.');
            }
        } catch (err) {
            avisoCambiarPass(err.message || 'Error de conexión con el servidor.');
            btn.disabled = false;
        }
    });

    ids_campos_pass.forEach((id) => {
        document.getElementById(id)?.addEventListener('input', () => {
            document.getElementById(id)?.classList.remove('is-invalid');
        });
    });
}
