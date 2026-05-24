<!-- Modal: crear nuevo usuario -->
<div class="modal fade modal-gestion-incidencia modal-alta-usuario" id="modalAltaUsuario" tabindex="-1" aria-labelledby="modalAltaUsuarioTitulo" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalAltaUsuarioTitulo">
                    <i class="bi bi-person-plus-fill me-2" aria-hidden="true"></i>
                    Nuevo usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <form id="formAltaUsuario">
                <div class="modal-body p-4">
                    <p class="text-muted small mb-3">
                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                        Se enviará un correo con las credenciales de acceso al usuario.
                    </p>
                    <div class="mb-3">
                        <label for="alta_usuario_nombre" class="form-label modal-gestion-incidencia__label">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            Nombre completo
                        </label>
                        <div class="input-group">
                            <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                <i class="bi bi-person-vcard"></i>
                            </span>
                            <input type="text" name="nombre" id="alta_usuario_nombre" class="form-control"
                                placeholder="Ej. Juan Pérez" required aria-label="Nombre completo">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="alta_usuario_email" class="form-label modal-gestion-incidencia__label">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            Correo electrónico
                        </label>
                        <div class="input-group">
                            <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                <i class="bi bi-at"></i>
                            </span>
                            <input type="email" name="email" id="alta_usuario_email" class="form-control"
                                placeholder="email@ejemplo.com" required aria-label="Correo electrónico">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="alta_usuario_telefono" class="form-label modal-gestion-incidencia__label">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                Teléfono
                            </label>
                            <div class="input-group">
                                <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                    <i class="bi bi-phone"></i>
                                </span>
                                <input type="text" name="telefono" id="alta_usuario_telefono" class="form-control"
                                    placeholder="600000000" aria-label="Teléfono">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="alta_usuario_rol" class="form-label modal-gestion-incidencia__label">
                                <i class="bi bi-person-badge" aria-hidden="true"></i>
                                Cargo
                            </label>
                            <div class="input-group">
                                <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                    <i class="bi bi-shield-check"></i>
                                </span>
                                <select name="rol" id="alta_usuario_rol" class="form-select" aria-label="Cargo o rol">
                                    <option value="tecnico">Técnico</option>
                                    <option value="cliente_fijo">Cliente fijo</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                        Cancelar
                    </button>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-person-plus me-1" aria-hidden="true"></i>
                        Crear usuario
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
