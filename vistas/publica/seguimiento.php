<?php
require_once __DIR__ . '/../../app/soporte/db.php';
require_once __DIR__ . '/../../app/soporte/config.php';

/**
 * @return array<string, string>
 */
function etiquetasEstadoSeguimiento(): array
{
    return [
        'pendiente'   => 'Pendiente',
        'en_curso'    => 'En curso',
        'finalizada'  => 'Finalizada',
    ];
}

function claseBadgeEstadoSeguimiento(string $estado): string
{
    $map = [
        'pendiente'  => 'badge-admin-estado badge-admin-estado--pendiente',
        'en_curso'   => 'badge-admin-estado badge-admin-estado--en_curso',
        'finalizada' => 'badge-admin-estado badge-admin-estado--finalizada',
    ];
    return $map[$estado] ?? 'badge-admin-estado badge-admin-estado--otro';
}

$codigoBusqueda = isset($_GET['codigo']) ? trim((string) $_GET['codigo']) : '';
$codigoForm     = htmlspecialchars($codigoBusqueda, ENT_QUOTES, 'UTF-8');
$incidencia     = null;
$error          = '';
$exitoPostAviso = isset($_GET['exito']) && $_GET['exito'] !== '';

if ($codigoBusqueda !== '') {
    $stmt = $pdo->prepare(
        'SELECT codigo_seguimiento, titulo, descripcion, ubicacion, estado, prioridad,
                resolucion, fecha_creacion, fecha_actualizacion
         FROM incidencias
         WHERE codigo_seguimiento = :codigo
         LIMIT 1'
    );
    $stmt->execute([':codigo' => $codigoBusqueda]);
    $incidencia = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$incidencia) {
        $error = 'No se ha encontrado ninguna incidencia con el código indicado.';
    }
}

$etiquetasEstado = etiquetasEstadoSeguimiento();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento | Gestión Eléctrica</title>
    <link rel="stylesheet" href="../../vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../assets/css/comun.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="../../assets/css/footer.css?v=9">
    <link rel="stylesheet" href="../../assets/css/seguimiento.css">
    <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon.ico') ?>">
</head>

<body class="bg-light">

    <?php include __DIR__ . '/../parciales/header.php'; ?>

    <main class="container py-4 py-lg-5">
        <div class="dashboard-seccion-panel dashboard-seccion-panel--estrecho seguimiento-panel">

            <header class="seguimiento-header mb-3">
                <h1 class="seguimiento-header__titulo h4 mb-1">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    Seguimiento de incidencia
                </h1>
                <p class="text-muted small mb-0 seguimiento-header__intro">
                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                    Introduce el código que recibiste al avisar (ej. <code class="seguimiento-code-hint">INC-A1B2</code>).
                </p>
            </header>

            <?php if ($exitoPostAviso && $incidencia): ?>
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-check-circle-fill flex-shrink-0 mt-1" aria-hidden="true"></i>
                        <div>
                            <strong>¡Aviso registrado correctamente!</strong>
                            <p class="mb-2 small">Guarda este código para consultar el estado cuando quieras:</p>
                            <span class="seguimiento-codigo-destacado font-monospace fw-bold">
                                <?= htmlspecialchars($incidencia['codigo_seguimiento'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('vistas/publica/seguimiento.php') ?>" method="GET"
                  class="seguimiento-form mb-4" id="formSeguimiento">
                <label for="codigo_seguimiento" class="form-label fw-semibold small text-secondary mb-2">
                    <i class="bi bi-upc-scan seguimiento-label-icon" aria-hidden="true"></i>
                    Código de seguimiento
                </label>
                <div class="input-group input-group-lg seguimiento-form__grupo">
                    <span class="input-group-text" aria-hidden="true">
                        <i class="bi bi-ticket-perforated"></i>
                    </span>
                    <input type="text"
                           class="form-control font-monospace"
                           id="codigo_seguimiento"
                           name="codigo"
                           value="<?= $codigoForm ?>"
                           placeholder="INC-XXXX"
                           autocomplete="off"
                           spellcheck="false"
                           required
                           aria-label="Código de seguimiento">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-search me-1" aria-hidden="true"></i>
                        Buscar
                    </button>
                </div>
                <p class="form-text text-center mb-0 mt-2">
                    ¿Aún no tienes código?
                    <a href="<?= base_url('vistas/publica/avisar.php') ?>">Registrar un aviso</a>
                </p>
            </form>

            <?php if ($incidencia): ?>
                <section class="seguimiento-resultado" aria-label="Detalle de la incidencia">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <h2 class="h6 mb-0 fw-bold text-secondary text-uppercase seguimiento-resultado__titulo">
                            <i class="bi bi-clipboard-data me-1" aria-hidden="true"></i>
                            Resultado
                        </h2>
                        <span class="<?= claseBadgeEstadoSeguimiento($incidencia['estado']) ?>">
                            <?= htmlspecialchars($etiquetasEstado[$incidencia['estado']] ?? $incidencia['estado'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <div class="modal-campo-solo-lectura seguimiento-campo p-3 rounded mb-2">
                        <span class="seguimiento-campo__label">
                            <i class="bi bi-hash" aria-hidden="true"></i> Código
                        </span>
                        <span class="font-monospace fw-semibold"><?= htmlspecialchars($incidencia['codigo_seguimiento'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="modal-campo-solo-lectura seguimiento-campo p-3 rounded mb-2">
                        <span class="seguimiento-campo__label">
                            <i class="bi bi-card-text" aria-hidden="true"></i> Incidencia
                        </span>
                        <p class="mb-0 fw-semibold"><?= htmlspecialchars($incidencia['titulo'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>

                    <div class="modal-campo-solo-lectura seguimiento-campo p-3 rounded mb-2">
                        <span class="seguimiento-campo__label">
                            <i class="bi bi-calendar-event" aria-hidden="true"></i> Fecha de aviso
                        </span>
                        <span><?= htmlspecialchars(date('d/m/Y H:i', strtotime($incidencia['fecha_creacion'])), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>

                    <div class="modal-campo-solo-lectura seguimiento-campo p-3 rounded mb-2">
                        <span class="seguimiento-campo__label">
                            <i class="bi bi-geo-alt" aria-hidden="true"></i> Ubicación
                        </span>
                        <p class="mb-0"><?= htmlspecialchars($incidencia['ubicacion'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>

                    <div class="modal-campo-solo-lectura seguimiento-campo p-3 rounded mb-2">
                        <span class="seguimiento-campo__label">
                            <i class="bi bi-file-text" aria-hidden="true"></i> Descripción
                        </span>
                        <p class="mb-0 small seguimiento-campo__texto"><?= nl2br(htmlspecialchars($incidencia['descripcion'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>

                    <?php if ($incidencia['estado'] === 'finalizada' && !empty(trim((string) ($incidencia['resolucion'] ?? '')))): ?>
                        <div class="modal-campo-solo-lectura seguimiento-campo seguimiento-campo--resolucion p-3 rounded">
                            <span class="seguimiento-campo__label text-success">
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Resolución
                            </span>
                            <p class="mb-0 small seguimiento-campo__texto"><?= nl2br(htmlspecialchars($incidencia['resolucion'], ENT_QUOTES, 'UTF-8')) ?></p>
                        </div>
                    <?php endif; ?>
                </section>
            <?php elseif ($error !== ''): ?>
                <div class="alert alert-danger d-flex align-items-start gap-2 mb-0" role="alert">
                    <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
                    <div>
                        <strong>No encontrado</strong>
                        <p class="mb-0 small">
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                            <?php if ($codigoForm !== ''): ?>
                                <span class="font-monospace">(<?= $codigoForm ?>)</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </main>

    <?php include __DIR__ . '/../parciales/footer.php'; ?>
    <script src="../../vendor/js/bootstrap.bundle.min.js"></script>
</body>

</html>
