<?php
/**
 * GET /app/api/incidencias/detalle_cliente.php?id=...
 * Detalle de una incidencia propia del cliente fijo.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/incidencia_servicio.php';

header('Content-Type: application/json');
requerir_rol('cliente_fijo');

try {
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'msg' => 'ID no válido']);
        exit;
    }

    $detalle = getDetalleIncidenciaCliente($pdo, (int) $_SESSION['id_usuario'], $id);
    if (!$detalle) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'msg' => 'Incidencia no encontrada']);
        exit;
    }

    echo json_encode(['status' => 'success', 'data' => $detalle]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
