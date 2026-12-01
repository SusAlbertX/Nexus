<?php
require_once 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$reportado_id = (int)($_POST['usuario_reportado_id'] ?? 0);
$reportado_nombre = trim($_POST['usuario_reportado_nombre'] ?? '');
$motivo = trim($_POST['motivo'] ?? '');

if ($reportado_id === 0 || $motivo === '') {
    header("Location: index.php?err=1&msg=" . urlencode('Faltan datos para enviar el reporte.'));
    exit;
}

$pdo = getPDO();
$stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION['usuario_id']]);
$reportero = $stmt->fetch();

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'nexusgamingclubsupport@gmail.com'; 
    $mail->Password   = 'TU_CONTRASEÑA_DE_16_LETRAS'; 
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('nexusgamingclubsupport@gmail.com', 'Reportes Nexus');
    $mail->addAddress('nexusgamingclubsupport@gmail.com', 'Admin Nexus');

    $mail->isHTML(true);
    $mail->Subject = "🚨 NUEVO REPORTE: " . $reportado_nombre;
    $mail->Body    = "
        <h2>Alerta de Reporte</h2>
        <p><strong>Usuario Reportado:</strong> {$reportado_nombre} (ID: {$reportado_id})</p>
        <p><strong>Reportado por:</strong> " . ($reportero ? $reportero['nombre'] : 'Desconocido') . " (ID: {$_SESSION['usuario_id']})</p>
        <p><strong>Motivo del reporte:</strong></p>
        <div style='background: #f4f4f4; padding: 15px; border-left: 4px solid #e74c3c;'>
            " . nl2br(htmlspecialchars($motivo)) . "
        </div>
        <br>
        <p><a href='https://nexusgamingclub.byethost7.com/perfil.php?id={$reportado_id}' style='background: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Ver Perfil del Reportado</a></p>
    ";

    $mail->send();
    header("Location: perfil.php?id=$reportado_id&msg=" . urlencode('Reporte enviado. El administrador lo revisará.'));
    exit;

} catch (Exception $e) {
    header("Location: perfil.php?id=$reportado_id&err=1&msg=" . urlencode('Error al enviar el reporte. Inténtalo más tarde.'));
    exit;
}