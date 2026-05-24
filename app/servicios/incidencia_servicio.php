<?php
/**
 * Servicio de incidencias: SQL y reglas de negocio relacionadas con incidencias.
 */

/**
 * Incidencias asignadas a un técnico (todas las que tengan id_tecnico), para el panel homogéneo con admin.
 */
function getIncidenciasTecnico($pdo, $id_tecnico) {
    $sql = 'SELECT i.id, i.codigo_seguimiento, i.titulo, i.prioridad, i.estado,
                   i.fecha_creacion, i.nombre_contacto_publico, i.telefono_contacto_publico
            FROM incidencias i
            WHERE i.id_tecnico = :id_tecnico
            ORDER BY i.fecha_creacion DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_tecnico', $id_tecnico, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Todas las incidencias para el panel admin.
 */
/**
 * Incidencias del cliente fijo (vinculadas por usuario_id).
 */
function getIncidenciasCliente($pdo, $id_usuario) {
    $sql = 'SELECT i.id, i.codigo_seguimiento, i.titulo, i.prioridad, i.estado,
                   i.ubicacion, i.fecha_creacion, i.fecha_actualizacion
            FROM incidencias i
            WHERE i.usuario_id = :id_usuario
            ORDER BY i.fecha_creacion DESC';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Comprueba que la incidencia pertenece al cliente logueado.
 */
function incidenciaPerteneceACliente($pdo, $id_usuario, $id_incidencia): bool {
    $stmt = $pdo->prepare('SELECT 1 FROM incidencias WHERE id = :id AND usuario_id = :uid LIMIT 1');
    $stmt->execute([':id' => $id_incidencia, ':uid' => $id_usuario]);
    return (bool) $stmt->fetchColumn();
}

/**
 * Detalle de una incidencia para el panel cliente (sin datos internos de gestión).
 */
function getDetalleIncidenciaCliente($pdo, $id_usuario, $id_incidencia) {
    if (!incidenciaPerteneceACliente($pdo, $id_usuario, $id_incidencia)) {
        return null;
    }
    $sql = 'SELECT i.id, i.codigo_seguimiento, i.titulo, i.descripcion, i.ubicacion,
                   i.estado, i.prioridad, i.resolucion, i.fecha_creacion, i.fecha_actualizacion
            FROM incidencias i
            WHERE i.id = :id AND i.usuario_id = :uid
            LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id_incidencia, ':uid' => $id_usuario]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function getAllIncidencias($pdo) {
    $sql = "SELECT i.id, i.codigo_seguimiento, i.titulo, i.prioridad, i.estado,
                   i.id_tecnico, i.fecha_creacion, u.nombre
            FROM incidencias i
            LEFT JOIN usuarios u ON i.id_tecnico = u.id
            ORDER BY i.fecha_creacion DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Registra un evento en el historial de la incidencia.
 */
function registrarHistorial($pdo, $id_incidencia, $id_usuario, $id_tecnico, $estado_ant, $estado_nue, $nota, $resolucion_informe = null) {
    $sql = "INSERT INTO historial_incidencias
            (id_incidencia, id_usuario, id_tecnico_asignado, estado_anterior, estado_nuevo, nota_tecnica, resolucion_informe, fecha)
            VALUES (:id_inc, :id_usu, :id_tec, :est_ant, :est_nue, :nota, :resolucion, NOW())";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':id_inc' => $id_incidencia,
        ':id_usu' => $id_usuario,
        ':id_tec' => $id_tecnico,
        ':est_ant' => $estado_ant,
        ':est_nue' => $estado_nue,
        ':nota'    => $nota,
        ':resolucion' => $resolucion_informe,
    ]);
}
