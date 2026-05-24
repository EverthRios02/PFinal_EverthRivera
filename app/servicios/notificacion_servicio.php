<?php
/**
 * Servicio de notificaciones: envio de emails de bienvenida y similares.
 * Usa PHPMailer (vendor/phpmailer).
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once __DIR__ . '/../soporte/config.php';
require_once __DIR__ . '/../../vendor/phpmailer/Exception.php';
require_once __DIR__ . '/../../vendor/phpmailer/PHPMailer.php';
require_once __DIR__ . '/../../vendor/phpmailer/SMTP.php';

/**
 * Envia un email con los datos de acceso al usuario recien creado.
 */
function enviarEmail($email, $nombre, $passwordPlana) {
    $mail = new PHPMailer(true);
    try {
        $origenMail = 'gestionincidenciassoporte@gmail.com';

        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $origenMail;
        $mail->Password   = PASS_MAIL;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom($origenMail, 'Gestion Incidencias - Soporte');
        $mail->addAddress($email, $nombre);

        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = 'Bienvenido - Acceso al Sistema de Incidencias';

        $mail->Body = "
            <div style='background-color: #f4f7f6; padding: 40px 0; font-family: Helvetica, Arial, sans-serif;'>
                <div style='max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);'>
                    <div style='background-color: #007bff; padding: 20px; text-align: center;'>
                        <h1 style='color: #ffffff; margin: 0; font-size: 24px;'>Gestión de Incidencias</h1>
                    </div>
                    <div style='padding: 30px; line-height: 1.6; color: #333333;'>
                        <h2 style='color: #007bff;'>¡Hola, $nombre!</h2>
                        <p>Se ha generado una cuenta para ti en nuestra plataforma. Para acceder, puedes utilizar cualquiera de los siguientes identificadores:</p>
                        <div style='background-color: #f8f9fa; border-left: 4px solid #007bff; padding: 15px; margin: 20px 0;'>
                            <p style='margin: 5px 0;'><strong>Opción 1 (Nombre):</strong> <span style='color: #007bff;'>$nombre</span></p>
                            <p style='margin: 5px 0;'><strong>Opción 2 (Email):</strong> <span style='color: #007bff;'>$email</span></p>
                            <p style='margin: 5px 0; border-top: 1px solid #ddd; padding-top: 10px;'><strong>Contraseña Temporal:</strong> <span style='color: #d9534f; font-weight: bold;'>$passwordPlana</span></p>
                        </div>
                        <p style='text-align: center; margin-top: 30px;'>
                            <a href='" . base_url('login.php') . "' style='background-color: #007bff; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;'>Acceder al Sistema</a>
                        </p>
                        <p style='font-size: 13px; color: #666666; margin-top: 30px; border-top: 1px solid #eeeeee; padding-top: 20px;'>
                            ⚠️ <strong>Importante:</strong> Al ser la primera vez que accedes, el sistema te obligará a cambiar esta contraseña por una de tu elección.
                        </p>
                    </div>
                    <div style='background-color: #f8f9fa; padding: 15px; text-align: center; font-size: 12px; color: #999999;'>
                        Este es un correo automático, por favor no respondas a este mensaje.<br>
                        © " . date('Y') . " Sistema de Gestión de Incidencias.
                    </div>
                </div>
            </div>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Error de PHPMailer: " . $mail->ErrorInfo);
        return false;
    }
}
/**
 *Clase que envia una notificacion al cliente via whatsapp si el usuario lo indica desde el modal de gestion.
 */
class NotificacionServicio {
    //Funcion static que hace un insert en wl para que el bot lea la bbdd y envie este mensaje al cliente
    public static function insertNotificacion($pdo, $id_incidencia, $mensaje, $destino){
        require_once __DIR__ . '/../soporte/validacion.php';

        $stmt = $pdo->prepare("SELECT telefono_contacto_publico FROM incidencias WHERE id = ? LIMIT 1");
        $stmt->execute([$id_incidencia]);
        $incidencia = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$incidencia) {
            return false;
        }

        $telefonoCliente = trim((string) ($incidencia['telefono_contacto_publico'] ?? ''));
        $telFormateado = preg_replace('/\D/', '', $telefonoCliente);

        if ($destino === 'cliente') {
            if ($telFormateado === '' || !telefonoValido($telFormateado, true)) {
                return false;
            }
            $telefonoDestino = $telFormateado;
        } else {
            // Grupo: el bot no usa el teléfono; permitimos encolar aunque falte en la incidencia
            $telefonoDestino = $telFormateado !== '' ? $telFormateado : 'grupo';
        }

        $sql = "INSERT INTO whatsapp_logs (incidencias_id, telefono_destino, mensaje, destino, estado_envio) VALUES (?, ?, ?, ?, 'pendiente')";

        $stmtInsert = $pdo->prepare($sql);
        return $stmtInsert->execute([$id_incidencia, $telefonoDestino ,$mensaje, $destino]);
    }
}
