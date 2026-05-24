<?php
/**
 * POST /app/api/usuarios/crear.php
 * Crea un usuario con contrasena temporal y le envia email de bienvenida.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../soporte/validacion.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';
require_once __DIR__ . '/../../servicios/notificacion_servicio.php';

header('Content-Type: application/json');
requerir_rol('admin');

$nombre   = trim((string) ($_POST['nombre'] ?? ''));
$email    = trim((string) ($_POST['email'] ?? ''));
$telefono = trim((string) ($_POST['telefono'] ?? ''));
$rol      = trim((string) ($_POST['rol'] ?? ''));

if ($nombre === '' || $email === '' || $rol === '') {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'Nombre, correo y rol son obligatorios.']);
    exit();
}

if (!emailValido($email)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'El correo electrónico no es válido.']);
    exit();
}

if ($telefono !== '' && !telefonoValido($telefono, false)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'El teléfono no tiene un formato válido (mínimo 9 dígitos).']);
    exit();
}

if (!rolUsuarioValido($rol)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => 'Rol no permitido.']);
    exit();
}

$passRandom = bin2hex(random_bytes(4));
$pass = password_hash($passRandom, PASSWORD_DEFAULT);

try {
    $sql = "INSERT INTO usuarios (nombre, email, pass, telefono, rol, activo, isNuevo)
            VALUES (?, ?, ?, ?, ?, 1, 1)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $email, $pass, $telefono !== '' ? $telefono : null, $rol]);

    enviarEmail($email, $nombre, $passRandom);

    echo json_encode([
        'status' => 'success',
        'msg'    => 'Usuario creado correctamente. Se ha enviado la contraseña temporal por correo.',
    ]);
} catch (PDOException $e) {
    error_log('usuarios/crear: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => 'No se pudo crear el usuario. Comprueba que el email no esté registrado.']);
}
