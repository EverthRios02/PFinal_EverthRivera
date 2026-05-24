<?php
/**
 * GET /app/api/usuarios/borrar.php?id=...
 * Deshabilita (soft delete) un usuario.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../middlewares/requerir_rol.php';

header('Content-Type: application/json');
requerir_rol('admin');

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'msg' => 'ID de usuario no válido']);
    exit();
}

if ($id === (int) ($_SESSION['id_usuario'] ?? 0)) {
    echo json_encode(['status' => 'error', 'msg' => 'No puedes deshabilitar tu propia cuenta']);
    exit();
}

try {
    $stmt = $pdo->prepare('UPDATE usuarios SET activo = 0 WHERE id = ? AND activo = 1');
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['status' => 'ok', 'msg' => 'Usuario deshabilitado']);
    } else {
        echo json_encode(['status' => 'error', 'msg' => 'No se encontró el usuario o ya está inactivo']);
    }
} catch (PDOException $e) {
    error_log('usuarios/borrar: ' . $e->getMessage());
    echo json_encode(['status' => 'error', 'msg' => 'No se pudo deshabilitar el usuario']);
}
