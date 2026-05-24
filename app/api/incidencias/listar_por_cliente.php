<?php
/**
 * GET /app/api/incidencias/listar_por_cliente.php
 * Incidencias del cliente fijo autenticado (usuario_id).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/incidencia_servicio.php';

header('Content-Type: application/json');
requerir_rol('cliente_fijo');

try {
    $incidencias = getIncidenciasCliente($pdo, (int) $_SESSION['id_usuario']);
    echo json_encode($incidencias);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => 'Error al obtener datos']);
}
