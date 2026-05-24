<?php
/**
 * GET /app/api/incidencias/obtener_una.php?id=...
 * Devuelve los datos de una incidencia para el modal de gestion.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';

header('Content-Type: application/json');
requerir_rol(['admin', 'tecnico']);

if (!isset($_GET['id'])) {
    echo json_encode(['status' => 'error', 'msg' => 'ID no proporcionado']);
    exit;
}

try {
    $id = $_GET['id'];

    $sql = "SELECT id, codigo_seguimiento AS codigo, titulo, descripcion, prioridad, estado, id_tecnico,dificultad, resolucion, fecha_creacion FROM incidencias WHERE id = :id LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        echo json_encode($resultado);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'Incidencia no encontrada']);
    }

} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'msg' => 'Error de base de datos: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'msg' => 'Error general: ' . $e->getMessage()]);
}
