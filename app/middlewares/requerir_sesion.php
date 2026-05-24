<?php
/**
 * Middleware: requiere sesion activa para vistas protegidas (paginas HTML).
 *
 * Uso (al inicio de una vista):
 *   $rol_requerido = ['admin'];           // o varios: ['tecnico','admin']
 *   require_once __DIR__ . '/../../app/middlewares/requerir_sesion.php';
 *
 * Comportamiento:
 *   - Si no hay sesion -> redirige a login.php
 *   - Si el usuario es nuevo (isNuevo=1) -> obliga a cambiar contrasena
 *   - Si hay $rol_requerido y el rol no coincide -> redirige a login con error
 */

require_once __DIR__ . '/../soporte/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$paginaActual = basename($_SERVER['PHP_SELF']);

if (!isset($_SESSION['id_usuario'])) {
    header("Location: " . base_url('login.php'));
    exit();
}

// Logica para usuarios nuevos: deben cambiar contrasena obligatoriamente
if (isset($_SESSION['isNuevo']) && $_SESSION['isNuevo'] == 1) {
    if ($paginaActual !== 'cambiar_contrasena.php') {
        header("Location: " . base_url('vistas/auth/cambiar_contrasena.php'));
        exit();
    }
} else {
    // Verificacion de roles (solo si NO es nuevo y se requiere un rol)
    if (isset($rol_requerido) && !in_array($_SESSION['rol'], $rol_requerido, true)) {
        header("Location: " . base_url('login.php?error=acceso_denegado'));
        exit();
    }
}
