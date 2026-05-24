<?php
/**
 * GET /app/api/usuarios/mi_perfil.php
 * Devuelve los datos del usuario en sesión (panel Mi cuenta).
 */

require_once __DIR__ . '/../../soporte/db.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    if (empty($_SESSION['id_usuario'])) {
        throw new Exception('Acceso no autorizado.');
    }

    $stmt = $pdo->prepare(
        'SELECT id, nombre, email, telefono, rol FROM usuarios WHERE id = ? AND activo = 1 LIMIT 1'
    );
    $stmt->execute([(int) $_SESSION['id_usuario']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        throw new Exception('Usuario no encontrado.');
    }

    echo json_encode([
        'status' => 'success',
        'data' => $usuario,
    ], JSON_UNESCAPED_UNICODE);
} catch (\Throwable $th) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => $th->getMessage()]);
}
