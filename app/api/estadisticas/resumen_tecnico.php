<?php
/**
 * GET /app/api/estadisticas/resumen_tecnico.php
 * Resumen de estadísticas del técnico logueado (KPIs, dificultad, colas, estados).
 * Query opcional: ?desde=YYYY-MM-DD&hasta=YYYY-MM-DD
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/estadistica_servicio.php';

header('Content-Type: application/json');
requerir_rol('tecnico');

try {
    $idTecnico = $_SESSION['id_usuario'];
    $rango = normalizarRangoFechasEstadisticas($_GET['desde'] ?? null, $_GET['hasta'] ?? null);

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
        'meta'   => $meta,
        'data'   => [
            'kpis'           => getResumenKpisTecnico($pdo, $idTecnico, $rango),
            'por_dificultad' => getRendimientoTecnico($pdo, $idTecnico, $rango),
            'colas'          => getColasTecnico($pdo, $idTecnico),
            'por_estado'     => getEstadosIncidenciasTecnico($pdo, $idTecnico, $rango),
        ],
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
