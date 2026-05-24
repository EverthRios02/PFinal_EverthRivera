<?php
$rol_requerido = ['cliente_fijo', 'admin'];
$en_dashboard = true;
require_once __DIR__ . '/../../app/middlewares/requerir_sesion.php';
require_once __DIR__ . '/../../app/soporte/db.php';

$perfilUsuario = [];
if (!empty($_SESSION['id_usuario'])) {
    $stPerfil = $pdo->prepare(
        'SELECT id, nombre, email, telefono FROM usuarios WHERE id = ? AND activo = 1 LIMIT 1'
    );
    $stPerfil->execute([(int) $_SESSION['id_usuario']]);
    $perfilUsuario = $stPerfil->fetch(PDO::FETCH_ASSOC) ?: [];
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente</title>
    <link rel="stylesheet" href="../../vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../assets/css/comun.css">
    <link rel="stylesheet" href="../../assets/css/admin.css">
    <link rel="stylesheet" href="../../assets/css/footer.css?v=9">
    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/favicon.ico'); ?>">
</head>

<body>
    <?php include_once __DIR__ . '/../parciales/header.php'; ?>

    <main class="container py-4">
        <h1>Panel de cliente</h1>
        <p class="text-muted">Hola, <?= htmlspecialchars($_SESSION['nombre'] ?? '') ?></p>

        <div class="tab-content mt-4" id="clienteTabsContent">
            <?php
            $incidencias_titulo = 'Mis incidencias';
            $mostrar_columna_tecnico = false;
            $mostrar_prioridad = false;
            include __DIR__ . '/../parciales/dashboard/seccion_incidencias.php';
            $aviso_en_tab = true;
            $aviso_titulo_seccion = 'Incidencia';
            include __DIR__ . '/../parciales/dashboard/seccion_nueva_incidencia.php';
            include __DIR__ . '/../parciales/dashboard/seccion_mi_cuenta.php';
            ?>
        </div>
    </main>

    <?php
    include_once __DIR__ . '/../parciales/footer.php';
    include_once __DIR__ . '/../parciales/modales/detalle_incidencia_cliente.php';
    include_once __DIR__ . '/../parciales/modales/toast_notificacion.php';
    ?>

    <script>
        window.MI_PERFIL = <?= json_encode($perfilUsuario, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    </script>
    <script src="../../vendor/js/bootstrap.bundle.min.js"></script>
    <script src="../../assets/js/soporte/validacion.js"></script>
    <script src="../../assets/js/global.js"></script>
    <script src="../../assets/js/paginas/incidencias_dashboard.js"></script>
    <script src="../../assets/js/paginas/mi_cuenta.js"></script>
    <script src="../../assets/js/paginas/cliente.js"></script>
    <script src="../../assets/js/paginas/aviso_incidencia.js"></script>
</body>

</html>
