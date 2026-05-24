<?php
/**
 * GET /app/api/estadisticas/globales.php
 * Resumen global de incidencias para el panel admin (estados, prioridades, tiempo medio).
 *
 * Query opcional: ?desde=YYYY-MM-DD&hasta=YYYY-MM-DD (ambos obligatorios para filtrar).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/estadistica_servicio.php';

header('Content-Type: application/json');
requerir_rol('admin');

try {
    $rango = normalizarRangoFechasEstadisticas($_GET['desde'] ?? null, $_GET['hasta'] ?? null);
    $datos = getEstadisticasGlobales($pdo, $rango);

    $meta = [
        'filtro_fecha_activo' => $rango !== null,
        'desde'               => null,
        'hasta'               => null,
    ];
    if ($rango !== null) {
        $meta['desde'] = substr($rango['inicio'], 0, 10);
        $meta['hasta'] = substr($rango['fin'], 0, 10);
    }

    echo json_encode([
        'status' => 'success',
        'data'   => $datos,
        'meta'   => $meta,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
