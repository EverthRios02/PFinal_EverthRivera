<?php
/**
 * GET /app/api/usuarios/reactivar.php?id=...
 * Vuelve a marcar activo = 1 un usuario deshabilitado (solo administradores).
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';

header('Content-Type: application/json');
requerir_rol('admin');

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(['status' => 'error', 'msg' => 'ID de usuario no proporcionado']);
    exit();
}

try {
    $stmt = $pdo->prepare('UPDATE usuarios SET activo = 1 WHERE id = ? AND activo = 0');
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'ok', 'msg' => 'Usuario reactivado correctamente']);
    } else {
        $check = $pdo->prepare('SELECT activo FROM usuarios WHERE id = ? LIMIT 1');
        $check->execute([$id]);
        $fila = $check->fetch(PDO::FETCH_ASSOC);
        if (!$fila) {
            echo json_encode(['status' => 'error', 'msg' => 'Usuario no encontrado']);
        } else {
            echo json_encode(['status' => 'error', 'msg' => 'El usuario ya estaba activo']);
        }
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'msg' => $e->getMessage()]);
}
