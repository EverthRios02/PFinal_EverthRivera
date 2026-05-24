<?php
/**
 * GET /app/api/incidencias/listar_todas.php
 * Devuelve todas las incidencias (panel admin).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/incidencia_servicio.php';

header('Content-Type: application/json');
requerir_rol('admin');

try {
    $incidencias = getAllIncidencias($pdo);
    echo json_encode($incidencias);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener datos: ' . $e->getMessage()]);
}
