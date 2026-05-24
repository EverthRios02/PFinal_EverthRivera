<?php
/**
 * Validaciones reutilizables (servidor).
 */

/**
 * @param string|null $email
 */
function emailValido($email): bool
{
    $email = trim((string) $email);
    return $email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Teléfono para WhatsApp: 9–15 dígitos (acepta +34, espacios, guiones).
 *
 * @param string|null $telefono
 */
function telefonoValido($telefono, bool $obligatorio = true): bool
{
    $telefono = trim((string) $telefono);
    if ($telefono === '') {
        return !$obligatorio;
    }
    $digitos = preg_replace('/\D/', '', $telefono);

    return strlen($digitos) >= 9 && strlen($digitos) <= 15;
}

/**
 * @param string|null $rol
 */
function rolUsuarioValido($rol): bool
{
    return in_array($rol, ['admin', 'tecnico', 'cliente_fijo'], true);
}

/**
 * @param string|null $estado
 */
function estadoIncidenciaValido($estado): bool
{
    return in_array($estado, ['pendiente', 'en_curso', 'finalizada'], true);
}

/**
 * @param string|null $prioridad
 */
function prioridadIncidenciaValido($prioridad): bool
{
    return in_array($prioridad, ['baja', 'media', 'alta'], true);
}

/**
 * Redirige al formulario de aviso con código de error.
 */
function redirigirAvisoConError(string $codigo): void
{
    require_once __DIR__ . '/config.php';
    $ref = $_SERVER['HTTP_REFERER'] ?? '';
    $base = base_url('vistas/publica/avisar.php');
    $destino = ($ref !== '' && str_contains($ref, 'PFinal_EverthRivera')) ? $ref : $base;
    $sep = str_contains($destino, '?') ? '&' : '?';
    header('Location: ' . $destino . $sep . 'error=' . urlencode($codigo));
    exit();
}
