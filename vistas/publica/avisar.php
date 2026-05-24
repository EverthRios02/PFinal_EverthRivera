<?php
require_once __DIR__ . '/../../app/soporte/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Si está logueado, redirigir al dashboard con la pestaña Nueva incidencia
if (!empty($_SESSION['id_usuario']) && !empty($_SESSION['rol'])) {
    $rol = $_SESSION['rol'];
    if ($rol === 'admin') {
        header('Location: ' . base_url('vistas/admin/dashboard.php?tab=nueva'));
        exit();
    }
    if ($rol === 'tecnico') {
        header('Location: ' . base_url('vistas/tecnico/dashboard.php?tab=nueva'));
        exit();
    }
    if ($rol === 'cliente_fijo') {
        header('Location: ' . base_url('vistas/cliente/dashboard.php?tab=nueva'));
        exit();
    }
}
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
    <link rel="stylesheet" href="../../assets/css/footer.css?v=9">
    <title>Avisar Incidencia | Sistema Eléctrico</title>
</head>

<body class="bg-light">
    <?php include __DIR__ . '/../parciales/header.php'; ?>

    <main class="container py-5">
        <?php
        $aviso_en_tab = false;
        $aviso_contacto = ['nombre' => '', 'telefono' => ''];
        include __DIR__ . '/../parciales/dashboard/seccion_nueva_incidencia.php';
        ?>
    </main>

    <?php include __DIR__ . '/../parciales/footer.php'; ?>
    <script src="../../vendor/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/soporte/validacion.js"></script>
    <script src="../../assets/js/paginas/aviso_incidencia.js"></script>
</body>

</html>
