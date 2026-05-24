<?php
require_once __DIR__ . '/../../app/middlewares/requerir_sesion.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../assets/css/comun.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
    <title>Cambiar contraseña | Sistema Eléctrico</title>
</head>

<body class="bg-light">
    <main class="container py-5">
        <div class="dashboard-seccion-panel dashboard-seccion-panel--estrecho cambiar-pass-panel mx-auto">
            <header class="cambiar-pass-header mb-3">
                <h1 class="cambiar-pass-header__titulo h2 mb-0">
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    Actualizar contraseña
                </h1>
                <p class="text-muted small mb-0 cambiar-pass-header__intro mt-2">
                    <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                    Por seguridad, debes cambiar la contraseña provisional antes de continuar.
                </p>
            </header>

            <form id="formCambiarPass" class="admin-formulario-aviso cambiar-pass-form" novalidate>
                <section class="cambiar-pass-bloque" aria-label="Formulario de cambio de contraseña">
                    <div class="row g-2">
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="pass_actual" name="pass_actual"
                                    placeholder="Contraseña actual" required autocomplete="current-password">
                                <label for="pass_actual">
                                    <i class="bi bi-lock cambiar-pass-label-icon" aria-hidden="true"></i>Contraseña actual (enviada por email)
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="pass1" name="nueva_pass"
                                    placeholder="Nueva contraseña" required minlength="6" autocomplete="new-password">
                                <label for="pass1">
                                    <i class="bi bi-key cambiar-pass-label-icon" aria-hidden="true"></i>Nueva contraseña
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="pass2"
                                    placeholder="Confirmar contraseña" required minlength="6" autocomplete="new-password">
                                <label for="pass2">
                                    <i class="bi bi-key-fill cambiar-pass-label-icon" aria-hidden="true"></i>Confirmar contraseña
                                </label>
                            </div>
                        </div>
                    </div>

                    <div id="cambiarPassMensaje" class="d-none" role="status" aria-live="polite"></div>

                    <div class="cambiar-pass-form__acciones pt-1 mb-0">
                        <div class="d-grid cambiar-pass-form__btn-wrap">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Actualizar y entrar
                            </button>
                        </div>
                    </div>
                </section>
            </form>
        </div>
    </main>

    <?php include __DIR__ . '/../parciales/modales/toast_notificacion.php'; ?>

    <script src="../../vendor/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/global.js"></script>
    <script src="../../assets/js/paginas/cambiar_pass.js"></script>
</body>

</html>
