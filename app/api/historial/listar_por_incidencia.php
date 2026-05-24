<?php
/**
 * GET /app/api/historial/listar_por_incidencia.php?id=...
 * Historial de cambios de una incidencia (lo usa el modal de gestion del admin).
 */

require_once __DIR__ . '/../../soporte/db.php';

header('Content-Type: application/json');

try {
    $id_incidencia = $_GET['id'] ?? null;

    if (!$id_incidencia) {
        echo json_encode([]);
        exit;
    }

    $sql = "SELECT h.id, h.id_incidencia, h.id_usuario, h.id_tecnico_asignado,
                   h.estado_anterior, h.estado_nuevo, h.nota_tecnica, h.resolucion_informe, h.fecha,
                   u_autor.nombre AS nombre_autor, u_tec.nombre AS nombre_tecnico,
                   i.resolucion AS resolucion_incidencia_actual
            FROM historial_incidencias h
            LEFT JOIN usuarios u_autor ON h.id_usuario = u_autor.id
            LEFT JOIN usuarios u_tec ON h.id_tecnico_asignado = u_tec.id
            LEFT JOIN incidencias i ON i.id = h.id_incidencia
            WHERE h.id_incidencia = ?
            ORDER BY h.fecha ASC, h.id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id_incidencia]);
    $todas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $resolucionIncidencia = null;
    if (!empty($todas)) {
        $resolucionIncidencia = $todas[0]['resolucion_incidencia_actual'] ?? null;
    }

    $prevTecnico = null;
    $filtradas    = [];
    foreach ($todas as $fila) {
        $rawTec = $fila['id_tecnico_asignado'] ?? null;
        if ($rawTec === null || $rawTec === '') {
            $tecActual = null;
        } else {
            $tecActual = (int) $rawTec;
        }
        $cambioEstado = ($fila['estado_anterior'] !== $fila['estado_nuevo']);
        $tieneNota    = ($fila['nota_tecnica'] !== null && $fila['nota_tecnica'] !== '');
        $cambioTecnico = ($tecActual !== $prevTecnico);

        $tieneResolucion = ($fila['resolucion_informe'] !== null && trim((string) $fila['resolucion_informe']) !== '');
        $pasaAFinalizada = ($fila['estado_nuevo'] === 'finalizada' && $cambioEstado);

        if ($cambioEstado || $tieneNota || $cambioTecnico || $tieneResolucion || $pasaAFinalizada) {
            if ($fila['estado_nuevo'] === 'finalizada' && !$tieneResolucion && $resolucionIncidencia !== null) {
                $txtInc = trim((string) $resolucionIncidencia);
                if ($txtInc !== '') {
                    $fila['resolucion_informe'] = $resolucionIncidencia;
                }
            }
            unset($fila['resolucion_incidencia_actual']);
            $filtradas[] = $fila;
        }
        $prevTecnico = $tecActual;
    }

    $filtradas = array_reverse($filtradas);

    echo json_encode($filtradas);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
