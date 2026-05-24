<?php
/**
 * GET /app/api/estadisticas/carga_tecnicos.php
 * Incidencias asignadas por técnico (estado y prioridad de abiertas).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/estadistica_servicio.php';

header('Content-Type: application/json; charset=utf-8');
requerir_rol('admin');

try {
    $data = getCargaIncidenciasPorTecnico($pdo);
    echo json_encode([
        'status' => 'success',
        'data'   => $data,
    ], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
