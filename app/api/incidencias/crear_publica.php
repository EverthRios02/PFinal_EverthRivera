<?php
/**
 * POST /app/api/incidencias/crear_publica.php
 * Recibe el formulario publico de "Avisar incidencia" y crea el registro
 * + un log para el bot de WhatsApp. Redirige a seguimiento o panel según rol.
 * Si hay sesión activa, guarda usuario_id del usuario logueado.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../soporte/config.php';
require_once __DIR__ . '/../../soporte/aviso_incidencia.php';
require_once __DIR__ . '/../../soporte/validacion.php';
require_once __DIR__ . '/../../servicios/notificacion_servicio.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . base_url('vistas/publica/avisar.php'));
    exit();
}

$nombre    = trim((string) ($_POST['nombre'] ?? ''));
$telefono  = trim((string) ($_POST['telefono'] ?? ''));
$titulo    = trim((string) ($_POST['titulo'] ?? ''));
$ubicacion = trim((string) ($_POST['ubicacion'] ?? ''));
$desc      = trim((string) ($_POST['descripcion'] ?? ''));

$usuarioId = !empty($_SESSION['id_usuario']) ? (int) $_SESSION['id_usuario'] : null;
$usuarioLogueado = $usuarioId > 0;

if ($usuarioLogueado) {
    $stU = $pdo->prepare('SELECT nombre, telefono FROM usuarios WHERE id = ? LIMIT 1');
    $stU->execute([$usuarioId]);
    $u = $stU->fetch(PDO::FETCH_ASSOC);
    if ($u) {
        if ($nombre === '') {
            $nombre = (string) $u['nombre'];
        }
        if ($telefono === '' && !empty($u['telefono'])) {
            $telefono = (string) $u['telefono'];
        }
    }
}

if ($nombre === '' || $titulo === '' || $ubicacion === '' || $desc === '') {
    redirigirAvisoConError('campos_vacios');
}

if (!telefonoValido($telefono, true)) {
    redirigirAvisoConError('telefono_invalido');
}

$nombre    = htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8');
$telefono  = htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8');
$titulo    = htmlspecialchars($titulo, ENT_QUOTES, 'UTF-8');
$ubicacion = htmlspecialchars($ubicacion, ENT_QUOTES, 'UTF-8');
$desc      = htmlspecialchars($desc, ENT_QUOTES, 'UTF-8');

$codigo = 'INC-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 4));

try {
    $pdo->beginTransaction();

    $sql = "INSERT INTO incidencias
            (codigo_seguimiento, titulo, descripcion, ubicacion,
             nombre_contacto_publico, telefono_contacto_publico, usuario_id, estado)
            VALUES (:codigo, :titulo, :desc, :ubicacion, :nombre, :telef, :uid, 'pendiente')";
    $params = [
        ':codigo'    => $codigo,
        ':titulo'    => $titulo,
        ':desc'      => $desc,
        ':ubicacion' => $ubicacion,
        ':nombre'    => $nombre,
        ':telef'     => $telefono,
        ':uid'       => $usuarioLogueado ? $usuarioId : null,
    ];

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $id_de_la_nueva_incidencia = $pdo->lastInsertId();

    $mensaje_cliente = "Hola $nombre, hemos recibido tu aviso sobre *$titulo*. Tu codigo para seguimiento es: *$codigo*";

    $mensaje_grupo =
            "🚨 *NUEVA INCIDENCIA: $codigo*\n" .
            "📍 *Ubicación:* $ubicacion\n" .
            "🔧 *Título:* $titulo\n" .
            "📝 *Desc:* $desc\n" .
            "👤 *Contacto:* $nombre / ($telefono)";

    $pdo->commit();

    NotificacionServicio::insertNotificacion($pdo, $id_de_la_nueva_incidencia, $mensaje_cliente, 'cliente');
    NotificacionServicio::insertNotificacion($pdo, $id_de_la_nueva_incidencia, $mensaje_grupo, 'grupo');

    header('Location: ' . urlRedireccionTrasCrearIncidencia($codigo));
    exit();

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('crear_publica: ' . $e->getMessage());
    redirigirAvisoConError('guardar');
}
