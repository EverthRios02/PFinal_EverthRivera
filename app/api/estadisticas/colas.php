<?php
/**
 * GET /app/api/estadisticas/colas.php
 * Contadores accionables (atrasos, sin asignar, prioridad alta abierta).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/estadistica_servicio.php';

header('Content-Type: application/json');
requerir_rol('admin');

try {
    $data = getEstadisticasColas($pdo);
    echo json_encode([
        'status' => 'success',
        'data'   => $data,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
