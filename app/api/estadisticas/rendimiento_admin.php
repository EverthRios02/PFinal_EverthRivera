<?php
/**
 * GET /app/api/estadisticas/rendimiento_admin.php
 * Ranking de eficiencia de todos los tecnicos (panel admin).
 *
 * Query opcional: ?desde=YYYY-MM-DD&hasta=YYYY-MM-DD — solo cierres en ese rango.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/estadistica_servicio.php';

header('Content-Type: application/json');
requerir_rol('admin');

try {
    $rango = normalizarRangoFechasEstadisticas($_GET['desde'] ?? null, $_GET['hasta'] ?? null);
    $ranking = getRendimientoTecnicos($pdo, $rango);
    echo json_encode(['status' => 'success', 'data' => $ranking]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
