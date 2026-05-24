<?php 
    $scriptActual = basename($_SERVER['SCRIPT_NAME'] ?? '');
    function navActivo(string $script, string $actual): string {
        return ($script === $actual) ? 'active' : '';
    }
    require_once __DIR__ . '/../../app/soporte/config.php'; 
    $enDashboard = isset($en_dashboard) && $en_dashboard;
    $urlDashboardAdmin   = base_url('vistas/admin/dashboard.php');
    $urlDashboardTecnico = base_url('vistas/tecnico/dashboard.php');
    $urlDashboardCliente = base_url('vistas/cliente/dashboard.php');
?>
<link rel="stylesheet" href="<?= base_url('assets/css/header.css') ?>">
<link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
<header class="main-header">
    <nav class="navbar navbar-expand-md main-header-navbar main-nav" aria-label="Navegación principal">
        <a class="navbar-brand logo p-0" href="<?= base_url('index.php') ?>">
            <img src="<?= base_url('assets/img/logo.PNG') ?>" alt="Gestión Eléctrica" class="site-logo-img" width="200" height="56" decoding="async">
        </a>
        <button class="navbar-toggler main-header-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#headerNavCollapse"
                aria-controls="headerNavCollapse" aria-expanded="false"
                aria-label="Abrir menú de navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="headerNavCollapse">
            <ul class="navbar-nav ms-md-auto nav nav-pills border-0"
                id="menuPrincipal"
                <?= $enDashboard ? 'role="tablist"' : '' ?>>

                <li class="nav-item">
                    <a class="nav-link" href="<?= base_url('index.php') ?>">
                        <i class="bi bi-house"></i> Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= navActivo('seguimiento.php', $scriptActual) ?>"
                       href="<?= base_url('vistas/publica/seguimiento.php') ?>">
                        <i class="bi bi-search"></i> Seguimiento
                    </a>
                </li>

                <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>

                <?php if ($enDashboard): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active"
                            id="tab-incidencias"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-incidencias"
                            type="button" role="tab" aria-controls="seccion-incidencias" aria-selected="true">
                            <i class="bi bi-ticket-perforated"></i> Incidencias
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                            id="tab-usuarios"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-usuarios"
                            type="button" role="tab" aria-controls="seccion-usuarios" aria-selected="false">
                            <i class="bi bi-people"></i> Usuarios
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                            id="tab-nueva"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-nueva"
                            type="button" role="tab" aria-controls="seccion-nueva" aria-selected="false">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                            id="tab-estadisticas"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-estadisticas"
                            type="button" role="tab" aria-controls="seccion-estadisticas" aria-selected="false">
                            <i class="bi bi-bar-chart"></i> Estadísticas
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-cuenta" data-bs-toggle="tab"
                            data-bs-target="#seccion-cuenta" type="button" role="tab"
                            aria-controls="seccion-cuenta" aria-selected="false">
                            <i class="bi bi-person"></i> Mi cuenta
                        </button>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardAdmin ?>#seccion-incidencias">
                            <i class="bi bi-ticket-perforated"></i> Incidencias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardAdmin ?>?tab=nueva">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardAdmin ?>#seccion-usuarios">
                            <i class="bi bi-people"></i> Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardAdmin ?>#seccion-estadisticas">
                            <i class="bi bi-bar-chart"></i> Estadísticas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardAdmin ?>#seccion-cuenta">
                            <i class="bi bi-person"></i> Mi cuenta
                        </a>
                    </li>
                <?php endif; ?>

                <?php elseif (($_SESSION['rol'] ?? '') === 'tecnico'): ?>

                <?php if ($enDashboard): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active"
                            id="tab-incidencias"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-incidencias"
                            type="button" role="tab" aria-controls="seccion-incidencias" aria-selected="true">
                            <i class="bi bi-ticket-perforated"></i> Incidencias
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                            id="tab-nueva"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-nueva"
                            type="button" role="tab" aria-controls="seccion-nueva" aria-selected="false">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link"
                            id="tab-estadisticas"
                            data-bs-toggle="tab"
                            data-bs-target="#seccion-estadisticas"
                            type="button" role="tab" aria-controls="seccion-estadisticas" aria-selected="false">
                            <i class="bi bi-bar-chart"></i> Estadísticas
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-cuenta" data-bs-toggle="tab"
                            data-bs-target="#seccion-cuenta" type="button" role="tab"
                            aria-controls="seccion-cuenta" aria-selected="false">
                            <i class="bi bi-person"></i> Mi cuenta
                        </button>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardTecnico ?>#seccion-incidencias">
                            <i class="bi bi-ticket-perforated"></i> Incidencias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardTecnico ?>?tab=nueva">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardTecnico ?>#seccion-estadisticas">
                            <i class="bi bi-bar-chart"></i> Estadísticas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardTecnico ?>#seccion-cuenta">
                            <i class="bi bi-person"></i> Mi cuenta
                        </a>
                    </li>
                <?php endif; ?>

                <?php elseif (($_SESSION['rol'] ?? '') === 'cliente_fijo'): ?>

                <?php if ($enDashboard): ?>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-incidencias" data-bs-toggle="tab"
                            data-bs-target="#seccion-incidencias" type="button" role="tab"
                            aria-controls="seccion-incidencias" aria-selected="true">
                            <i class="bi bi-ticket-perforated"></i> Mis incidencias
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-nueva" data-bs-toggle="tab"
                            data-bs-target="#seccion-nueva" type="button" role="tab"
                            aria-controls="seccion-nueva" aria-selected="false">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-cuenta" data-bs-toggle="tab"
                            data-bs-target="#seccion-cuenta" type="button" role="tab"
                            aria-controls="seccion-cuenta" aria-selected="false">
                            <i class="bi bi-person"></i> Mi cuenta
                        </button>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardCliente ?>#seccion-incidencias">
                            <i class="bi bi-ticket-perforated"></i> Mis incidencias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardCliente ?>#seccion-nueva">
                            <i class="bi bi-exclamation-circle"></i> Avisar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $urlDashboardCliente ?>#seccion-cuenta">
                            <i class="bi bi-person"></i> Mi cuenta
                        </a>
                    </li>
                <?php endif; ?>

                <?php endif; ?>

                <?php if (!isset($_SESSION['id_usuario']) || !$enDashboard): ?>
                <li class="nav-item">
                    <a class="nav-link <?= navActivo('avisar.php', $scriptActual) ?>" href="<?= base_url('vistas/publica/avisar.php') ?>">
                        <i class="bi bi-exclamation-circle"></i> Avisar
                    </a>
                </li>
                <?php endif; ?>

                <?php if (isset($_SESSION['id_usuario'])): ?>
                    <li class="nav-item">
                        <a class="nav-link text-danger d-flex align-items-center" href="<?= base_url('logout.php') ?>">
                            <i class="bi bi-box-arrow-right me-2"></i> Salir
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center" href="<?= base_url('login.php') ?>">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Entrar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var collapseEl = document.getElementById('headerNavCollapse');
    if (!collapseEl || typeof bootstrap === 'undefined') return;
    var collapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
    collapseEl.querySelectorAll('a.nav-link, button.nav-link[data-bs-toggle="tab"]').forEach(function (el) {
        el.addEventListener('click', function () {
            if (collapseEl.classList.contains('show')) collapse.hide();
        });
    });
});
</script>
