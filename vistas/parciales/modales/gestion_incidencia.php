<!-- Modal compartido (admin/tecnico) para gestionar una incidencia -->
<div class="modal fade modal-gestion-incidencia" id="modalGestion" tabindex="-1" aria-labelledby="modalGestionTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalGestionTitulo">
                    <i class="bi bi-gear-wide-connected me-2" aria-hidden="true"></i>
                    Gestionar incidencia: <span id="inc_codigo"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="inc_id">

                <!-- Vista: pendiente / en curso -->
                <div id="bloqueGestionActiva">
                    <div id="bloqueIncidenciaResumen" class="modal-gestion-incidencia__contexto mb-3 pb-3 border-bottom">
                        <h6 class="modal-gestion-incidencia__section-title mb-2">
                            <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                            Detalle del aviso
                        </h6>
                        <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                                <p id="inc_contexto_titulo" class="mb-0 fw-semibold text-dark flex-grow-1">—</p>
                                <span id="inc_contexto_prioridad" class="badge rounded-pill badge-admin-prioridad badge-admin-prioridad--otro">—</span>
                            </div>
                            <span class="modal-gestion-incidencia__readonly-label">
                                <i class="bi bi-card-text" aria-hidden="true"></i> Descripción
                            </span>
                            <p id="inc_contexto_desc" class="mb-0 small modal-gestion-incidencia__contexto-desc">—</p>
                        </div>
                    </div>
                    <form id="formGestionIncidencia" onsubmit="return false;">
                        <div class="row g-2">
                            <div class="col-md-6 mb-3">
                                <label for="inc_estado" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-kanban" aria-hidden="true"></i>
                                    Estado actual
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                        <i class="bi bi-arrow-left-right"></i>
                                    </span>
                                    <select class="form-select" id="inc_estado" aria-label="Estado actual">
                                        <option value="pendiente">Pendiente</option>
                                        <option value="en_curso">En curso</option>
                                        <option value="finalizada">Finalizada</option>
                                    </select>
                                </div>
                            </div>
                            <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
                                <div class="col-md-6 mb-3">
                                    <label for="inc_tecnico" class="form-label modal-gestion-incidencia__label">
                                        <i class="bi bi-person-badge" aria-hidden="true"></i>
                                        Técnico asignado
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                            <i class="bi bi-people"></i>
                                        </span>
                                        <select class="form-select" id="inc_tecnico" aria-label="Técnico asignado"></select>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="inc_prioridad" class="form-label modal-gestion-incidencia__label">
                                        <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                                        Prioridad del aviso
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                            <i class="bi bi-flag"></i>
                                        </span>
                                        <select class="form-select" id="inc_prioridad" aria-label="Prioridad del aviso">
                                            <option value="baja">Baja</option>
                                            <option value="media">Media</option>
                                            <option value="alta">Alta</option>
                                        </select>
                                    </div>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                                        Urgencia operativa del aviso (solo administrador).
                                    </div>
                                </div>
                            <?php endif; ?>
                            <div class="col-md-6 mb-3">
                                <label for="inc_dificultad" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                    Dificultad técnica
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                        <i class="bi bi-layers"></i>
                                    </span>
                                    <select class="form-select" id="inc_dificultad" aria-label="Dificultad técnica">
                                        <option value="">Sin clasificar</option>
                                        <option value="baja">Baja</option>
                                        <option value="media">Media</option>
                                        <option value="alta">Alta</option>
                                    </select>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                                    La clasifica el técnico tras evaluar el daño real.
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="nota_tecnica" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                                    Observaciones de seguimiento
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon align-items-start pt-2" aria-hidden="true">
                                        <i class="bi bi-pencil-square"></i>
                                    </span>
                                    <textarea class="form-control" id="nota_tecnica" rows="2"
                                        placeholder="Notas sobre el progreso o cambios internos..."
                                        aria-label="Observaciones de seguimiento"></textarea>
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-clock-history me-1" aria-hidden="true"></i>
                                    Estas notas se guardan en el historial interno.
                                </div>
                            </div>
                        </div>

                        <div class="row" id="seccion_resolucion" style="display: none;">
                            <div class="col-12 mb-3">
                                <div class="card border-success shadow-sm">
                                    <div class="card-body bg-light">
                                        <label for="inc_resolucion" class="form-label fw-bold text-success modal-gestion-incidencia__label mb-2">
                                            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                            Resolución final
                                        </label>
                                        <textarea class="form-control border-success" id="inc_resolucion" rows="3"
                                            placeholder="Describe detalladamente cómo se solucionó la incidencia..."
                                            aria-label="Resolución final"></textarea>
                                        <div class="form-text">
                                            <i class="bi bi-exclamation-circle me-1 text-success" aria-hidden="true"></i>
                                            Este campo es obligatorio para cerrar la incidencia.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="bloqueNotificarCliente" class="row mt-2 d-none">
                            <div class="col-12">
                                <div class="p-2 border rounded bg-light d-flex align-items-center justify-content-between modal-gestion-incidencia__notify">
                                    <div>
                                        <h6 class="mb-0 fw-bold">
                                            <i class="bi bi-whatsapp text-success me-2" aria-hidden="true"></i>
                                            Notificar al cliente
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-send me-1" aria-hidden="true"></i>
                                            Se enviará el nuevo estado por WhatsApp.
                                        </small>
                                    </div>
                                    <div class="form-check form-switch fs-4 mb-0">
                                        <input class="form-check-input" type="checkbox" id="notificar_cliente" checked style="cursor: pointer;"
                                            aria-label="Notificar al cliente por WhatsApp">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div id="bloqueHistorialModoActiva">
                        <div class="d-grid gap-2 mt-3">
                            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHistorial" aria-expanded="false" aria-controls="collapseHistorial">
                                <i class="bi bi-journal-text me-2" aria-hidden="true"></i>
                                Ver historial de cambios
                            </button>
                        </div>
                        <div class="collapse mt-3" id="collapseHistorial">
                            <div class="card card-body bg-light border-0 shadow-sm">
                                <h6 class="modal-gestion-incidencia__section-title mb-3">
                                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                                    Línea de tiempo
                                </h6>
                                <div id="contenedorHistorial" class="modal-timeline p-3 rounded" style="max-height: 250px; overflow-y: auto;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Vista finalizada -->
                <div id="bloqueGestionFinalizada" class="d-none">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <h6 class="modal-gestion-incidencia__section-title mb-2">
                                <i class="bi bi-folder2-open" aria-hidden="true"></i>
                                Registro inicial
                            </h6>
                            <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded mb-2">
                                <span class="modal-gestion-incidencia__readonly-label">
                                    <i class="bi bi-hash" aria-hidden="true"></i> Código
                                </span>
                                <strong id="inc_lectura_codigo">—</strong>
                            </div>
                            <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded mb-2">
                                <span class="modal-gestion-incidencia__readonly-label">
                                    <i class="bi bi-card-text" aria-hidden="true"></i> Incidencia
                                </span>
                                <p id="inc_lectura_titulo" class="mb-0 fw-semibold">—</p>
                            </div>
                            <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded mb-2">
                                <span class="modal-gestion-incidencia__readonly-label d-block mb-1">
                                    <i class="bi bi-lightning-charge" aria-hidden="true"></i> Prioridad
                                </span>
                                <span id="inc_lectura_prioridad" class="badge rounded-pill badge-admin-prioridad badge-admin-prioridad--otro">—</span>
                            </div>
                            <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded mb-2">
                                <span class="modal-gestion-incidencia__readonly-label">
                                    <i class="bi bi-calendar-event" aria-hidden="true"></i> Fecha de creación
                                </span>
                                <span id="inc_lectura_fecha">—</span>
                            </div>
                            <div class="modal-campo-solo-lectura modal-gestion-incidencia__readonly p-3 rounded">
                                <span class="modal-gestion-incidencia__readonly-label">
                                    <i class="bi bi-file-text" aria-hidden="true"></i> Descripción
                                </span>
                                <p id="inc_lectura_desc" class="mb-0 small">—</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="modal-gestion-incidencia__section-title mb-2">
                                <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                                Informe
                            </h6>
                            <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
                            <div class="mb-3">
                                <label for="inc_prioridad_fin" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-lightning-charge" aria-hidden="true"></i>
                                    Prioridad del aviso
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                        <i class="bi bi-flag"></i>
                                    </span>
                                    <select class="form-select" id="inc_prioridad_fin" aria-label="Prioridad del aviso">
                                        <option value="baja">Baja</option>
                                        <option value="media">Media</option>
                                        <option value="alta">Alta</option>
                                    </select>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label for="inc_dificultad_fin" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                                    Dificultad técnica
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon" aria-hidden="true">
                                        <i class="bi bi-layers"></i>
                                    </span>
                                    <select class="form-select" id="inc_dificultad_fin" aria-label="Dificultad técnica">
                                        <option value="">Sin clasificar</option>
                                        <option value="baja">Baja</option>
                                        <option value="media">Media</option>
                                        <option value="alta">Alta</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="nota_tecnica_fin" class="form-label modal-gestion-incidencia__label">
                                    <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                                    Observaciones de seguimiento
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text modal-gestion-incidencia__addon align-items-start pt-2" aria-hidden="true">
                                        <i class="bi bi-pencil-square"></i>
                                    </span>
                                    <textarea class="form-control" id="nota_tecnica_fin" rows="2"
                                        placeholder="Notas sobre el progreso o cambios internos..."
                                        aria-label="Observaciones de seguimiento"></textarea>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label for="inc_resolucion_fin" class="form-label fw-bold text-success modal-gestion-incidencia__label">
                                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                    Resolución final
                                </label>
                                <textarea id="inc_resolucion_fin" rows="4" class="form-control border-success"
                                    placeholder="Describe cómo se solucionó la incidencia..."
                                    aria-label="Resolución final"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Historial siempre visible solo cuando la incidencia esta finalizada -->
                <div id="bloqueHistorialModoFinalizada" class="d-none">
                    <hr class="my-3">
                    <h6 class="modal-gestion-incidencia__section-title mb-2">
                        <i class="bi bi-clock-history" aria-hidden="true"></i>
                        Línea de tiempo
                    </h6>
                    <div id="contenedorHistorialFin" class="modal-timeline p-3 rounded" style="max-height: 220px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg me-1" aria-hidden="true"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="btnGuardarGestion">
                    <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>
                    Actualizar incidencia
                </button>
            </div>
        </div>
    </div>
</div>
