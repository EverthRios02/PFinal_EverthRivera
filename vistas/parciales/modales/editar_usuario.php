<!-- Modal: editar usuario -->
<div class="modal fade modal-gestion-incidencia modal-editar-usuario" id="modalEditarUsuario" tabindex="-1" aria-labelledby="modalEditarUsuarioTitulo" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalEditarUsuarioTitulo">
                    <i class="bi bi-person-gear me-2" aria-hidden="true"></i>
                    Editar usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <form id="formEditarUsuario">
                    <input type="hidden" id="edit_user_id">
                    <div class="mb-3">
                        <label for="edit_nombre" class="form-label modal-gestion-incidencia__label">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            Nombre completo
                        </label>
                        <div class="input-group">
                            <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                <i class="bi bi-person-vcard"></i>
                            </span>
                            <input type="text" class="form-control" id="edit_nombre" aria-label="Nombre completo">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_email" class="form-label modal-gestion-incidencia__label">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            Correo electrónico
                        </label>
                        <div class="input-group">
                            <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                <i class="bi bi-at"></i>
                            </span>
                            <input type="email" class="form-control" id="edit_email" aria-label="Correo electrónico">
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="edit_telefono" class="form-label modal-gestion-incidencia__label">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                                Teléfono
                            </label>
                            <div class="input-group">
                                <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                    <i class="bi bi-phone"></i>
                                </span>
                                <input type="text" class="form-control" id="edit_telefono" aria-label="Teléfono">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="edit_rol" class="form-label modal-gestion-incidencia__label">
                                <i class="bi bi-person-badge" aria-hidden="true"></i>
                                Cargo / rol
                            </label>
                            <div class="input-group">
                                <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                    <i class="bi bi-shield-check"></i>
                                </span>
                                <select class="form-select" id="edit_rol" aria-label="Cargo o rol">
                                    <option value="admin">Administrador</option>
                                    <option value="tecnico">Técnico</option>
                                    <option value="cliente_fijo">Cliente</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="edit_password" class="form-label modal-gestion-incidencia__label">
                            <i class="bi bi-key" aria-hidden="true"></i>
                            Nueva contraseña
                        </label>
                        <div class="input-group">
                            <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="edit_password"
                                placeholder="Dejar vacío para no cambiar" aria-label="Nueva contraseña">
                        </div>
                        <div class="form-text">
                            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                            Solo rellena si deseas cambiar la clave.
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="btnGuardarCambios">
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
                    Guardar cambios
                </button>
            </div>
        </div>
    </div>
</div>
