<?php
/**
 * POST /app/api/auth/login.php
 * Procesa el formulario de login y redirige al dashboard correspondiente.
 */

require_once __DIR__ . '/../../soporte/db.php';
require_once __DIR__ . '/../../soporte/config.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identificador = trim((string) ($_POST['nombre'] ?? ''));
    $pass = trim((string) ($_POST['pass'] ?? ''));

    if ($identificador === '' || $pass === '') {
        header('Location: ' . base_url('login.php?error=vacio'));
        exit();
    }

    $sql = "SELECT id, nombre, email, rol, pass, isNuevo
            FROM usuarios
            WHERE nombre = ? OR email = ?
            LIMIT 1";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$identificador, $identificador]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($resultado) {
        if (password_verify($pass, $resultado['pass'])) {
            session_regenerate_id(true);

            $_SESSION['id_usuario'] = $resultado['id'];
            $_SESSION['nombre']     = $resultado['nombre'];
            $_SESSION['email']      = $resultado['email'];
            $_SESSION['rol']        = $resultado['rol'];
            $_SESSION['isNuevo']    = (int)$resultado['isNuevo'];

            // Si es nuevo: obligado a cambiar contrasena
            if ($_SESSION['isNuevo'] === 1) {
                header("Location: " . base_url('vistas/auth/cambiar_contrasena.php'));
                exit();
            }

            switch ($resultado['rol']) {
                case 'admin':
                    header("Location: " . base_url('vistas/admin/dashboard.php'));
                    break;
                case 'tecnico':
                    header("Location: " . base_url('vistas/tecnico/dashboard.php'));
                    break;
                case 'cliente_fijo':
                    header("Location: " . base_url('vistas/cliente/dashboard.php'));
                    break;
                default:
                    header("Location: " . base_url('login.php'));
                    break;
            }
            exit();
        } else {
            header("Location: " . base_url('login.php?error=credenciales'));
            exit();
        }
    } else {
        header("Location: " . base_url('login.php?error=noexiste'));
        exit();
    }
}
