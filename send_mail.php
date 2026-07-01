<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

error_reporting(0);
header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Honeypot
    if (!empty($_POST['pot-field'])) {
        echo json_encode(['success' => false, 'message' => 'Spam detectado.']);
        exit;
    }

    // 2. Sanitización
    $nombre  = htmlspecialchars(strip_tags(trim($_POST["nombre"] ?? '')));
    $empresa = htmlspecialchars(strip_tags(trim($_POST["empresa"] ?? '')));
    $mensaje = htmlspecialchars(strip_tags(trim($_POST["mensaje"] ?? '')));
    $email   = filter_var(trim($_POST["email"] ?? ''), FILTER_SANITIZE_EMAIL);

    if (empty($nombre) || !filter_var($email, FILTER_VALIDATE_EMAIL) || empty($mensaje)) {
        echo json_encode(['success' => false, 'message' => 'Datos inválidos o incompletos.']);
        exit;
    }

	$mail = new PHPMailer(true);

// --- AGREGAR ESTO PARA SOLUCIONAR EL ERROR DE AUTENTICACIÓN ---
$mail->SMTPOptions = array(
    'ssl' => array(
        'verify_peer' => false,
        'verify_peer_name' => false,
        'allow_self_signed' => true
    )
);
// -----------------------------------------------------------

$mail->isSMTP();
// ... resto del código ...

    try {
        // Configuración del Servidor Google
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'hola@guiroav.com'; // Tu correo de Workspace
        $mail->Password   = 'ngjyyiwuqplmmvun'; // LA CONTRASEÑA DE APLICACIÓN
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Destinatarios
        $mail->setFrom('hola@guiroav.com', 'Web Guiro Audiovisual');
        $mail->addAddress('hola@guiroav.com'); // A donde llega el mail
        $mail->addReplyTo($email, $nombre);    // Para que al dar "Responder" le llegue al cliente

        // Contenido
        $mail->isHTML(false); 
        $mail->Subject = (!empty($empresa)) ? "Contacto Web - $empresa ($nombre)" : "Nuevo Contacto - $nombre";
        
        $body = "Nombre: $nombre\n";
        $body .= "Empresa: " . ($empresa ?: 'No especificada') . "\n";
        $body .= "Email: $email\n\n";
        $body .= "Mensaje:\n$mensaje\n";
        
        $mail->Body = $body;

        $mail->send();
        echo json_encode(['success' => true, 'message' => '¡Mensaje enviado con éxito!']);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => "Error al enviar: {$mail->ErrorInfo}"]);
    }
}
?>