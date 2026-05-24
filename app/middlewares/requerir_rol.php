<?php
/**
 * Middleware: requiere un rol concreto para endpoints JSON (API).
 *
 * Uso (al inicio de un endpoint en app/api/):
 *   require_once __DIR__ . '/../../middlewares/requerir_rol.php';
 *   requerir_rol('admin');                  // un solo rol
 *   requerir_rol(['admin','tecnico']);      // varios roles
 *
 * Comportamiento:
 *   - Si no hay sesion -> 403 + JSON con error
 *   - Si el rol no esta permitido -> 403 + JSON con error
 *   - Si todo OK, no hace nada (continua el endpoint)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function requerir_rol($rolEsperado) {
    if (!isset($_SESSION['id_usuario'], $_SESSION['rol'])) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'msg' => 'Acceso No Autorizado.']);
        exit();
    }

    $rolesPermitidos = is_array($rolEsperado) ? $rolEsperado : [$rolEsperado];

    if (!in_array($_SESSION['rol'], $rolesPermitidos, true)) {
        http_response_code(403);
        echo json_encode(['status' => 'error', 'msg' => 'Acceso No Autorizado.']);
        exit();
    }
}
