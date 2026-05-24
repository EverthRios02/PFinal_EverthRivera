<?php
/**
 * GET /app/api/usuarios/obtener_uno.php?id=...
 * Devuelve los datos de un usuario para el modal de edicion.
 */

require_once __DIR__ . '/../../soporte/db.php';

header('Content-Type: application/json');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

try {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        throw new Exception("ID no proporcionado");
    }

    if (!isset($_SESSION['id_usuario'])) {
        throw new Exception('Acceso no autorizado.');
    }
    if (($_SESSION['rol'] ?? '') !== 'admin' && (int) $id !== (int) $_SESSION['id_usuario']) {
        throw new Exception('Acceso no autorizado.');
    }

    $stmt = $pdo->prepare("SELECT id, nombre, email, telefono, rol FROM usuarios WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        throw new Exception("Usuario no encontrado.");
    }

    echo json_encode($usuario);
} catch (\Throwable $th) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'msg' => $th->getMessage()]);
}
