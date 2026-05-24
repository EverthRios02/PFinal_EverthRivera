<?php
/**
 * Helpers para que los endpoints JSON respondan de forma uniforme.
 *
 * Uso:
 *   require_once __DIR__ . '/../../middlewares/respuesta_json.php';
 *   responder_ok(['data' => $resultado]);
 *   responder_error('Mensaje de error', 500);
 */

header('Content-Type: application/json');

function responder_ok(array $payload = []): void {
    $payload = array_merge(['status' => 'success'], $payload);
    echo json_encode($payload);
    exit();
}

function responder_error(string $msg, int $codigoHttp = 400): void {
    http_response_code($codigoHttp);
    echo json_encode(['status' => 'error', 'msg' => $msg]);
    exit();
}
