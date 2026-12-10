<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página no encontrada - Nexus</title>
    <link rel="icon" href="icono.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header>
    <div class="container">
        <p class="logo" onclick="location.href='index.php'">NEXUS</p>
    </div>
</header>

<section class="hero" style="min-height: 100vh; margin-top: 0; display: flex; justify-content: center; align-items: center; background-image: linear-gradient(0deg, rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('uploads/fondo.jpg');">
    <div style="text-align: center; padding: 20px;">
        <h1 style="font-size: 8em; margin: 0; color: #9b59b6; text-shadow: 0 0 20px rgba(155, 89, 182, 0.5);">404</h1>
        <h2 style="color: white; margin-top: 0;">¡Te has perdido en el vacío!</h2>
        <p style="color: #ccc; font-size: 1.2em; max-width: 600px; margin: 20px auto;">
            La página que estás buscando no existe, ha sido movida o ha explotado en mil pedazos.
        </p>
        <div style="margin-top: 40px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap;">
            <button class="btn-primario" onclick="location.href='index.php'">🏠 Volver al Inicio</button>
            <button class="btn-outline" onclick="history.back()">⬅️ Volver Atrás</button>
        </div>
    </div>
</section>

<footer><div class="container"><p>&copy; Nexus 2026 - Club de Videojuegos</p></div></footer>
</body>
</html>