<!-- Modal: confirmar deshabilitar usuario -->
<div class="modal fade" id="modalConfirmarEliminar" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="bi bi-exclamation-triangle me-2"></i>Confirmar Acción</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p class="fs-5">¿Estás seguro de que deseas <b>deshabilitar</b> a este usuario?</p>
                <p class="text-muted small">Esta acción marcará al usuario como inactivo en el sistema.</p>
                <input type="hidden" id="idUsuarioAEliminar">
            </div>
            <div class="modal-footer justify-content-center border-0">
                <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger px-4" id="btnConfirmarDeshabilitar">Deshabilitar</button>
            </div>
        </div>
    </div>
</div>
