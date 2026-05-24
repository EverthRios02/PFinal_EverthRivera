<?php
require_once __DIR__ . '/app/soporte/config.php';

if (isset($_SESSION['id_usuario'])) {
    switch ($_SESSION['rol'] ?? '') {
        case 'admin':        header("Location: " . base_url('vistas/admin/dashboard.php'));   exit();
        case 'tecnico':      header("Location: " . base_url('vistas/tecnico/dashboard.php')); exit();
        case 'cliente_fijo': header("Location: " . base_url('vistas/cliente/dashboard.php')); exit();
        default:             header("Location: " . base_url('index.php'));                   exit();
    }
}

$error      = $_GET['error']   ?? '';
$mensajeOk  = $_GET['exito']   ?? '';
$nombrePrev = $_GET['nombre']  ?? '';

$textoError = '';
switch ($error) {
    case 'credenciales':
    case 'noexiste':     $textoError = 'Usuario o contraseña incorrectos.'; break;
    case 'vacio':        $textoError = 'Debes rellenar usuario y contraseña.'; break;
    case 'sesion':       $textoError = 'Debes iniciar sesión para acceder a esta página.'; break;
    case 'acceso_denegado': $textoError = 'No tienes permiso para acceder a esa sección.'; break;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceder | Gestión Eléctrica</title>
    <link rel="stylesheet" href="vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/comun.css">
    <link rel="stylesheet" href="assets/css/footer.css?v=9">
    <link rel="stylesheet" href="assets/css/login.css">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
</head>
<body class="bg-light">
    <?php include __DIR__ . '/vistas/parciales/header.php'; ?>

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-7 col-lg-5">
                <div class="card shadow-sm border-0 card-login">
                    <div class="card-header bg-primary text-white py-3 text-center">
                        <h4 class="mb-0">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Acceder al sistema
                        </h4>
                    </div>

                    <div class="card-body p-4">
                        <p class="text-muted text-center mb-4">
                            Introduce tus credenciales para entrar a tu panel.
                        </p>

                        <?php if ($textoError): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <span><?= htmlspecialchars($textoError) ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($mensajeOk === 'logout'): ?>
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <span>Sesión cerrada correctamente.</span>
                            </div>
                        <?php endif; ?>

                        <form action="<?= base_url('app/api/auth/login.php') ?>" method="post" autocomplete="off" novalidate>

                            <div class="form-floating mb-3">
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    name="nombre"
                                    placeholder="Usuario o email"
                                    value="<?= htmlspecialchars($nombrePrev) ?>"
                                    required
                                    autofocus
                                    autocomplete="username">
                                <label for="nombre"><i class="bi bi-person me-1"></i> Usuario o email</label>
                            </div>

                            <div class="form-floating mb-2 position-relative">
                                <input
                                    type="password"
                                    class="form-control pe-5"
                                    id="pass"
                                    name="pass"
                                    placeholder="Contraseña"
                                    required>
                                <label for="pass"><i class="bi bi-lock me-1"></i> Contraseña</label>
                                <button
                                    type="button"
                                    class="btn btn-link btn-toggle-pass"
                                    aria-label="Mostrar u ocultar contraseña"
                                    data-target="pass">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-3 mt-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="recordar" name="recordar">
                                    <label class="form-check-label small text-muted" for="recordar">
                                        Recordarme
                                    </label>
                                </div>
                                <a href="#" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Entrar
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer bg-white text-center py-3">
                        <small class="text-muted">
                            ¿No tienes cuenta? Pide acceso a tu administrador.
                        </small>
                    </div>
                </div>

                <p class="text-center text-muted small mt-3">
                    <a href="<?= base_url('index.php') ?>" class="text-decoration-none">
                        <i class="bi bi-arrow-left"></i> Volver al inicio
                    </a>
                </p>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/vistas/parciales/footer.php'; ?>

    <script src="vendor/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.btn-toggle-pass').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.target);
                if (!input) return;
                const visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                btn.querySelector('i').className = visible ? 'bi bi-eye' : 'bi bi-eye-slash';
            });
        });
    </script>
</body>
</html>