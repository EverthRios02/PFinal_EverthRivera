<?php
/**
 * Servicio de estadisticas: consultas para los paneles de admin y tecnico.
 */

/**
 * Valida y normaliza un rango [desde, hasta] como Y-m-d, o null si falta alguno o es invalido.
 *
 * @return array{inicio:string,fin:string}|null
 */
function normalizarRangoFechasEstadisticas(?string $desde, ?string $hasta): ?array {
    $desde = is_string($desde) ? trim($desde) : '';
    $hasta = is_string($hasta) ? trim($hasta) : '';
    if ($desde === '' || $hasta === '') {
        return null;
    }
    $d = \DateTimeImmutable::createFromFormat('Y-m-d', $desde);
    $h = \DateTimeImmutable::createFromFormat('Y-m-d', $hasta);
    if (!$d || $d->format('Y-m-d') !== $desde || !$h || $h->format('Y-m-d') !== $hasta) {
        return null;
    }
    if ($d > $h) {
        $tmp = $d;
        $d = $h;
        $h = $tmp;
    }
    return [
        'inicio' => $d->format('Y-m-d 00:00:00'),
        'fin'    => $h->format('Y-m-d 23:59:59'),
    ];
}

/**
 * Resumen estadistico global (admin):
 * conteos por estado, por prioridad y tiempo medio de resolucion en horas.
 *
 * Si $rango es null: comportamiento historico (todos los registros).
 * Si hay rango: graficos por incidencias creadas en el rango; tiempo medio sobre finalizadas
 * con fecha_actualizacion en el rango.
 *
 * @param array{inicio:string,fin:string}|null $rango
 */
function getEstadisticasGlobales($pdo, ?array $rango = null) {
    $resumen = [];

    if ($rango === null) {
        $resumen['estado'] = $pdo
            ->query('SELECT estado, COUNT(*) AS total FROM incidencias GROUP BY estado')
            ->fetchAll(PDO::FETCH_ASSOC);

        $resumen['prioridades'] = $pdo
            ->query('SELECT prioridad, COUNT(*) AS total FROM incidencias GROUP BY prioridad')
            ->fetchAll(PDO::FETCH_ASSOC);

        $sql = 'SELECT AVG(TIMESTAMPDIFF(HOUR, fecha_creacion, fecha_actualizacion)) AS promedio
                FROM incidencias
                WHERE estado = \'finalizada\' AND fecha_actualizacion IS NOT NULL';
        $stmt = $pdo->query($sql);
    } else {
        $sqlE = 'SELECT estado, COUNT(*) AS total FROM incidencias
                 WHERE fecha_creacion >= :ini AND fecha_creacion <= :fin
                 GROUP BY estado';
        $stmtE = $pdo->prepare($sqlE);
        $stmtE->execute([':ini' => $rango['inicio'], ':fin' => $rango['fin']]);
        $resumen['estado'] = $stmtE->fetchAll(PDO::FETCH_ASSOC);

        $sqlP = 'SELECT prioridad, COUNT(*) AS total FROM incidencias
                 WHERE fecha_creacion >= :ini AND fecha_creacion <= :fin
                 GROUP BY prioridad';
        $stmtP = $pdo->prepare($sqlP);
        $stmtP->execute([':ini' => $rango['inicio'], ':fin' => $rango['fin']]);
        $resumen['prioridades'] = $stmtP->fetchAll(PDO::FETCH_ASSOC);

        $sql = 'SELECT AVG(TIMESTAMPDIFF(HOUR, fecha_creacion, fecha_actualizacion)) AS promedio
                FROM incidencias
                WHERE estado = \'finalizada\' AND fecha_actualizacion IS NOT NULL
                  AND fecha_actualizacion >= :ini AND fecha_actualizacion <= :fin';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':ini' => $rango['inicio'], ':fin' => $rango['fin']]);
    }

    $tiempo = $stmt->fetch(PDO::FETCH_ASSOC);
    $resumen['tiempo_medio'] = isset($tiempo['promedio']) ? round((float) $tiempo['promedio'], 2) : 0;

    return $resumen;
}

/**
 * Ranking de eficiencia por tecnico (admin).
 * - resueltas: numero de incidencias finalizadas con dificultad asignada
 * - horas_totales: suma de horas (creacion -> primer cierre del historial)
 * - puntos_totales: suma de pesos por dificultad (baja=1, media=2, alta=3)
 * - indice_eficiencia: puntos_totales / horas_totales
 *
 * @param array{inicio:string,fin:string}|null $rango Si se pasa, solo cierres con fecha_cierre en el rango.
 */
function getRendimientoTecnicos($pdo, ?array $rango = null) {
    $filtroCierre = '';
    if ($rango !== null) {
        $filtroCierre = ' AND c.fecha_cierre >= :r_ini AND c.fecha_cierre <= :r_fin ';
    }

    $sql = "
        SELECT
            u.id AS id_tecnico,
            u.nombre AS tecnico,
            COUNT(*) AS resueltas,
            SUM(TIMESTAMPDIFF(SECOND, i.fecha_creacion, c.fecha_cierre))/3600 AS horas_totales,
            SUM(CASE i.dificultad
                WHEN 'baja' THEN 1
                WHEN 'media' THEN 2
                WHEN 'alta' THEN 3
            END) AS puntos_totales,
            (
                SUM(CASE i.dificultad
                    WHEN 'baja' THEN 1
                    WHEN 'media' THEN 2
                    WHEN 'alta' THEN 3
                END)
                /
                NULLIF(SUM(TIMESTAMPDIFF(SECOND, i.fecha_creacion, c.fecha_cierre))/3600, 0)
            ) AS indice_eficiencia
        FROM incidencias i
        JOIN usuarios u ON u.id = i.id_tecnico
        JOIN (
            SELECT id_incidencia, MIN(fecha) AS fecha_cierre
            FROM historial_incidencias
            WHERE estado_nuevo = 'finalizada'
            GROUP BY id_incidencia
        ) c ON c.id_incidencia = i.id
        WHERE i.id_tecnico IS NOT NULL
          AND i.dificultad IS NOT NULL
          $filtroCierre
        GROUP BY u.id, u.nombre
        ORDER BY indice_eficiencia DESC
    ";

    if ($rango === null) {
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':r_ini' => $rango['inicio'],
        ':r_fin' => $rango['fin'],
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Contadores accionables para el panel admin (sin filtro de fechas: estado actual del sistema).
 *
 * @return array{sin_asignar:int, pendientes_antiguas:int, alta_abierta:int, en_curso_largo:int}
 */
function getEstadisticasColas($pdo): array {
    $st = $pdo->query("SELECT COUNT(*) AS n FROM incidencias
        WHERE estado <> 'finalizada' AND (id_tecnico IS NULL OR id_tecnico = 0)");
    $sin = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    $st = $pdo->query("SELECT COUNT(*) AS n FROM incidencias
        WHERE estado = 'pendiente'
          AND fecha_creacion < DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $pend = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    $st = $pdo->query("SELECT COUNT(*) AS n FROM incidencias
        WHERE estado <> 'finalizada' AND prioridad = 'alta'");
    $alta = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    $st = $pdo->query("SELECT COUNT(*) AS n FROM incidencias
        WHERE estado = 'en_curso'
          AND fecha_creacion < DATE_SUB(NOW(), INTERVAL 14 DAY)");
    $largo = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    return [
        'sin_asignar'         => $sin,
        'pendientes_antiguas' => $pend,
        'alta_abierta'        => $alta,
        'en_curso_largo'      => $largo,
    ];
}

/**
 * Carga actual de incidencias por técnico (panel admin).
 * Sin filtro de fechas: refleja asignaciones actuales en el sistema.
 *
 * @return list<array{
 *   id_tecnico:int,
 *   tecnico:string,
 *   total_asignadas:int,
 *   pendientes:int,
 *   en_curso:int,
 *   finalizadas:int,
 *   abiertas:int,
 *   prioridad_alta:int,
 *   prioridad_media:int,
 *   prioridad_baja:int
 * }>
 */
function getCargaIncidenciasPorTecnico(PDO $pdo): array {
    $sql = "
        SELECT
            u.id AS id_tecnico,
            u.nombre AS tecnico,
            COALESCE(SUM(CASE WHEN i.id IS NOT NULL THEN 1 ELSE 0 END), 0) AS total_asignadas,
            COALESCE(SUM(CASE WHEN i.estado = 'pendiente' THEN 1 ELSE 0 END), 0) AS pendientes,
            COALESCE(SUM(CASE WHEN i.estado = 'en_curso' THEN 1 ELSE 0 END), 0) AS en_curso,
            COALESCE(SUM(CASE WHEN i.estado = 'finalizada' THEN 1 ELSE 0 END), 0) AS finalizadas,
            COALESCE(SUM(CASE WHEN i.estado <> 'finalizada' THEN 1 ELSE 0 END), 0) AS abiertas,
            COALESCE(SUM(CASE WHEN i.estado <> 'finalizada' AND i.prioridad = 'alta' THEN 1 ELSE 0 END), 0) AS prioridad_alta,
            COALESCE(SUM(CASE WHEN i.estado <> 'finalizada' AND i.prioridad = 'media' THEN 1 ELSE 0 END), 0) AS prioridad_media,
            COALESCE(SUM(CASE WHEN i.estado <> 'finalizada' AND i.prioridad = 'baja' THEN 1 ELSE 0 END), 0) AS prioridad_baja
        FROM usuarios u
        LEFT JOIN incidencias i ON i.id_tecnico = u.id
        WHERE u.rol = 'tecnico' AND u.activo = 1
        GROUP BY u.id, u.nombre
        ORDER BY abiertas DESC, u.nombre ASC
    ";

    $filas = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

    return array_map(static function (array $fila): array {
        return [
            'id_tecnico'       => (int) $fila['id_tecnico'],
            'tecnico'          => $fila['tecnico'],
            'total_asignadas'  => (int) $fila['total_asignadas'],
            'pendientes'       => (int) $fila['pendientes'],
            'en_curso'         => (int) $fila['en_curso'],
            'finalizadas'      => (int) $fila['finalizadas'],
            'abiertas'         => (int) $fila['abiertas'],
            'prioridad_alta'   => (int) $fila['prioridad_alta'],
            'prioridad_media'  => (int) $fila['prioridad_media'],
            'prioridad_baja'   => (int) $fila['prioridad_baja'],
        ];
    }, $filas);
}

/**
 * Subconsulta: primer cierre a finalizada por incidencia.
 */
function sqlSubconsultaCierreFinalizada(): string {
    return "
        SELECT id_incidencia, MIN(fecha) AS fecha_cierre
        FROM historial_incidencias
        WHERE estado_nuevo = 'finalizada'
        GROUP BY id_incidencia
    ";
}

/**
 * Rendimiento de un técnico agrupado por dificultad (solo finalizadas con dificultad).
 *
 * @param array{inicio:string,fin:string}|null $rango Filtra por fecha de cierre en historial.
 */
function getRendimientoTecnico($pdo, $id_tecnico, ?array $rango = null) {
    $filtroCierre = '';
    if ($rango !== null) {
        $filtroCierre = ' AND c.fecha_cierre >= :r_ini AND c.fecha_cierre <= :r_fin ';
    }

    $sql = "
        SELECT
            i.dificultad,
            COUNT(*) AS resueltas,
            SUM(TIMESTAMPDIFF(SECOND, i.fecha_creacion, c.fecha_cierre))/3600 AS horas_totales,
            SUM(CASE i.dificultad
                WHEN 'baja' THEN 1
                WHEN 'media' THEN 2
                WHEN 'alta' THEN 3
            END) AS puntos_totales,
            (
                SUM(CASE i.dificultad
                    WHEN 'baja' THEN 1
                    WHEN 'media' THEN 2
                    WHEN 'alta' THEN 3
                END)
                /
                NULLIF(SUM(TIMESTAMPDIFF(SECOND, i.fecha_creacion, c.fecha_cierre))/3600, 0)
            ) AS indice_eficiencia
        FROM incidencias i
        JOIN (" . sqlSubconsultaCierreFinalizada() . ") c ON c.id_incidencia = i.id
        WHERE i.id_tecnico = :id_tecnico
          AND i.dificultad IS NOT NULL
          $filtroCierre
        GROUP BY i.dificultad
        ORDER BY FIELD(i.dificultad,'baja','media','alta')
    ";

    $stmt = $pdo->prepare($sql);
    $params = [':id_tecnico' => $id_tecnico];
    if ($rango !== null) {
        $params[':r_ini'] = $rango['inicio'];
        $params[':r_fin'] = $rango['fin'];
    }
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * KPIs globales del técnico en el período (o histórico si $rango es null).
 *
 * @return array{resueltas:int, tiempo_medio:float, indice_global:float, abiertas:int}
 */
function getResumenKpisTecnico($pdo, $id_tecnico, ?array $rango = null): array {
    $filtroCierre = '';
    if ($rango !== null) {
        $filtroCierre = ' AND c.fecha_cierre >= :r_ini AND c.fecha_cierre <= :r_fin ';
    }

    $sql = "
        SELECT
            COUNT(*) AS resueltas,
            AVG(TIMESTAMPDIFF(HOUR, i.fecha_creacion, c.fecha_cierre)) AS tiempo_medio,
            (
                SUM(CASE i.dificultad
                    WHEN 'baja' THEN 1
                    WHEN 'media' THEN 2
                    WHEN 'alta' THEN 3
                END)
                /
                NULLIF(SUM(TIMESTAMPDIFF(SECOND, i.fecha_creacion, c.fecha_cierre))/3600, 0)
            ) AS indice_global
        FROM incidencias i
        JOIN (" . sqlSubconsultaCierreFinalizada() . ") c ON c.id_incidencia = i.id
        WHERE i.id_tecnico = :id_tecnico
          AND i.dificultad IS NOT NULL
          $filtroCierre
    ";

    $stmt = $pdo->prepare($sql);
    $params = [':id_tecnico' => $id_tecnico];
    if ($rango !== null) {
        $params[':r_ini'] = $rango['inicio'];
        $params[':r_fin'] = $rango['fin'];
    }
    $stmt->execute($params);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    $stAb = $pdo->prepare("SELECT COUNT(*) AS n FROM incidencias
        WHERE id_tecnico = :id AND estado <> 'finalizada'");
    $stAb->execute([':id' => $id_tecnico]);
    $abiertas = (int) ($stAb->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    return [
        'resueltas'      => (int) ($fila['resueltas'] ?? 0),
        'tiempo_medio'   => round((float) ($fila['tiempo_medio'] ?? 0), 2),
        'indice_global'  => round((float) ($fila['indice_global'] ?? 0), 6),
        'abiertas'       => $abiertas,
    ];
}

/**
 * Colas personales del técnico (estado actual, sin filtro de fechas).
 *
 * @return array{pendientes_antiguas:int, alta_abierta:int, en_curso_largo:int}
 */
function getColasTecnico($pdo, $id_tecnico): array {
    $st = $pdo->prepare("SELECT COUNT(*) AS n FROM incidencias
        WHERE id_tecnico = :id AND estado = 'pendiente'
          AND fecha_creacion < DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $st->execute([':id' => $id_tecnico]);
    $pend = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    $st = $pdo->prepare("SELECT COUNT(*) AS n FROM incidencias
        WHERE id_tecnico = :id AND estado <> 'finalizada' AND prioridad = 'alta'");
    $st->execute([':id' => $id_tecnico]);
    $alta = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    $st = $pdo->prepare("SELECT COUNT(*) AS n FROM incidencias
        WHERE id_tecnico = :id AND estado = 'en_curso'
          AND fecha_creacion < DATE_SUB(NOW(), INTERVAL 14 DAY)");
    $st->execute([':id' => $id_tecnico]);
    $largo = (int) ($st->fetch(PDO::FETCH_ASSOC)['n'] ?? 0);

    return [
        'pendientes_antiguas' => $pend,
        'alta_abierta'        => $alta,
        'en_curso_largo'      => $largo,
    ];
}

/**
 * Incidencias del técnico agrupadas por estado (para gráfico donut).
 * Con rango: solo incidencias creadas en ese período.
 */
function getEstadosIncidenciasTecnico($pdo, $id_tecnico, ?array $rango = null) {
    $sql = 'SELECT estado, COUNT(*) AS total FROM incidencias
            WHERE id_tecnico = :id_tecnico';
    if ($rango !== null) {
        $sql .= ' AND fecha_creacion >= :ini AND fecha_creacion <= :fin';
    }
    $sql .= ' GROUP BY estado';

    $stmt = $pdo->prepare($sql);
    $params = [':id_tecnico' => $id_tecnico];
    if ($rango !== null) {
        $params[':ini'] = $rango['inicio'];
        $params[':fin'] = $rango['fin'];
    }
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
