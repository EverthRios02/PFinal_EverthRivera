<!-- Modal cliente: detalle de incidencia (solo lectura, compacto) -->
<div class="modal fade modal-detalle-cliente" id="modalDetalleIncidenciaCliente" tabindex="-1"
    aria-labelledby="modalDetalleIncidenciaClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2 px-3">
                <h5 class="modal-title fs-6 mb-0" id="modalDetalleIncidenciaClienteLabel">
                    <i class="bi bi-eye-fill me-1"></i>Detalle: <span id="detalleClienteCodigoTitulo">—</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body py-2 px-3">
                <div id="detalleClienteCargando" class="text-center text-muted py-3">
                    <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                    <p class="small text-muted mt-2 mb-0">Cargando detalle…</p>
                </div>
                <div id="detalleClienteContenido" class="d-none">
                    <div class="modal-detalle-cliente__kpi modal-campo-solo-lectura rounded mb-2">
                        <div class="modal-detalle-cliente__kpi-item">
                            <span class="modal-detalle-cliente__label"><i class="bi bi-kanban me-1"></i>Estado</span>
                            <span id="detalleClienteEstado" class="modal-detalle-cliente__valor">—</span>
                        </div>
                        <div class="modal-detalle-cliente__kpi-item">
                            <span class="modal-detalle-cliente__label"><i class="bi bi-calendar-event me-1"></i>Creada</span>
                            <span id="detalleClienteFecha" class="modal-detalle-cliente__valor">—</span>
                        </div>
                    </div>

                    <div class="modal-campo-solo-lectura modal-detalle-cliente__campo rounded mb-2">
                        <span class="modal-detalle-cliente__label"><i class="bi bi-card-text me-1"></i>Título</span>
                        <p id="detalleClienteTitulo" class="mb-0 fw-semibold modal-detalle-cliente__texto">—</p>
                    </div>
                    <div class="modal-campo-solo-lectura modal-detalle-cliente__campo rounded mb-2">
                        <span class="modal-detalle-cliente__label"><i class="bi bi-geo-alt me-1"></i>Ubicación</span>
                        <p id="detalleClienteUbicacion" class="mb-0 modal-detalle-cliente__texto">—</p>
                    </div>
                    <div class="modal-campo-solo-lectura modal-detalle-cliente__campo rounded mb-2">
                        <span class="modal-detalle-cliente__label"><i class="bi bi-file-text me-1"></i>Descripción</span>
                        <p id="detalleClienteDescripcion" class="mb-0 modal-detalle-cliente__texto">—</p>
                    </div>

                    <div id="detalleClienteResolucionWrap" class="d-none mb-2">
                        <div class="modal-campo-solo-lectura modal-detalle-cliente__campo modal-detalle-cliente__campo--resolucion rounded border border-success">
                            <span class="modal-detalle-cliente__label text-success">
                                <i class="bi bi-check-circle-fill me-1"></i>Resolución
                            </span>
                            <p id="detalleClienteResolucion" class="mb-0 modal-detalle-cliente__texto">—</p>
                        </div>
                    </div>

                    <div id="detalleClienteHistorialSection" class="modal-detalle-cliente__historial">
                        <h6 class="modal-detalle-cliente__label mb-1">
                            <i class="bi bi-journal-text me-1"></i>Línea de tiempo
                        </h6>
                        <div id="detalleClienteHistorial" class="modal-timeline modal-detalle-cliente__timeline rounded d-none"></div>
                        <p id="detalleClienteHistorialVacio" class="text-muted small mb-0 modal-detalle-cliente__historial-vacio">
                            No hay cambios de estado registrados.
                        </p>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
