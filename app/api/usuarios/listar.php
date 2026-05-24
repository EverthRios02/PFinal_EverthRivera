<?php
/**
 * GET /app/api/usuarios/listar.php
 * Lista usuarios con filtros ?q= y ?rol=.
 * Por defecto solo activos (activo = 1).
 * Si el solicitante es admin y envía ?inactivos=1, lista solo inactivos (activo = 0).
 * El técnico solo ve activos aunque envíe inactivos=1 (evita filtrar mal los selects).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';

header('Content-Type: application/json');
requerir_rol(['admin', 'tecnico']);

try {
    $busqueda = isset($_GET['q']) ? '%' . $_GET['q'] . '%' : '%%';
    $rol = isset($_GET['rol']) ? $_GET['rol'] : '';

    $quiereInactivos = ($_SESSION['rol'] === 'admin'
        && isset($_GET['inactivos'])
        && $_GET['inactivos'] === '1');

    $filtroActivo = $quiereInactivos ? 0 : 1;

    $sql = 'SELECT id, nombre, email, telefono, rol, activo FROM usuarios
            WHERE activo = :activo
              AND (nombre LIKE :busq OR email LIKE :busq)';

    if ($rol !== '') {
        $sql .= ' AND rol = :rol';
    }

    $sql .= ' ORDER BY rol ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':activo', $filtroActivo, PDO::PARAM_INT);
    $stmt->bindValue(':busq', $busqueda);
    if ($rol !== '') {
        $stmt->bindValue(':rol', $rol);
    }

    $stmt->execute();
    $resultado = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($resultado);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
