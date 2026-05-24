<?php
require_once __DIR__ . '/app/soporte/config.php';

$tieneSesion = isset($_SESSION['id_usuario']);
$rol         = $_SESSION['rol'] ?? null;
$nombre      = $_SESSION['nombre'] ?? null;

switch ($rol) {
    case 'admin':        $urlPanel = base_url('vistas/admin/dashboard.php');   break;
    case 'tecnico':      $urlPanel = base_url('vistas/tecnico/dashboard.php'); break;
    case 'cliente_fijo': $urlPanel = base_url('vistas/cliente/dashboard.php'); break;
    default:             $urlPanel = base_url('login.php');                    break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Incidencias</title>
    <link rel="stylesheet" href="vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/comun.css">
    <link rel="stylesheet" href="assets/css/footer.css?v=9">
    <link rel="stylesheet" href="assets/css/index.css">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
</head>
<body class="index-page">
    <?php include __DIR__ . '/vistas/parciales/header.php'; ?>

    <main class="index-main">
        <section class="index-intro">
            <div class="container index-hero-content py-5 py-lg-5 text-center">
                <?php if ($tieneSesion): ?>
                    <div class="index-hero__sesion-wrap mb-3">
                        <span class="index-hero__sesion badge rounded-pill">
                            <i class="bi bi-person-check-fill me-1" aria-hidden="true"></i>
                            <strong><?= htmlspecialchars($nombre) ?></strong>
                        </span>
                    </div>
                <?php endif; ?>
                <h1 class="index-hero__titulo mb-3">
                    Gestión <span class="index-hero__acento">Eléctrica</span>
                </h1>
                <p class="index-hero__subtitulo mx-auto mb-0">
                    Reporta, consulta y resuelve incidencias del servicio eléctrico en un solo lugar.
                </p>
            </div>

            <div class="container index-acciones pb-4 pb-lg-5">
                <div class="row g-4">
                <div class="col-md-4">
                    <article class="index-card shadow-sm h-100 text-center">
                        <div class="index-card__body">
                            <div class="index-card__icon index-card__icon--aviso" aria-hidden="true">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                            </div>
                            <h2 class="h5 index-card__titulo">Avisar incidencia</h2>
                            <p class="text-muted small index-card__texto">
                                Comunícanos un fallo en tu zona. Recibirás un código de seguimiento por WhatsApp.
                            </p>
                        </div>
                        <div class="index-card__cta">
                            <a href="<?= base_url('vistas/publica/avisar.php') ?>" class="btn btn-primary index-btn-accion">
                                Empezar aviso <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="index-card shadow-sm h-100 text-center">
                        <div class="index-card__body">
                            <div class="index-card__icon index-card__icon--seguimiento" aria-hidden="true">
                                <i class="bi bi-search"></i>
                            </div>
                            <h2 class="h5 index-card__titulo">Seguimiento</h2>
                            <p class="text-muted small index-card__texto">
                                Introduce tu código (ej. <code class="index-code">INC-A45B</code>) y revisa el estado al instante.
                            </p>
                        </div>
                        <div class="index-card__cta">
                            <a href="<?= base_url('vistas/publica/seguimiento.php') ?>" class="btn btn-outline-primary index-btn-accion">
                                Buscar código <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                            </a>
                        </div>
                    </article>
                </div>

                <div class="col-md-4">
                    <article class="index-card shadow-sm h-100 text-center">
                        <div class="index-card__body">
                            <?php if ($tieneSesion): ?>
                                <div class="index-card__icon index-card__icon--panel" aria-hidden="true">
                                    <i class="bi bi-speedometer2"></i>
                                </div>
                                <h2 class="h5 index-card__titulo">Mi panel</h2>
                                <p class="text-muted small index-card__texto">
                                    Gestiona incidencias, estadísticas y tu cuenta según tu rol.
                                </p>
                            <?php else: ?>
                                <div class="index-card__icon index-card__icon--acceso" aria-hidden="true">
                                    <i class="bi bi-shield-lock"></i>
                                </div>
                                <h2 class="h5 index-card__titulo">Acceso personal</h2>
                                <p class="text-muted small index-card__texto">
                                    Técnicos, administradores y clientes fijos con cuenta registrada.
                                </p>
                            <?php endif; ?>
                        </div>
                        <div class="index-card__cta">
                            <?php if ($tieneSesion): ?>
                                <a href="<?= $urlPanel ?>" class="btn btn-primary index-btn-accion">
                                    Ir al panel <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('login.php') ?>" class="btn btn-primary index-btn-accion">
                                    Iniciar sesión <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
                </div>
            </div>
        </section>

        <section class="index-pasos" aria-labelledby="index-pasos-titulo">
            <div class="container index-pasos__inner">
                <header class="index-pasos__header text-center mb-5">
                    <h2 id="index-pasos-titulo" class="index-pasos__titulo h4 mb-2">
                        Flujo del servicio
                    </h2>
                    <p class="index-pasos__intro text-muted mb-0 mx-auto">
                        Del aviso inicial al seguimiento en tiempo real: un proceso claro en tres pasos.
                    </p>
                </header>

                <div class="index-pasos__timeline row g-4 g-lg-5 justify-content-center">
                    <div class="col-md-4">
                        <article class="index-paso-card h-100 text-center">
                            <span class="index-paso__num" aria-hidden="true">1</span>
                            <div class="index-paso__icon" aria-hidden="true">
                                <i class="bi bi-send-fill"></i>
                            </div>
                            <h3 class="index-paso__titulo h6">Registra el aviso</h3>
                            <p class="index-paso__texto text-muted mb-0">
                                Indica el fallo y tus datos de contacto. Recibirás un código de seguimiento al instante.
                            </p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="index-paso-card h-100 text-center">
                            <span class="index-paso__num" aria-hidden="true">2</span>
                            <div class="index-paso__icon" aria-hidden="true">
                                <i class="bi bi-tools"></i>
                            </div>
                            <h3 class="index-paso__titulo h6">Gestión técnica</h3>
                            <p class="index-paso__texto text-muted mb-0">
                                Un técnico asigna prioridad, actualiza el estado y coordina la resolución en el sistema.
                            </p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="index-paso-card h-100 text-center">
                            <span class="index-paso__num" aria-hidden="true">3</span>
                            <div class="index-paso__icon" aria-hidden="true">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <h3 class="index-paso__titulo h6">Seguimiento y cierre</h3>
                            <p class="index-paso__texto text-muted mb-0">
                                Consulta la evolución con tu código hasta que la incidencia quede resuelta.
                            </p>
                        </article>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/vistas/parciales/footer.php'; ?>

    <script src="vendor/js/bootstrap.bundle.min.js"></script>
</body>
</html>
