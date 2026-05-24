<?php
/**
 * Helpers para el formulario compartido de nueva incidencia.
 */

/**
 * Datos de contacto del usuario logueado para precargar el formulario.
 *
 * @param PDO $pdo
 * @return array{nombre:string, telefono:string}
 */
function obtenerContactoAvisoDesdeSesion(PDO $pdo): array
{
    $vacío = ['nombre' => '', 'telefono' => ''];
    if (empty($_SESSION['id_usuario'])) {
        return $vacío;
    }
    $st = $pdo->prepare('SELECT nombre, telefono FROM usuarios WHERE id = ? LIMIT 1');
    $st->execute([(int) $_SESSION['id_usuario']]);
    $fila = $st->fetch(PDO::FETCH_ASSOC);
    return $fila ?: $vacío;
}

/**
 * URL de redirección tras crear una incidencia según rol de sesión.
 *
 * @param string $codigo Código de seguimiento generado.
 * @return string
 */
function urlRedireccionTrasCrearIncidencia(string $codigo): string
{
    $qs = 'exito=1&codigo=' . urlencode($codigo) . '&tab=nueva';
    $rol = $_SESSION['rol'] ?? '';

    if ($rol === 'cliente_fijo') {
        return base_url('vistas/cliente/dashboard.php?' . $qs);
    }
    if ($rol === 'admin') {
        return base_url('vistas/admin/dashboard.php?' . $qs);
    }
    if ($rol === 'tecnico') {
        return base_url('vistas/tecnico/dashboard.php?' . $qs);
    }

    return base_url('vistas/publica/seguimiento.php?exito=1&codigo=' . urlencode($codigo));
}
