<?php
/**
 * Formulario compartido: nueva incidencia (admin, técnico, cliente y avisar.php).
 *
 * Variables opcionales:
 *   $aviso_en_tab (bool) — true dentro de un dashboard con pestañas.
 *   $aviso_contacto (array{nombre,telefono}) — precarga; si no se pasa y hay sesión, se carga de BD.
 *   $aviso_titulo_seccion (string) — título de la sección (h2).
 */
$aviso_en_tab = $aviso_en_tab ?? false;
$aviso_titulo_seccion = $aviso_titulo_seccion ?? 'Incidencia';

if (!isset($aviso_contacto)) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    require_once __DIR__ . '/../../../app/soporte/db.php';
    require_once __DIR__ . '/../../../app/soporte/aviso_incidencia.php';
    $aviso_contacto = obtenerContactoAvisoDesdeSesion($pdo);
}

$aviso_exito = !empty($_GET['exito']) && !empty($_GET['codigo']);
$aviso_codigo = isset($_GET['codigo']) ? htmlspecialchars((string) $_GET['codigo']) : '';
$aviso_error = isset($_GET['error']) ? (string) $_GET['error'] : '';
$aviso_error_msg = match ($aviso_error) {
    'campos_vacios'      => 'Completa todos los campos obligatorios.',
    'telefono_invalido'  => 'El teléfono debe tener entre 9 y 15 dígitos (puedes usar +34).',
    'guardar'            => 'No se pudo guardar el aviso. Inténtalo de nuevo.',
    default              => $aviso_error !== '' ? 'No se pudo procesar el formulario.' : '',
};
$nombreVal = htmlspecialchars($aviso_contacto['nombre'] ?? '');
$telefonoVal = htmlspecialchars($aviso_contacto['telefono'] ?? '');

if ($aviso_en_tab): ?>
<div class="tab-pane fade nueva-incidencia-panel" id="seccion-nueva" role="tabpanel">
<?php else: ?>
<div class="dashboard-seccion-panel dashboard-seccion-panel--estrecho nueva-incidencia-panel">
<?php endif; ?>

    <header class="nueva-incidencia-header mb-3">
        <h2 class="nueva-incidencia-header__titulo">
            <i class="bi bi-file-earmark-plus" aria-hidden="true"></i>
            <?= htmlspecialchars($aviso_titulo_seccion) ?>
        </h2>
        <p class="text-muted small mb-0 nueva-incidencia-header__intro">
            <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
            Rellena el formulario para registrar una incidencia y recibir tu código de seguimiento.
        </p>
    </header>

    <?php if ($aviso_error_msg !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-1"></i><?= htmlspecialchars($aviso_error_msg) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <?php if ($aviso_exito): ?>
        <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
            <strong><i class="bi bi-check-circle-fill me-1"></i>¡Aviso registrado!</strong>
            Tu código de seguimiento es
            <span class="font-monospace fw-bold"><?= $aviso_codigo ?></span>.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('app/api/incidencias/crear_publica.php') ?>" method="POST" id="formNuevaIncidencia" class="admin-formulario-aviso nueva-incidencia-form">
        <section class="nueva-incidencia-bloque" aria-label="Formulario de nueva incidencia">
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="aviso_nombre" name="nombre"
                            placeholder="Su nombre" value="<?= $nombreVal ?>" required>
                        <label for="aviso_nombre">
                            <i class="bi bi-person nueva-incidencia-label-icon" aria-hidden="true"></i>Nombre completo
                        </label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="tel" class="form-control" id="aviso_telefono" name="telefono"
                            placeholder="600000000" value="<?= $telefonoVal ?>" required>
                        <label for="aviso_telefono">
                            <i class="bi bi-telephone nueva-incidencia-label-icon" aria-hidden="true"></i>Teléfono de contacto
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="aviso_titulo" name="titulo"
                            placeholder="Título corto" required>
                        <label for="aviso_titulo">
                            <i class="bi bi-card-text nueva-incidencia-label-icon" aria-hidden="true"></i>Incidencia
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="aviso_ubicacion" name="ubicacion"
                            placeholder="Dirección o punto" required>
                        <label for="aviso_ubicacion">
                            <i class="bi bi-geo-alt nueva-incidencia-label-icon" aria-hidden="true"></i>Ubicación
                        </label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control admin-formulario-aviso__textarea" id="aviso_descripcion" name="descripcion"
                            placeholder=" " required></textarea>
                        <label for="aviso_descripcion">
                            <i class="bi bi-file-text nueva-incidencia-label-icon" aria-hidden="true"></i>Descripción detallada del problema
                        </label>
                    </div>
                </div>
            </div>

            <div class="nueva-incidencia-form__acciones pt-1 mb-0">
                <div class="d-grid nueva-incidencia-form__btn-wrap">
                    <button type="submit" class="btn btn-primary shadow-sm">
                        <i class="bi bi-send-fill me-2" aria-hidden="true"></i>Enviar
                    </button>
                </div>
                <p class="form-text text-center mt-2 mb-0 small">
                    Al enviar, recibirá un código de seguimiento por WhatsApp.
                </p>
            </div>
        </section>
    </form>

<?php if ($aviso_en_tab): ?>
</div>
<?php else: ?>
</div>
<?php endif; ?>
