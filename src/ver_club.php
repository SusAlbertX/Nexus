<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();
$pdo->exec("SET NAMES utf8mb4");
$mi_id = $_SESSION['usuario_id'];

$club_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT c.*, u.nombre AS lider_nombre FROM clubs c JOIN usuarios u ON c.lider_id = u.id WHERE c.id = ?");
$stmt->execute([$club_id]);
$club = $stmt->fetch();

if (!$club) {
    header("Location: clubs.php?err=1&msg=" . urlencode('El club no existe.'));
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM miembros_club WHERE club_id = ? AND usuario_id = ?");
$stmt->execute([$club_id, $mi_id]);
$soy_miembro = $stmt->fetch() ? true : false;

if ($club['es_privado'] && !$soy_miembro && $club['lider_id'] != $mi_id) {
    header("Location: clubs.php?err=1&msg=" . urlencode('Este club es privado. Solo los miembros pueden ver su interior.'));
    exit;
}
