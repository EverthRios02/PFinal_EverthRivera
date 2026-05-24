<div class="tab-pane fade" id="seccion-usuarios" role="tabpanel">
    <header class="usuarios-panel-header mb-3">
        <h2 class="usuarios-panel-header__titulo">
            <i class="bi bi-people" aria-hidden="true"></i>
            Gestión de usuarios
        </h2>
        <p class="text-muted small mb-0 usuarios-panel-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Crea cuentas, filtra y administra los usuarios del sistema.
        </p>
    </header>

    <section class="usuarios-panel-bloque usuarios-panel-bloque--acciones mb-3" aria-labelledby="usuarios-titulo-acciones">
        <h3 id="usuarios-titulo-acciones" class="usuarios-panel-bloque__titulo">
            <i class="bi bi-sliders" aria-hidden="true"></i>
            Acciones
        </h3>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <button type="button" id="btnCrearUsuario" class="btn btn-success btn-sm px-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalAltaUsuario">
                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>Crear nuevo usuario
            </button>
            <button type="button" id="btnToggleUsuariosInactivos" class="btn btn-outline-secondary btn-sm px-3 shadow-sm" title="Mostrar u ocultar cuentas deshabilitadas">
                <i class="bi bi-person-x me-1" aria-hidden="true"></i>
                <span id="labelToggleUsuariosInactivos">Ver deshabilitados</span>
            </button>
        </div>
    </section>

    <section class="usuarios-panel-bloque usuarios-panel-bloque--listado" aria-labelledby="usuarios-titulo-listado">
        <h3 id="usuarios-titulo-listado" class="usuarios-panel-bloque__titulo">
            <i class="bi bi-table" aria-hidden="true"></i>
            Listado
        </h3>
        <div class="admin-filtros-incidencias admin-filtros-incidencias--en-bloque usuarios-panel-filtros mb-3" role="region" aria-label="Filtros del listado de usuarios">
            <div class="admin-filtros-incidencias__campos row g-2 g-md-3 w-100 m-0">
                <div class="col-md-8">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text mb-0" title="Buscar">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </span>
                        <input type="text" id="buscarUsuario" class="form-control" placeholder="Buscar por nombre o email..." autocomplete="off" aria-label="Buscar por nombre o email">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group input-group-sm">
                        <label for="filtroRol" class="input-group-text mb-0" title="Cargo">
                            <i class="bi bi-person-badge" aria-hidden="true"></i>
                        </label>
                        <select id="filtroRol" class="form-select" aria-label="Filtrar por cargo">
                            <option value="">Todos los cargos</option>
                            <option value="admin">Administrador</option>
                            <option value="tecnico">Técnico</option>
                            <option value="cliente_fijo">Cliente</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div id="contenedorListadoUsuarios">
            <div id="usuariosCards" class="usuarios-cards-list d-md-none mb-0" aria-label="Listado de usuarios en tarjetas"></div>
            <div id="usuariosTablaWrap" class="table-responsive mb-0 d-none d-md-block">
                <table class="table table-hover table-bordered align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th><i class="bi bi-person me-1" aria-hidden="true"></i>Nombre</th>
                            <th><i class="bi bi-envelope me-1" aria-hidden="true"></i>Email</th>
                            <th class="d-none d-lg-table-cell"><i class="bi bi-telephone me-1" aria-hidden="true"></i>Teléfono</th>
                            <th><i class="bi bi-briefcase me-1" aria-hidden="true"></i>Cargo</th>
                            <th class="text-center"><i class="bi bi-gear me-1" aria-hidden="true"></i>Acciones</th>
                        </tr>
                    </thead>
                    <tbody id="usuarios"></tbody>
                </table>
            </div>
            <div id="mensajeVacioUsuarios" class="d-none text-center py-5 shadow-sm rounded bg-light border mt-3">
                <i class="bi bi-search text-muted" style="font-size: 3rem;" aria-hidden="true"></i>
                <h4 id="mensajeVacioUsuariosTitulo" class="mt-3 text-secondary">No hay coincidencias</h4>
                <p id="mensajeVacioUsuariosTexto" class="text-muted mb-0">Prueba con otro filtro o término de búsqueda.</p>
            </div>
        </div>
    </section>
</div>
