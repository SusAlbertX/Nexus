<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cambios - Nexus</title>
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
            <a href="actualizaciones.php" class="activo">Actualizaciones</a>
            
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
            <?php else: ?>
                <a href="login.php" style="margin-left: 15px;">Acceso</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section class="hero" style="min-height: 30vh; background-image: linear-gradient(0deg, rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('uploads/fondo.jpg');">
    <h1>📜 Registro de Cambios</h1>
    <p>Descubre todas las novedades y mejoras que llegan a Nexus.</p>
</section>

<section class="container" style="padding: 40px 20px; max-width: 800px;">
    
    <div style="position: relative; border-left: 2px solid #333; padding-left: 30px; margin-left: 20px;">
        
        <div style="position: relative; margin-bottom: 50px;">
            <div style="position: absolute; left: -41px; top: 0; width: 20px; height: 20px; background: #333; border-radius: 50%; border: 4px solid #121212;"></div>
            
            <div class="panel" style="margin: 0; opacity: 0.6; border: 1px dashed #555;">
                <span style="color: #3498db; font-weight: bold; font-size: 0.9em;">Próximamente</span>
                <h2 style="margin-top: 5px; color: white;">🌐 Nexus Forums (v2.0)</h2>
                <p style="color: #aaa; margin-bottom: 20px;">El foro oficial de Nexus. Un espacio global donde toda la comunidad podrá debatir, buscar equipo y compartir noticias.</p>
                
                <ul style="color: #ccc; line-height: 1.8; font-size: 0.95em; padding-left: 20px;">
                    <li><strong style="color: #3498db;">📌 Creación de Hilos:</strong> Publica temas con texto e imágenes (estilo Reddit).</li>
                    <li><strong style="color: #3498db;">💬 Comentarios:</strong> Responde a los hilos y cita a otros usuarios.</li>
                    <li><strong style="color: #3498db;">🔥 Categorías:</strong> Debates generales, buscar equipo, soporte técnico y más.</li>
                    <li><strong style="color: #3498db;">🛡️ Moderación:</strong> El admin y los OPs podrán borrar/cerrar hilos y comentarios.</li>
                </ul>
            </div>
        </div>

        <div style="position: relative; margin-bottom: 50px;">
            <div style="position: absolute; left: -41px; top: 0; width: 20px; height: 20px; background: #333; border-radius: 50%; border: 4px solid #121212;"></div>
            
            <div class="panel" style="margin: 0; opacity: 0.8; border: 1px dashed #555;">
                <span style="color: #f39c12; font-weight: bold; font-size: 0.9em;">Próximamente</span>
                <h2 style="margin-top: 5px; color: white;">💬 Chat de Clubs (v1.5)</h2>
                <p style="color: #aaa; margin-bottom: 20px;">El muro de mensajes privado para cada club.</p>
                
                <ul style="color: #ccc; line-height: 1.8; font-size: 0.95em; padding-left: 20px;">
                    <li><strong style="color: #f39c12;">📝 Muro de mensajes:</strong> Un chat privado para cada club con soporte para imágenes (PNG/JPG).</li>
                    <li><strong style="color: #f39c12;">🗑️ Moderación:</strong> Los líderes podrán borrar cualquier mensaje; los miembros solo los suyos.</li>
                </ul>
            </div>
        </div>

        <div style="position: relative; margin-bottom: 50px;">
            <div style="position: absolute; left: -41px; top: 0; width: 20px; height: 20px; background: #9b59b6; border-radius: 50%; border: 4px solid #121212; box-shadow: 0 0 10px rgba(155, 89, 182, 0.5);"></div>
            
            <div class="panel" style="margin: 0;">
                <span style="color: #2ecc71; font-weight: bold; font-size: 0.9em;">Diciembre 2026</span>
                <h2 style="margin-top: 5px; color: white;">🚀 Actualización de Calidad de Vida y Comunidad (v1.2)</h2>
                <p style="color: #aaa; margin-bottom: 20px;">Una actualización centrada en mejorar la experiencia de los jugadores y dar más poder a los clubs.</p>
                
                <ul style="color: #ccc; line-height: 1.8; font-size: 0.95em; padding-left: 20px;">
                    <li><strong style="color: #9b59b6;">📊 Club Polls (Encuestas):</strong> Los líderes pueden crear encuestas nativas de hasta 4 opciones para decidir estrategias con su equipo.</li>
                    <li><strong style="color: #9b59b6;">🤝 Rol de Co-líder:</strong> El líder puede nombrar a un ayudante para que gestione solicitudes y expulse miembros.</li>
                    <li><strong style="color: #9b59b6;">🎨 Avatares por defecto:</strong> Los usuarios sin foto de perfil ahora lucen sus iniciales en un círculo de color.</li>
                    <li><strong style="color: #9b59b6;">👁️ Mostrar contraseña:</strong> Añadido el icono del ojito para ver la contraseña en el login y ajustes.</li>
                    <li><strong style="color: #9b59b6;">🏆 Torneos Finalizados:</strong> Los torneos que empezaron hace más de 1 hora se archivan automáticamente en una pestaña de "Finalizados".</li>
                    <li><strong style="color: #9b59b6;">🚨 Sistema de Reportes:</strong> Cualquier usuario puede reportar a otro desde su perfil. El aviso llega directamente al correo de la administración.</li>
                    <li><strong style="color: #9b59b6;">🛡️ Expulsión instantánea:</strong> Si baneas a un usuario, se le cerrará la sesión automáticamente en su siguiente clic.</li>
                </ul>
            </div>
        </div>

        <div style="position: relative; margin-bottom: 50px;">
            <div style="position: absolute; left: -41px; top: 0; width: 20px; height: 20px; background: #2ecc71; border-radius: 50%; border: 4px solid #121212;"></div>
            
            <div class="panel" style="margin: 0;">
                <span style="color: #2ecc71; font-weight: bold; font-size: 0.9em;">Noviembre 2026</span>
                <h2 style="margin-top: 5px; color: white;">🌟 Nexus: Lanzamiento Oficial (v1.0)</h2>
                <p style="color: #aaa; margin-bottom: 20px;">¡Bienvenidos al futuro de los eSports! Estamos orgullosos de presentar la primera versión de Nexus Gaming Club.</p>
                
                <ul style="color: #ccc; line-height: 1.8; font-size: 0.95em; padding-left: 20px;">
                    <li><strong style="color: #2ecc71;">⚙️ Sistema de Usuarios:</strong> Registro, inicio de sesión seguro, recuperación de contraseña por correo y perfiles personalizados.</li>
                    <li><strong style="color: #2ecc71;">🛡️ Gestión de Clubs:</strong> Crea tu propio equipo, hazlo público o privado, invita a tus amigos y gestiona a tus miembros.</li>
                    <li><strong style="color: #2ecc71;">🏆 Torneos Competitivos:</strong> Inscríbete individualmente o apunta a todo tu club en los torneos de Fortnite, CS2, Call of Duty y Rocket League.</li>
                    <li><strong style="color: #2ecc71;">👑 Panel de Administración:</strong> Centro de control total para crear torneos, banear usuarios y enviar correos masivos.</li>
                </ul>
            </div>
        </div>

    </div>

</section>

<footer>
    <div class="container"><p>&copy; Nexus 2026 - Club de Videojuegos</p></div>
</footer>

</body>
</html>