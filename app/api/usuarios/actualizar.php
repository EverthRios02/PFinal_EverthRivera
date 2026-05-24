<?php
/**
 * POST /app/api/usuarios/actualizar.php
 * Soporta dos casos:
 *   A) Cambio de contraseña (alta nueva): solo requiere pass_actual + nueva_pass.
 *   B) Edicion completa por parte del admin (nombre/email/telefono/rol/pass).
 *
 * Acepta body JSON o $_POST.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../soporte/validacion.php';

header('Content-Type: application/json');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_usuario'], $_SESSION['rol'])) {
    http_response_code(403);
    echo json_encode(['status' => 'error', 'msg' => 'Debes iniciar sesión.']);
    exit();
}

/**
 * @param string $passActual
 * @param string $passNueva
 * @param int|string $id
 */
function verificarYHashearNuevaPass(PDO $pdo, $passActual, $passNueva, $id): string
{
    if ($passActual === '') {
        throw new Exception('Debes indicar la contraseña actual para cambiarla.');
    }
    if ($passNueva === '') {
        throw new Exception('Debes indicar la nueva contraseña.');
    }
    if (strlen($passNueva) < 6) {
        throw new Exception('La nueva contraseña debe tener al menos 6 caracteres.');
    }
    if ($passActual === $passNueva) {
        throw new Exception('La nueva contraseña debe ser distinta de la actual.');
    }

    $stmtCheck = $pdo->prepare('SELECT pass FROM usuarios WHERE id = ?');
    $stmtCheck->execute([$id]);
    $userBD = $stmtCheck->fetch();

    if (!$userBD || !password_verify($passActual, $userBD['pass'])) {
        throw new Exception('La contraseña actual es incorrecta.');
    }

    return password_hash($passNueva, PASSWORD_BCRYPT);
}

/**
 * Admin restablece la contraseña de otro usuario (sin pedir la clave actual de ese usuario).
 */
function hashearPassResetAdmin(string $passNueva): string
{
    if ($passNueva === '') {
        throw new Exception('Debes indicar la nueva contraseña.');
    }
    if (strlen($passNueva) < 6) {
        throw new Exception('La nueva contraseña debe tener al menos 6 caracteres.');
    }
    return password_hash($passNueva, PASSWORD_BCRYPT);
}

/**
 * @param bool $adminResetOtro true si un admin cambia la clave de otro usuario
 */
function resolverHashNuevaPass(PDO $pdo, string $passActual, string $passNueva, $id, bool $adminResetOtro): string
{
    if ($adminResetOtro) {
        return hashearPassResetAdmin($passNueva);
    }
    return verificarYHashearNuevaPass($pdo, $passActual, $passNueva, $id);
}

try {
    $json = file_get_contents('php://input');
    $datos = json_decode($json, true);
    if (!$datos) {
        $datos = $_POST;
    }

    if (!$datos) {
        throw new Exception('No se recibieron datos validos');
    }

    $id = (!empty($datos['id'])) ? $datos['id'] : ($_SESSION['id_usuario'] ?? null);

    if ($_SESSION['rol'] !== 'admin' && (int) $id !== (int) $_SESSION['id_usuario']) {
        throw new Exception('Acceso No Autorizado.');
    }

    $passActual = trim((string) ($datos['pass_actual'] ?? ''));
    $passNueva  = trim((string) ($datos['nueva_pass'] ?? $datos['pass'] ?? ''));

    $esAdminResetOtro = ($_SESSION['rol'] === 'admin'
        && (int) $id !== (int) ($_SESSION['id_usuario'] ?? 0));

    $tieneDatosPerfil = isset($datos['nombre']) || isset($datos['email']) || isset($datos['telefono']) || isset($datos['rol']);
    $esSoloCambioContrasena = !$tieneDatosPerfil;

    if ($esSoloCambioContrasena) {
        $passHash = resolverHashNuevaPass($pdo, $passActual, $passNueva, $id, $esAdminResetOtro);
        $sql = 'UPDATE usuarios SET pass = ?, isNuevo = 0 WHERE id = ?';
        $params = [$passHash, $id];
    } else {
        $nombre = trim((string) ($datos['nombre'] ?? $_SESSION['nombre'] ?? ''));
        $email = trim((string) ($datos['email'] ?? $_SESSION['email'] ?? ''));
        $telefono = trim((string) ($datos['telefono'] ?? $_SESSION['telefono'] ?? ''));

        if ($nombre === '') {
            throw new Exception('El nombre es obligatorio.');
        }
        if (!emailValido($email)) {
            throw new Exception('El correo electrónico no es válido.');
        }
        if ($telefono !== '' && !telefonoValido($telefono, false)) {
            throw new Exception('El teléfono no tiene un formato válido (mínimo 9 dígitos).');
        }
        if ((int) $id === (int) ($_SESSION['id_usuario'] ?? 0)) {
            $rol = $_SESSION['rol'];
        } else {
            $rol = trim((string) ($datos['rol'] ?? ''));
            if (($_SESSION['rol'] ?? '') !== 'admin') {
                throw new Exception('No puedes cambiar el rol de otro usuario.');
            }
            if (!rolUsuarioValido($rol)) {
                throw new Exception('Rol no permitido.');
            }
        }

        if ($passNueva !== '') {
            $passHash = resolverHashNuevaPass($pdo, $passActual, $passNueva, $id, $esAdminResetOtro);
            $sql = 'UPDATE usuarios SET nombre=?, email=?, telefono=?, rol=?, pass=?, isNuevo=0 WHERE id=?';
            $params = [$nombre, $email, $telefono, $rol, $passHash, $id];
        } else {
            $sql = 'UPDATE usuarios SET nombre=?, email=?, telefono=?, rol=? WHERE id=?';
            $params = [$nombre, $email, $telefono, $rol, $id];
        }
    }

    $stmt = $pdo->prepare($sql);
    $resultado = $stmt->execute($params);

    if ($resultado) {
        if ($id == $_SESSION['id_usuario']) {
            $_SESSION['isNuevo'] = 0;
            if ($tieneDatosPerfil) {
                $_SESSION['nombre'] = $nombre;
                $_SESSION['email'] = $email;
                $_SESSION['telefono'] = $telefono;
            }
        }
        echo json_encode(['status' => 'success', 'msg' => 'Actualizado correctamente.']);
    }

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
