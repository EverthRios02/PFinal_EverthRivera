<?php
/**
 * GET /app/api/historial/listar_cliente.php?id=...
 * Historial visible para el cliente: solo cambios de estado (sin notas técnicas).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/incidencia_servicio.php';

header('Content-Type: application/json');
requerir_rol('cliente_fijo');

try {
    $id_incidencia = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($id_incidencia <= 0) {
        echo json_encode([]);
        exit;
    }

    $idUsuario = (int) $_SESSION['id_usuario'];
    if (!incidenciaPerteneceACliente($pdo, $idUsuario, $id_incidencia)) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'msg' => 'Acceso no autorizado']);
        exit;
    }

    $sql = "SELECT h.estado_anterior, h.estado_nuevo, h.fecha
            FROM historial_incidencias h
            WHERE h.id_incidencia = ?
              AND h.estado_anterior IS NOT NULL
              AND h.estado_nuevo IS NOT NULL
              AND h.estado_anterior <> h.estado_nuevo
            ORDER BY h.fecha ASC, h.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_incidencia]);
    $filas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(array_reverse($filas));
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
