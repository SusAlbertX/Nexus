<?php
require_once 'config.php';
require_once 'datos.php';

$juegos  = datos_juegos();
$filtro  = $_GET['juego'] ?? 'todos';
$mis_torneos = isset($_GET['mis_torneos']) ? true : false;

$pdo = getPDO();

$query_activos = "SELECT t.*, 
    (SELECT COUNT(*) FROM inscripciones_torneo i WHERE i.torneo_id = t.id) AS inscritos 
    FROM torneos t 
    WHERE t.fecha_inicio > NOW() - INTERVAL 1 HOUR";

$query_finalizados = "SELECT t.*, 
    (SELECT COUNT(*) FROM inscripciones_torneo i WHERE i.torneo_id = t.id) AS inscritos 
    FROM torneos t 
    WHERE t.fecha_inicio <= NOW() - INTERVAL 1 HOUR";

if ($filtro !== 'todos') {
    $query_activos .= " AND t.juego = :juego";
    $query_finalizados .= " AND t.juego = :juego";
}

$query_activos .= " ORDER BY t.fecha_inicio ASC";
$query_finalizados .= " ORDER BY t.fecha_inicio DESC";

$stmt_act = $pdo->prepare($query_activos);
$stmt_fin = $pdo->prepare($query_finalizados);

if ($filtro !== 'todos') {
    $stmt_act->execute(['juego' => $filtro]);
    $stmt_fin->execute(['juego' => $filtro]);
} else {
    $stmt_act->execute();
    $stmt_fin->execute();
}

$torneos_activos = $stmt_act->fetchAll();
$torneos_finalizados = $stmt_fin->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneos - Nexus</title>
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
            <a href="torneo.php" class="activo">Torneos</a>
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

<section class="hero" style="min-height: 30vh;">
    <h1>🏆 Torneos Nexus</h1>
    <p>Inscríbete en cualquiera de nuestros torneos activos y demuestra tu nivel.</p>
</section>

<section class="container" style="padding: 20px;">
    <div class="filtros">
        <a href="torneo.php?juego=todos" class="filtro-btn <?= $filtro === 'todos' ? 'activo' : '' ?>">Todos</a>
        <?php foreach ($juegos as $j): ?>
            <a href="torneo.php?juego=<?= e($j['slug']) ?>" class="filtro-btn <?= $filtro === $j['slug'] ? 'activo' : '' ?>"><?= e($j['nombre']) ?></a>
        <?php endforeach; ?>
        
        <?php if (isset($_SESSION['usuario_id'])): ?>
            <a href="torneo.php?mis_torneos=1" class="filtro-btn <?= $mis_torneos ? 'activo' : '' ?>" style="border-color: #2ecc71; color: #2ecc71; margin-left: auto;">
                🎯 Mis Torneos
            </a>
        <?php endif; ?>
    </div>

    <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 30px;">
        <button id="btn-activos" onclick="mostrarPestana('activos')" style="padding: 10px 30px; border-radius: 20px; border: none; cursor: pointer; font-weight: bold; background: #2ecc71; color: white;">🏆 Activos</button>
        <button id="btn-finalizados" onclick="mostrarPestana('finalizados')" style="padding: 10px 30px; border-radius: 20px; border: none; cursor: pointer; font-weight: bold; background: #333; color: #aaa;">📜 Finalizados</button>
    </div>

    <div id="contenedor-activos" class="grid-torneos" style="display: grid;">
        <?php if (empty($torneos_activos)): ?>
            <p style="grid-column:1/-1; text-align:center; color:#888;">No hay torneos activos en esta categoría.</p>
        <?php else: ?>
            <?php foreach ($torneos_activos as $t): ?>
            <div class="torneo-card">
                <img class="torneo-imagen" src="<?= $t['imagen'] ? e($t['imagen']) : 'uploads/fondo.jpg' ?>" alt="<?= e($t['titulo']) ?>">
                <div class="torneo-contenido">
                    <span class="categoria cat-<?= e($t['juego']) ?>"><?= strtoupper(e($t['juego'])) ?></span>
                    <h3 class="torneo-titulo"><?= e($t['titulo']) ?></h3>
                    <div class="torneo-precio">🏆 <?= e($t['premio']) ?></div>
                    <div class="torneo-stats">
                        <div class="stat-item">
                            <div class="stat-numero"><?= $t['inscritos'] ?>/<?= $t['max_jugadores'] ?></div>
                            <div class="stat-label">Jugadores</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-numero" style="font-size:0.9em;"><?= date('d/m', strtotime($t['fecha_inicio'])) ?></div>
                            <div class="stat-label">Fecha</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-numero" style="font-size:0.8em;"><?= e($t['juego']) ?></div>
                            <div class="stat-label">Formato</div>
                        </div>
                    </div>
                    <div class="torneo-acciones">
                        <button class="btn-outline" onclick="location.href='detalle_torneo.php?id=<?= $t['id'] ?>'">Detalles</button>
                        <button onclick="location.href='detalle_torneo.php?id=<?= $t['id'] ?>#inscribirse'">Inscribirse</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div id="contenedor-finalizados" class="grid-torneos" style="display: none;">
        <?php if (empty($torneos_finalizados)): ?>
            <p style="grid-column:1/-1; text-align:center; color:#888;">No hay torneos finalizados en esta categoría.</p>
        <?php else: ?>
            <?php foreach ($torneos_finalizados as $t): ?>
            <div class="torneo-card" style="opacity: 0.8;">
                <img class="torneo-imagen" src="<?= $t['imagen'] ? e($t['imagen']) : 'uploads/fondo.jpg' ?>" alt="<?= e($t['titulo']) ?>">
                <div class="torneo-contenido">
                    <span class="categoria cat-<?= e($t['juego']) ?>"><?= strtoupper(e($t['juego'])) ?></span>
                    <h3 class="torneo-titulo"><?= e($t['titulo']) ?></h3>
                    <div class="torneo-precio">🏆 <?= e($t['premio']) ?></div>
                    <div class="torneo-stats">
                        <div class="stat-item">
                            <div class="stat-numero"><?= $t['inscritos'] ?>/<?= $t['max_jugadores'] ?></div>
                            <div class="stat-label">Jugadores</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-numero" style="font-size:0.9em;"><?= date('d/m', strtotime($t['fecha_inicio'])) ?></div>
                            <div class="stat-label">Fecha</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-numero" style="font-size:0.8em;"><?= e($t['juego']) ?></div>
                            <div class="stat-label">Formato</div>
                        </div>
                    </div>
                    <div class="torneo-acciones">
                        <button class="btn-outline" onclick="location.href='detalle_torneo.php?id=<?= $t['id'] ?>'">Ver Detalles</button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<footer><div class="container"><p>&copy; Nexus 2026 - Club de Videojuegos</p></div></footer>

<script>
    function mostrarPestana(pestana) {
        const activos = document.getElementById('contenedor-activos');
        const finalizados = document.getElementById('contenedor-finalizados');
        const btnActivos = document.getElementById('btn-activos');
        const btnFinalizados = document.getElementById('btn-finalizados');

        if (pestana === 'activos') {
            activos.style.display = 'grid';
            finalizados.style.display = 'none';
            btnActivos.style.background = '#2ecc71';
            btnActivos.style.color = 'white';
            btnFinalizados.style.background = '#333';
            btnFinalizados.style.color = '#aaa';
        } else {
            activos.style.display = 'none';
            finalizados.style.display = 'grid';
            btnFinalizados.style.background = '#e67e22';
            btnFinalizados.style.color = 'white';
            btnActivos.style.background = '#333';
            btnActivos.style.color = '#aaa';
        }
    }
</script>

</body>
</html>