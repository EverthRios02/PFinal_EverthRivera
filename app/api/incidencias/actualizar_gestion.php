<?php
/**
 * POST /app/api/incidencias/actualizar_gestion.php
 * Actualiza estado, dificultad, tecnico, resolucion y prioridad (solo admin) desde el modal de gestion.
 *
 * Reglas de negocio:
 *  - Si se finaliza por primera vez: resolucion y dificultad obligatorias.
 *  - Si el rol es 'tecnico': no puede reasignar tecnico (se mantiene el actual o
 *    se fija a si mismo).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../soporte/validacion.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/incidencia_servicio.php';
require_once __DIR__ . '/../../servicios/notificacion_servicio.php';

header('Content-Type: application/json');
requerir_rol(['admin', 'tecnico']);

$id         = $_POST['id'] ?? null;
$estado     = $_POST['estado'] ?? null;
$id_tecnico = $_POST['id_tecnico'] ?? null;
$resolucion = $_POST['inc_resolucion'] ?? null;
$dificultad = $_POST['inc_dificultad'] ?? null;
$notificacion = $_POST['notificar'] ?? 0;
$codigoInc = $_POST['inc_codigo'] ?? null;

if (!$id || !$estado) {
    echo json_encode(['status' => 'error', 'msg' => 'Datos insuficientes']);
    exit();
}

$estado = trim((string) $estado);
if (!estadoIncidenciaValido($estado)) {
    echo json_encode(['status' => 'error', 'msg' => 'Estado no permitido']);
    exit();
}

try {
    // Datos previos
    $sql = "SELECT estado, resolucion, dificultad, id_tecnico, prioridad FROM incidencias WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $inc_previa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$inc_previa) {
        echo json_encode(['status' => 'error', 'msg' => 'Incidencia no encontrada']);
        exit();
    }

    $e_anterior = $inc_previa['estado'];

    // Normalizar dificultad
    $dificultad = is_string($dificultad) ? strtolower(trim($dificultad)) : null;
    if ($dificultad === '') $dificultad = null;

    $dificultadesValidas = [null, 'baja', 'media', 'alta'];
    if (!in_array($dificultad, $dificultadesValidas, true)) {
        echo json_encode(['status' => 'error', 'msg' => 'Dificultad invalida']);
        exit;
    }

    // Si finaliza por primera vez: resolucion obligatoria
    if ($estado === 'finalizada' && $e_anterior !== 'finalizada' && empty($resolucion)) {
        echo json_encode(['status' => 'error', 'msg' => 'La resolucion es obligatoria para finalizar la incidencia.']);
        exit;
    }

    // Si finaliza por primera vez: dificultad obligatoria
    if ($estado === 'finalizada' && $e_anterior !== 'finalizada' && empty($dificultad)) {
        echo json_encode(['status' => 'error', 'msg' => 'La dificultad tecnica es obligatoria para finalizar la incidencia.']);
        exit;
    }

    // Resolucion final
    if ($estado === 'finalizada') {
        $resolucion_final = !empty($resolucion) ? $resolucion : $inc_previa['resolucion'];
    } else {
        $resolucion_final = $inc_previa['resolucion'];
    }

    // Si no viene dificultad, mantenemos la anterior
    $dificultad_final = ($dificultad !== null) ? $dificultad : $inc_previa['dificultad'];

    $prioridad_final = $inc_previa['prioridad'] ?? 'media';
    if (($_SESSION['rol'] ?? '') === 'admin' && isset($_POST['prioridad'])) {
        $prioridad_post = strtolower(trim((string) $_POST['prioridad']));
        if (!prioridadIncidenciaValido($prioridad_post)) {
            echo json_encode(['status' => 'error', 'msg' => 'Prioridad no permitida']);
            exit;
        }
        $prioridad_final = $prioridad_post;
    }

    // Nota
    $nota_limpia = !empty($_POST['nota_tecnica']) ? trim($_POST['nota_tecnica']) : null;

    // Tecnico final segun rol
    if ($_SESSION['rol'] === 'tecnico') {
        $tecnico_final = !empty($inc_previa['id_tecnico']) ? $inc_previa['id_tecnico'] : $_SESSION['id_usuario'];
    } else {
        $tecnico_final = (empty($id_tecnico) || $id_tecnico == "0") ? null : $id_tecnico;
    }

    // Notificar vía WhatsApp solo si cambió el estado (cola whatsapp_logs; el bot envía cuando corresponda)
    $cambio_estado = ($e_anterior !== $estado);
    if ($notificacion == '1' && !empty($codigoInc) && $cambio_estado) {
        $etiquetasEstado = [
            'pendiente'   => 'Pendiente',
            'en_curso'    => 'En curso',
            'finalizada'  => 'Finalizada',
        ];
        $estadoLegible = $etiquetasEstado[$estado] ?? $estado;
        $urlSeguimiento = base_url(
            'vistas/publica/seguimiento.php?codigo=' . urlencode((string) $codigoInc)
        );

        $mensajeCliente =
            "📢 *Actualización de incidencia*\n\n" .
            "Hola, le informamos desde *Gestión Eléctrica* que su aviso *{$codigoInc}* " .
            "ha pasado al estado: *{$estadoLegible}*.\n\n" .
            "Consulte el detalle aquí:\n{$urlSeguimiento}\n\n" .
            "Gracias por su colaboración.";

        NotificacionServicio::insertNotificacion($pdo, $id, $mensajeCliente, 'cliente');
    }

    // Actualizar tabla principal
    $sql1 = "UPDATE incidencias
             SET estado = :estado,
                 id_tecnico = :tecnico,
                 resolucion = :resolucion,
                 dificultad = :dificultad,
                 prioridad = :prioridad
             WHERE id = :id";
    $stmt1 = $pdo->prepare($sql1);
    $resultado = $stmt1->execute([
        ':estado'     => $estado,
        ':tecnico'    => $tecnico_final,
        ':resolucion' => $resolucion_final,
        ':dificultad' => $dificultad_final,
        ':prioridad'  => $prioridad_final,
        ':id'         => $id
    ]);

    if ($resultado) {
        try {
            $tec_prev = $inc_previa['id_tecnico'] !== null && $inc_previa['id_tecnico'] !== '' ? (int) $inc_previa['id_tecnico'] : null;
            $tec_nuevo = $tecnico_final !== null && $tecnico_final !== '' ? (int) $tecnico_final : null;
            $cambio_tecnico = ($tec_prev !== $tec_nuevo);
            $cambio_nota    = ($nota_limpia !== null && $nota_limpia !== '');
            $res_prev = trim((string) ($inc_previa['resolucion'] ?? ''));
            $res_nueva = trim((string) ($resolucion_final ?? ''));
            $cambio_resolucion = ($res_prev !== $res_nueva);
            $cambio_dificultad = (($inc_previa['dificultad'] ?? null) !== $dificultad_final);
            $pri_prev = strtolower(trim((string) ($inc_previa['prioridad'] ?? 'media')));
            $pri_nueva = strtolower(trim((string) $prioridad_final));
            $cambio_prioridad = ($pri_prev !== $pri_nueva);

            $etiquetasPrioridad = [
                'baja'  => 'Baja',
                'media' => 'Media',
                'alta'  => 'Alta',
            ];

            if ($e_anterior === 'finalizada' && $estado === 'finalizada') {
                if ($cambio_resolucion && ($nota_limpia === null || $nota_limpia === '')) {
                    $nombre = $_SESSION['nombre'] ?? 'Usuario';
                    $nota_limpia = 'Informe de resolución actualizado por ' . $nombre . '.';
                } elseif ($cambio_dificultad && ($nota_limpia === null || $nota_limpia === '')) {
                    $nombre = $_SESSION['nombre'] ?? 'Usuario';
                    $nota_limpia = 'Dificultad técnica del informe actualizada por ' . $nombre . '.';
                } elseif ($cambio_prioridad && ($nota_limpia === null || $nota_limpia === '')) {
                    $nombre = $_SESSION['nombre'] ?? 'Usuario';
                    $ant = $etiquetasPrioridad[$pri_prev] ?? ucfirst($pri_prev);
                    $nue = $etiquetasPrioridad[$pri_nueva] ?? ucfirst($pri_nueva);
                    $nota_limpia = "Prioridad actualizada de {$ant} a {$nue} por {$nombre}.";
                }
                $cambio_nota = ($nota_limpia !== null && $nota_limpia !== '');
            } elseif ($cambio_prioridad && ($nota_limpia === null || $nota_limpia === '')) {
                $nombre = $_SESSION['nombre'] ?? 'Usuario';
                $ant = $etiquetasPrioridad[$pri_prev] ?? ucfirst($pri_prev);
                $nue = $etiquetasPrioridad[$pri_nueva] ?? ucfirst($pri_nueva);
                $nota_limpia = "Prioridad actualizada de {$ant} a {$nue} por {$nombre}.";
                $cambio_nota = true;
            }

            if ($cambio_estado || $cambio_tecnico || $cambio_nota || $cambio_resolucion || $cambio_dificultad || $cambio_prioridad) {
                $resolucion_historial = null;
                if ($estado === 'finalizada' && ($cambio_estado || $cambio_resolucion)) {
                    $txtRes = trim((string) ($resolucion_final ?? ''));
                    if ($txtRes !== '') {
                        $resolucion_historial = $resolucion_final;
                    }
                }
                registrarHistorial(
                    $pdo,
                    $id,
                    $_SESSION['id_usuario'],
                    $tecnico_final,
                    $e_anterior,
                    $estado,
                    $nota_limpia,
                    $resolucion_historial
                );
            }
            echo json_encode(['status' => 'success', 'msg' => 'Actualizado correctamente']);
        } catch (Exception $e) {
            error_log('actualizar_gestion historial: ' . $e->getMessage());
            echo json_encode(['status' => 'error', 'msg' => 'Incidencia actualizada, pero no se pudo registrar el historial.']);
        }
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'No se pudo actualizar']);
    }

} catch (PDOException $e) {
    error_log('actualizar_gestion: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'msg' => 'Error al actualizar la incidencia.']);
}

exit();
