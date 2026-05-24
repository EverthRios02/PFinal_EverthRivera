<!-- Toast: notificaciones del sistema -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
    <div id="toastNotificacion" class="toast toast-notificacion toast-notificacion--success" role="alert" aria-live="assertive" aria-atomic="true">
        <div id="toastHeader" class="toast-notificacion__header">
            <i id="toastIcon" class="bi bi-check-circle-fill toast-notificacion__icon" aria-hidden="true"></i>
            <strong id="toastTitulo" class="me-auto">Notificación</strong>
            <button type="button" id="toastCerrar" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Cerrar"></button>
        </div>
        <div class="toast-body toast-notificacion__body" id="toastMensaje"></div>
    </div>
</div>
