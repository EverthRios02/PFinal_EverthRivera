/**
 * Gestión de usuarios en el dashboard admin 
 * La vista de “deshabilitados” solo cambia el listado; los técnicos siguen usando la API solo con activos.
 */

let instanciaModal;

/** Si es true, el admin está viendo usuarios con activo = 0. */
let vistaUsuariosInactivos = false;

const buscarActivos = 'Buscar por nombre o email...';
const buscarInactivos = 'Buscar entre usuarios deshabilitados...';

document.addEventListener('DOMContentLoaded', () => {
    const formAlta = document.getElementById('formAltaUsuario');
    if (formAlta) {
        formAlta.addEventListener('submit', enviarAlta);
    }

    const modalEl = document.getElementById('modalEditarUsuario');
    if (modalEl) {
        instanciaModal = new bootstrap.Modal(modalEl);
    }

    const btnGuardar = document.getElementById('btnGuardarCambios');
    if (btnGuardar) {
        btnGuardar.addEventListener('click', guardarEdicionUsuario);
    }

    const btnConfirmar = document.getElementById('btnConfirmarDeshabilitar');
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', ejecutarEliminarUsuario);
    }

    const btnToggle = document.getElementById('btnToggleUsuariosInactivos');
    if (btnToggle) {
        btnToggle.addEventListener('click', () => {
            vistaUsuariosInactivos = !vistaUsuariosInactivos;
            aplicarEstadoVisualModoUsuarios();
            cargarUsuarios();
        });
    }

    aplicarEstadoVisualModoUsuarios();
    cargarUsuarios();
});

/**
 * Ajusta textos y visibilidad (crear usuario / etiqueta del toggle) según el modo de listado.
 */
function aplicarEstadoVisualModoUsuarios() {
    const inputBuscar = document.getElementById('buscarUsuario');
    if (inputBuscar) {
        inputBuscar.placeholder = vistaUsuariosInactivos ? buscarInactivos : buscarActivos;
    }

    const labelToggle = document.getElementById('labelToggleUsuariosInactivos');
    if (labelToggle) {
        labelToggle.textContent = vistaUsuariosInactivos ? 'Ver usuarios activos' : 'Ver deshabilitados';
    }

    const iconoToggle = document.querySelector('#btnToggleUsuariosInactivos i');
    if (iconoToggle) {
        iconoToggle.className = vistaUsuariosInactivos ? 'bi bi-people me-1' : 'bi bi-person-x me-1';
    }

    const btnCrear = document.getElementById('btnCrearUsuario');
    if (btnCrear) {
        btnCrear.classList.toggle('d-none', vistaUsuariosInactivos);
    }

    const btnToggle = document.getElementById('btnToggleUsuariosInactivos');
    if (btnToggle) {
        btnToggle.classList.toggle('active', vistaUsuariosInactivos);
    }
}

/**
 * Devuelve la query string para listar.php respetando filtros y modo activo/inactivo.
 * @returns {string}
 */
function parametrosListadoUsuarios() {
    const inputBuscar = document.getElementById('buscarUsuario');
    const inputRol = document.getElementById('filtroRol');
    const params = new URLSearchParams();

    params.set('q', inputBuscar ? inputBuscar.value : '');
    params.set('rol', inputRol ? inputRol.value : '');

    if (vistaUsuariosInactivos) {
        params.set('inactivos', '1');
    }

    return params.toString();
}

/**
 * Clases de badge Bootstrap según rol (misma lógica que la tabla principal).
 * @param {string} rol
 * @returns {string}
 */
function clasesBadgeRol(rol) {
    if (rol === 'admin') {
        return 'bg-dark';
    }
    if (rol === 'tecnico') {
        return 'bg-info text-dark';
    }
    return 'bg-secondary';
}

/**
 * @param {unknown} text
 * @returns {string}
 */
function escapeHtmlUsuario(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

/**
 * Icono según rol para la columna cargo.
 * @param {string} rol
 * @returns {string}
 */
function iconoRolUsuario(rol) {
    if (rol === 'admin') return 'bi-shield-lock';
    if (rol === 'tecnico') return 'bi-tools';
    return 'bi-person';
}

/**
 * HTML de la columna de acciones: edición + baja en vista activos; reactivar en vista inactivos.
 * @param {{ id: number }} u
 * @returns {string}
 */
function htmlAccionesUsuario(u) {
    const envolverCentrado = (interno) =>
        `<div class="d-inline-flex flex-wrap gap-1 justify-content-center">${interno}</div>`;

    if (vistaUsuariosInactivos) {
        return envolverCentrado(`
            <button type="button" class="btn btn-sm btn-outline-primary" title="Editar"
                onclick="editarUsuario(${u.id})">
                <i class="bi bi-pencil"></i>
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger" title="Reactivar usuario"
                onclick="reactivarUsuario(${u.id})">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>`);
    }

    return envolverCentrado(`
        <button type="button" class="btn btn-sm btn-outline-primary" title="Editar"
            onclick="editarUsuario(${u.id})">
            <i class="bi bi-pencil"></i>
        </button>
        <button type="button" class="btn btn-sm btn-outline-danger" title="Deshabilitar"
            onclick="eliminarUsuario(${u.id})">
            <i class="bi bi-trash"></i>
        </button>`);
}

/**
 * Una fila de la tabla de usuarios.
 * @param {Object} u Registro devuelto por listar.php
 * @returns {string}
 */
function htmlFilaUsuario(u) {
    const marca = vistaUsuariosInactivos
        ? '<span class="badge bg-secondary ms-1" style="font-size:0.65rem;">Deshabilitado</span>'
        : '';

    const nombreHtml = `<strong>${escapeHtmlUsuario(u.nombre)}</strong>${marca}`;
    const rolTexto = etiquetaLegible(etiquetasRol, u.rol);

    return `
        <tr>
            <td>${htmlConIcono('bi-person', nombreHtml, 'text-primary')}</td>
            <td>${htmlConIcono('bi-envelope', escapeHtmlUsuario(u.email), 'text-muted')}</td>
            <td class="d-none d-lg-table-cell">${u.telefono
        ? htmlConIcono('bi-telephone', escapeHtmlUsuario(u.telefono), 'text-muted')
        : '<span class="text-muted">—</span>'}</td>
            <td><span class="badge ${clasesBadgeRol(u.rol)} d-inline-flex align-items-center gap-1"><i class="bi ${iconoRolUsuario(u.rol)}" aria-hidden="true"></i>${rolTexto}</span></td>
            <td class="text-center">${htmlAccionesUsuario(u)}</td>
        </tr>`;
}

/**
 * Tarjeta de un usuario para el listado en móvil.
 * @param {Object} u
 * @returns {string}
 */
function htmlTarjetaUsuario(u) {
    const marca = vistaUsuariosInactivos
        ? '<span class="badge bg-secondary ms-1" style="font-size:0.65rem;">Deshabilitado</span>'
        : '';
    const rolTexto = etiquetaLegible(etiquetasRol, u.rol);
    const telefonoLinea = u.telefono
        ? `<p class="small text-muted mb-0 d-flex align-items-center gap-2">
            <i class="bi bi-telephone flex-shrink-0" aria-hidden="true"></i>
            <span>${escapeHtmlUsuario(u.telefono)}</span>
           </p>`
        : '<p class="small text-muted mb-0"><i class="bi bi-telephone me-1" aria-hidden="true"></i>—</p>';

    return `
        <article class="card usuario-card mb-2 border shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap align-items-start justify-content-between gap-2 mb-2">
                    <h3 class="h6 fw-semibold mb-0 usuario-card__titulo d-flex align-items-center flex-wrap gap-1">
                        <i class="bi bi-person text-primary flex-shrink-0" aria-hidden="true"></i>
                        <span>${escapeHtmlUsuario(u.nombre)}</span>${marca}
                    </h3>
                    <span class="badge ${clasesBadgeRol(u.rol)} d-inline-flex align-items-center gap-1">
                        <i class="bi ${iconoRolUsuario(u.rol)}" aria-hidden="true"></i>${rolTexto}
                    </span>
                </div>
                <p class="small text-muted mb-1 d-flex align-items-start gap-2">
                    <i class="bi bi-envelope flex-shrink-0 mt-1" aria-hidden="true"></i>
                    <span class="text-break">${escapeHtmlUsuario(u.email)}</span>
                </p>
                ${telefonoLinea}
                <div class="pt-2 mt-2 border-top usuario-card__acciones">
                    ${htmlAccionesUsuario(u)}
                </div>
            </div>
        </article>`;
}

/**
 * Pinta las tarjetas del listado en pantallas pequeñas.
 * @param {Array<Object>} lista
 */
function pintarUsuariosCards(lista) {
    const cont = document.getElementById('usuariosCards');
    if (!cont) return;
    cont.innerHTML = lista.map((u) => htmlTarjetaUsuario(u)).join('');
}

/**
 * Muestra u oculta el aviso vacío y alterna tabla (desktop) / tarjetas (móvil).
 * @param {boolean} visible
 * @param {{ titulo?: string, texto?: string, error?: boolean }} [opts]
 */
function mostrarVacioUsuarios(visible, opts = {}) {
    const wrap = document.getElementById('usuariosTablaWrap');
    const cards = document.getElementById('usuariosCards');
    const vacio = document.getElementById('mensajeVacioUsuarios');
    const titulo = document.getElementById('mensajeVacioUsuariosTitulo');
    const texto = document.getElementById('mensajeVacioUsuariosTexto');
    const icono = vacio ? vacio.querySelector('.bi') : null;

    if (wrap) {
        if (visible) {
            wrap.classList.add('d-none');
            wrap.classList.remove('d-md-block');
        } else {
            wrap.classList.add('d-none', 'd-md-block');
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

    if (visible) {
        if (titulo && opts.titulo) titulo.textContent = opts.titulo;
        if (texto && opts.texto) texto.textContent = opts.texto;
        if (vacio) {
            vacio.classList.toggle('border-danger', Boolean(opts.error));
            vacio.classList.toggle('bg-light', !opts.error);
        }
        if (icono) {
            icono.className = opts.error
                ? 'bi bi-exclamation-triangle text-danger'
                : 'bi bi-search text-muted';
            icono.style.fontSize = '3rem';
        }
        if (titulo) titulo.classList.toggle('text-danger', Boolean(opts.error));
    } else if (vacio) {
        vacio.classList.remove('border-danger');
        vacio.classList.add('bg-light');
        if (titulo) titulo.classList.remove('text-danger');
        if (icono) {
            icono.className = 'bi bi-search text-muted';
            icono.style.fontSize = '3rem';
        }
    }

    if (vacio) vacio.classList.toggle('d-none', !visible);
}

/**
 * Envia los datos del usuario al crear uno nuevo
 * @param {*} evento submit del alta del formulario
 */
async function enviarAlta(e) {
    e.preventDefault();
    const V = window.ValidacionFormulario;
    const nombre = e.target.querySelector('[name="nombre"]')?.value?.trim() || '';
    const email = e.target.querySelector('[name="email"]')?.value?.trim() || '';
    const telefono = e.target.querySelector('[name="telefono"]')?.value?.trim() || '';
    const rol = e.target.querySelector('[name="rol"]')?.value?.trim() || '';

    if (!nombre || !email || !rol) {
        mostrarNotificacion('Nombre, correo y rol son obligatorios.', 'danger');
        return;
    }
    if (V && !V.esEmailValido(email)) {
        mostrarNotificacion('El correo electrónico no es válido.', 'danger');
        return;
    }
    if (V && telefono && !V.esTelefonoValido(telefono, false)) {
        mostrarNotificacion('El teléfono no tiene un formato válido.', 'danger');
        return;
    }

    const formData = new FormData(e.target);
    try {
        const respuesta = await fetch('../../app/api/usuarios/crear.php', {
            method: 'POST',
            body: formData
        });
        const datos = await respuesta.json();

        if (datos.status === 'success') {
            mostrarNotificacion(datos.msg, 'success');
            const modalElement = document.getElementById('modalAltaUsuario');
            const instancia = bootstrap.Modal.getInstance(modalElement);
            if (instancia) {
                instancia.hide();
            }
            e.target.reset();
            await cargarUsuarios();
        } else {
            mostrarNotificacion('Error: ' + datos.msg, 'danger');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarNotificacion('Error crítico en el servidor', 'danger');
    }
}
/**
 * Funcion para editar los campos segun el id del usuario
 * @param {*} id dl usuarios a editar
 */
async function editarUsuario(id) {
    try {
        const response = await fetch(`../../app/api/usuarios/obtener_uno.php?id=${encodeURIComponent(id)}`);
        const datos = await response.json();

        if (datos && !datos.status) {
            document.getElementById('edit_user_id').value = datos.id;
            document.getElementById('edit_nombre').value = datos.nombre;
            document.getElementById('edit_email').value = datos.email;
            document.getElementById('edit_telefono').value = datos.telefono || '';
            document.getElementById('edit_rol').value = datos.rol;
            document.getElementById('edit_password').value = '';
            instanciaModal.show();
        } else if (datos && datos.msg) {
            mostrarNotificacion(datos.msg, 'danger');
        }
    } catch (error) {
        console.error('Error al obtener datos:', error);
        mostrarNotificacion('No se pudo cargar la información.', 'danger');
    }
}

/**
 * Guarda los cambios realizado en el usuario
 */
async function guardarEdicionUsuario() {
    const id = document.getElementById('edit_user_id').value;
    const nombre = document.getElementById('edit_nombre').value.trim();
    const email = document.getElementById('edit_email').value.trim();
    const rol = document.getElementById('edit_rol')?.value;
    const telefono = document.getElementById('edit_telefono').value.trim();
    const passNueva = document.getElementById('edit_password').value.trim();

    const V = window.ValidacionFormulario;

    if (!nombre || !email) {
        mostrarNotificacion('Campos obligatorios vacíos.', 'danger');
        return;
    }
    if (V && !V.esEmailValido(email)) {
        mostrarNotificacion('El correo electrónico no es válido.', 'danger');
        return;
    }
    if (V && telefono && !V.esTelefonoValido(telefono, false)) {
        mostrarNotificacion('El teléfono no tiene un formato válido.', 'danger');
        return;
    }
    if (passNueva !== '' && passNueva.length < 6) {
        mostrarNotificacion('La nueva contraseña debe tener al menos 6 caracteres.', 'danger');
        return;
    }

    const datosEnvio = { id, nombre, email, rol, telefono };
    if (passNueva !== '') {
        datosEnvio.nueva_pass = passNueva;
    }

    try {
        const response = await fetch('../../app/api/usuarios/actualizar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(datosEnvio)
        });
        const res = await response.json();

        if (res.status === 'success' || res.status === 'ok') {
            mostrarNotificacion(res.msg, 'success');
            instanciaModal.hide();
            await cargarUsuarios();
        } else {
            mostrarNotificacion('Error: ' + res.msg, 'danger');
        }
    } catch (error) {
        console.error('Error al actualizar:', error);
    }
}
/**
 * Deshabilita un usuario
 * @param {*} id id del usario a deshabilitar
 */
function eliminarUsuario(id) {
    document.getElementById('idUsuarioAEliminar').value = id;
    const modalEliminar = new bootstrap.Modal(document.getElementById('modalConfirmarEliminar'));
    modalEliminar.show();
}

async function ejecutarEliminarUsuario() {
    const id = document.getElementById('idUsuarioAEliminar').value;
    const btn = document.getElementById('btnConfirmarDeshabilitar');

    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Procesando...';

    try {
        const response = await fetch(`../../app/api/usuarios/borrar.php?id=${encodeURIComponent(id)}`);
        const res = await response.json();

        if (res.status === 'ok' || res.status === 'success') {
            mostrarNotificacion(res.msg, 'success');
            const modalEl = document.getElementById('modalConfirmarEliminar');
            const instancia = bootstrap.Modal.getInstance(modalEl);
            if (instancia) {
                instancia.hide();
            }
            await cargarUsuarios();
        } else {
            mostrarNotificacion('Error: ' + res.msg, 'danger');
        }
    } catch (error) {
        console.error('Error al deshabilitar:', error);
    } finally {
        btn.disabled = false;
        btn.innerHTML = 'Deshabilitar';
    }
}

/**
 * Reactiva un usuario (activo 0 → 1) y vuelve al listado de activos para que reaparezca en la tabla habitual.
 * @param {number|string} id
 */
async function reactivarUsuario(id) {
    try {
        const response = await fetch(`../../app/api/usuarios/reactivar.php?id=${encodeURIComponent(id)}`);
        const res = await response.json();

        if (res.status === 'ok' || res.status === 'success') {
            mostrarNotificacion(res.msg, 'success');
            vistaUsuariosInactivos = false;
            aplicarEstadoVisualModoUsuarios();
            await cargarUsuarios();
        } else {
            mostrarNotificacion('Error: ' + (res.msg || 'No se pudo reactivar'), 'danger');
        }
    } catch (error) {
        console.error('Error al reactivar:', error);
        mostrarNotificacion('Fallo de conexión al reactivar el usuario.', 'danger');
    }
}
/**
 * Carga usuarios en la tabla del admin: usa parametrosListadoUsuarios() (q, rol, inactivos).
 * Si la respuesta no es un array, muestra error; si el array está vacío, un mensaje según el modo.
 */
async function cargarUsuarios() {
    const inputBuscar = document.getElementById('buscarUsuario');
    const inputRol = document.getElementById('filtroRol');
    const tabla = document.getElementById('usuarios');
    if (!inputBuscar || !inputRol || !tabla) {
        return;
    }

    try {
        const response = await fetch(`../../app/api/usuarios/listar.php?${parametrosListadoUsuarios()}`);
        const usuarios = await response.json();

        if (!Array.isArray(usuarios)) {
            mostrarVacioUsuarios(true, {
                titulo: 'Error al cargar',
                texto: 'No se pudo obtener el listado de usuarios.',
                error: true,
            });
            return;
        }

        if (usuarios.length === 0) {
            const tituloVacío = vistaUsuariosInactivos
                ? 'Sin usuarios deshabilitados'
                : 'No hay coincidencias';
            const textoVacío = vistaUsuariosInactivos
                ? 'No hay usuarios deshabilitados con este criterio.'
                : 'Prueba con otro filtro o término de búsqueda.';
            mostrarVacioUsuarios(true, { titulo: tituloVacío, texto: textoVacío });
            return;
        }

        mostrarVacioUsuarios(false);
        tabla.innerHTML = usuarios.map((u) => htmlFilaUsuario(u)).join('');
        pintarUsuariosCards(usuarios);
    } catch (error) {
        console.error('Error cargando usuarios:', error);
        mostrarVacioUsuarios(true, {
            titulo: 'Error de conexión',
            texto: 'No se pudo cargar el listado. Inténtalo de nuevo.',
            error: true,
        });
    }
}
