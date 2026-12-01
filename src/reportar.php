<?php
require_once 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();
$id_reportado = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_reportado === 0 || $id_reportado === $_SESSION['usuario_id']) {
    header("Location: index.php?err=1&msg=" . urlencode('ID de usuario no válido para reportar.'));
    exit;
}

$stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE id = ?");
$stmt->execute([$id_reportado]);
$reportado = $stmt->fetch();

if (!$reportado) {
    header("Location: index.php?err=1&msg=" . urlencode('El usuario que intentas reportar no existe.'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportar a <?= e($reportado['nombre']) ?> - Nexus</title>
    <link rel="icon" href="icono.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="container">
        <p class="logo" onclick="location.href='index.php'">NEXUS</p>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="torneo.php">Torneos</a>
            <a href="clubs.php">Clubs</a>
            <a href="forums.php">Forums</a>
            <a href="servidores.php">Servidores</a>
            <a href="soporte.php">Soporte</a>
            <a href="actualizaciones.php">Actualizaciones</a>
            <?php if (isset($_SESSION['usuario_id'])): ?>
                <div class="user-menu">
                    <a>👤 <?= e($_SESSION['usuario_nombre']) ?> ▾</a>
                    <div class="dropdown-content">
                        <a href="perfil.php">👤 Mi Perfil</a>
                        <a href="ajustes.php">⚙️ Ajustes de cuenta</a>
                        <?php if (isset($_SESSION['usuario_nombre']) && $_SESSION['usuario_nombre'] === 'AlbertUltimate'): ?>
                            <a href="admin.php" style="color: #e74c3c !important; font-weight: bold;">👑 Panel de Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="logout-link">🚪 Cerrar Sesión</a>
                    </div>
                </div>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section class="hero" style="min-height: 20vh; background-image: linear-gradient(0deg, rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('uploads/fondo.jpg');">
    <h1>🚨 Reportar Usuario</h1>
</section>

<section class="container" style="padding: 40px 20px; max-width: 600px;">
    <div class="panel">
        <h2 style="margin-top: 0; color: #e74c3c;">Reportar a <?= e($reportado['nombre']) ?></h2>
        <p style="color: #aaa; font-size: 0.95em; margin-bottom: 20px;">
            Cuéntanos qué ha hecho este usuario para que podamos tomar medidas. El reporte llegará directamente a la administración de Nexus.
        </p>

        <form action="enviar_reporte.php" method="POST">
            <input type="hidden" name="usuario_reportado_id" value="<?= $id_reportado ?>">
            <input type="hidden" name="usuario_reportado_nombre" value="<?= e($reportado['nombre']) ?>">
            
            <div class="form-grupo">
                <label>Motivo del reporte *</label>
                <textarea name="motivo" rows="5" required placeholder="Ej: Lenguaje ofensivo, trampas en torneos, spam..."></textarea>
            </div>
            
            <div style="display: flex; gap: 10px;">
                <button type="button" class="btn-outline" style="flex: 1;" onclick="location.href='perfil.php?id=<?= $id_reportado ?>'">Cancelar</button>
                <button type="submit" class="btn-primario" style="flex: 1; background: #e74c3c;">Enviar Reporte</button>
            </div>
        </form>
    </div>
</section>

<footer><div class="container"><p>&copy; Nexus 2026 - Club de Videojuegos</p></div></footer>
</body>
</html>