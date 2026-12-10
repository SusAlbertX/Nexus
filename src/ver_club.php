<?php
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

$stmt = $pdo->prepare("SELECT id, es_colider FROM miembros_club WHERE club_id = ? AND usuario_id = ?");
$stmt->execute([$club_id, $mi_id]);
$miembro_info = $stmt->fetch();
$soy_miembro = $miembro_info ? true : false;
$soy_colider = ($miembro_info && $miembro_info['es_colider'] == 1);

if ($club['es_privado'] && !$soy_miembro && $club['lider_id'] != $mi_id) {
    header("Location: clubs.php?err=1&msg=" . urlencode('Este club es privado. Solo los miembros pueden ver su interior.'));
    exit;
}

$stmt = $pdo->prepare("SELECT u.id, u.nombre, m.fecha_union, m.es_colider FROM miembros_club m JOIN usuarios u ON m.usuario_id = u.id WHERE m.club_id = ? ORDER BY m.es_colider DESC, m.fecha_union ASC");
$stmt->execute([$club_id]);
$miembros = $stmt->fetchAll();

$mensaje = $_GET['msg'] ?? '';
$error = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($club['nombre']) ?> - Nexus</title>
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
            <a href="clubs.php" class="activo">Clubs</a>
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

<section class="hero" style="min-height: 25vh;">
    <h1><?= e($club['icono']) ?> <?= e($club['nombre']) ?></h1>
    <p><?= e($club['descripcion']) ?></p>
</section>

<section class="container" style="padding: 20px; max-width: 900px;">
    
    <?php if ($mensaje): ?>
        <div class="alerta <?= $error ? 'error' : 'ok' ?>"><?= e($mensaje) ?></div>
    <?php endif; ?>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 25px; align-items: start;">
        
        <div class="panel" style="text-align: center;">
            <div style="font-size: 5em; margin-bottom: 10px;"><?= e($club['icono']) ?></div>
            <h2 style="margin: 0; color: white;"><?= e($club['nombre']) ?></h2>
            <p style="color: #777; font-size: 0.9em; margin-top: 5px;">Creado el <?= date('d/m/Y', strtotime($club['fecha_creacion'])) ?></p>
            
            <div style="background: #121212; padding: 15px; border-radius: 10px; margin-top: 20px; border: 1px solid #333;">
                <p style="margin: 0; color: #aaa; font-size: 0.9em;">Líder del Club</p>
                <a href="perfil.php?id=<?= $club['lider_id'] ?>" style="color: #9b59b6; font-weight: bold; font-size: 1.1em; text-decoration: none;">
                    <?= e($club['lider_nombre']) ?>
                </a>
            </div>

            <div style="display: flex; justify-content: space-between; margin-top: 20px;">
                <div class="stat-item">
                    <div class="stat-numero"><?= count($miembros) ?>/10</div>
                    <div class="stat-label">Miembros</div>
                </div>
                <div class="stat-item">
                    <div class="stat-numero" style="color: <?= $club['es_privado'] ? '#e74c3c' : '#2ecc71' ?>;">
                        <?= $club['es_privado'] ? 'Privado' : 'Público' ?>
                    </div>
                    <div class="stat-label">Tipo</div>
                </div>
            </div>

            <?php if ($club['lider_id'] == $mi_id): ?>
                <button class="btn-primario" style="width: 100%; margin-top: 20px;" onclick="location.href='mi_club.php?id=<?= $club['id'] ?>'">⚙️ Gestionar mi Club</button>
            <?php elseif ($soy_miembro): ?>
                <form action="accion_club.php" method="POST" onsubmit="return confirm('¿Seguro que quieres salir del club? Seguirás inscrito en los torneos pero ya no aparecerás con el club.');" style="margin-top: 20px;">
                    <input type="hidden" name="accion" value="salir_club">
                    <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                    <button type="submit" style="width: 100%; background: transparent; color: #e74c3c; border: 1px solid #e74c3c; box-shadow: none; padding: 10px; border-radius: 10px; font-weight: bold; cursor: pointer;">🚪 Salir del Club</button>
                </form>
            <?php endif; ?>
        </div>

        <div class="panel">
            <h2 style="margin-top: 0;">Plantilla de Jugadores</h2>
            <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                <?php foreach ($miembros as $m): ?>
                    <div style="background: #121212; padding: 15px; border-radius: 10px; border: 1px solid #333; display: flex; justify-content: space-between; align-items: center;">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <div style="width: 40px; height: 40px; background: #2a2a2a; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2em;">
                                🎮
                            </div>
                            <div>
                                <a href="perfil.php?id=<?= $m['id'] ?>" style="color: white; text-decoration: none; font-weight: bold; font-size: 1.1em;">
                                    <?= e($m['nombre']) ?>
                                </a>
                                <?php if ($m['id'] == $club['lider_id']): ?>
                                    <span style="background: #9b59b6; color: white; font-size: 0.65em; padding: 2px 6px; border-radius: 5px; margin-left: 10px; vertical-align: middle;">LÍDER</span>
                                <?php elseif ($m['es_colider'] == 1): ?>
                                    <span style="background: #3498db; color: white; font-size: 0.65em; padding: 2px 6px; border-radius: 5px; margin-left: 10px; vertical-align: middle;">CO-LÍDER</span>
                                <?php endif; ?>
                                <div style="color: #777; font-size: 0.8em;">Se unió el <?= date('d/m/Y', strtotime($m['fecha_union'])) ?></div>
                            </div>
                        </div>
                        
                        <?php if (($club['lider_id'] == $mi_id || $soy_colider) && $m['id'] != $mi_id && $m['id'] != $club['lider_id']): ?>
                            <form action="accion_club.php" method="POST" onsubmit="return confirm('¿Seguro que quieres expulsar a este miembro?');" style="margin: 0;">
                                <input type="hidden" name="accion" value="expulsar">
                                <input type="hidden" name="club_id" value="<?= $club['id'] ?>">
                                <input type="hidden" name="usuario_id" value="<?= $m['id'] ?>">
                                <button type="submit" style="background: transparent; color: #e74c3c; border: 1px solid #e74c3c; padding: 5px 10px; font-size: 0.8em; box-shadow: none;">Expulsar</button>
                            </form>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-top: 25px; border-top: 4px solid #3498db;">
        <h3 style="margin-top: 0; color: #3498db;">📊 Club Polls</h3>
        
        <?php
        $stmt_enc = $pdo->prepare("SELECT * FROM encuestas_club WHERE club_id = ?");
        $stmt_enc->execute([$club_id]);
        $encuesta = $stmt_enc->fetch();

        if ($encuesta): 
            $expirada = ($encuesta['fecha_limite'] && strtotime($encuesta['fecha_limite']) < time());
            
            $stmt_votos_user = $pdo->prepare("SELECT opcion_id FROM votos_encuesta WHERE usuario_id = ? AND opcion_id IN (SELECT id FROM opciones_encuesta WHERE encuesta_id = ?)");
            $stmt_votos_user->execute([$mi_id, $encuesta['id']]);
            $mis_votos = $stmt_votos_user->fetchAll(PDO::FETCH_COLUMN);

            $stmt_totales = $pdo->prepare("SELECT COUNT(*) FROM votos_encuesta WHERE opcion_id IN (SELECT id FROM opciones_encuesta WHERE encuesta_id = ?)");
            $stmt_totales->execute([$encuesta['id']]);
            $total_votos = $stmt_totales->fetchColumn();
        ?>
            <div style="background: #121212; padding: 20px; border-radius: 10px; border: 1px solid #333; margin-top: 15px;">
                <h4 style="color: white; margin-top: 0; font-size: 1.2em;"><?= e($encuesta['pregunta']) ?></h4>
                
                <?php if ($expirada): ?>
                    <p style="color: #e74c3c; font-size: 0.85em; font-weight: bold;">🔒 Esta encuesta ha finalizado.</p>
                <?php elseif ($encuesta['fecha_limite']): ?>
                    <p style="color: #f39c12; font-size: 0.85em;">Termina el: <?= date('d/m/Y H:i', strtotime($encuesta['fecha_limite'])) ?></p>
                <?php endif; ?>

                <div style="display: flex; flex-direction: column; gap: 10px; margin-top: 20px;">
                    <?php
                    $stmt_op = $pdo->prepare("SELECT o.id, o.texto, (SELECT COUNT(*) FROM votos_encuesta v WHERE v.opcion_id = o.id) AS num_votos FROM opciones_encuesta o WHERE o.encuesta_id = ?");
                    $stmt_op->execute([$encuesta['id']]);
                    $opciones = $stmt_op->fetchAll();

                    foreach ($opciones as $op): 
                        $porcentaje = $total_votos > 0 ? round(($op['num_votos'] / $total_votos) * 100) : 0;
                        $he_votado = in_array($op['id'], $mis_votos);
                    ?>
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                                <span style="color: <?= $he_votado ? '#9b59b6' : 'white' ?>; font-weight: <?= $he_votado ? 'bold' : 'normal' ?>;">
                                    <?= e($op['texto']) ?> <?= $he_votado ? '✅' : '' ?>
                                </span>
                                <span style="color: #aaa; font-size: 0.85em;"><?= $op['num_votos'] ?> votos (<?= $porcentaje ?>%)</span>
                            </div>
                            
                            <div style="width: 100%; background: #2a2a2a; border-radius: 10px; height: 25px; overflow: hidden; position: relative;">
                                <div style="width: <?= $porcentaje ?>%; background: <?= $he_votado ? 'linear-gradient(45deg, #8e44ad, #9b59b6)' : '#3498db' ?>; height: 100%; transition: width 0.5s;"></div>
                                
                                <?php if (!$expirada && $soy_miembro): ?>
                                    <form action="accion_club.php" method="POST" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%;">
                                        <input type="hidden" name="accion" value="votar">
                                        <input type="hidden" name="club_id" value="<?= $club_id ?>">
                                        <input type="hidden" name="opcion_id" value="<?= $op['id'] ?>">
                                        <button type="submit" style="width: 100%; height: 100%; background: transparent; border: none; cursor: pointer;" title="Votar por esta opción"></button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p style="color: #777; font-size: 0.8em; margin-top: 15px; text-align: right;">Total de votos: <?= $total_votos ?></p>
            </div>
        <?php else: ?>
            <div style="background: #121212; border: 1px dashed #333; padding: 20px; border-radius: 10px; text-align: center; margin-top: 15px;">
                <p style="color: #777; margin: 0;">No hay encuestas activas en este club.</p>
            </div>
        <?php endif; ?>
    </div>

</section>

<footer><div class="container"><p>&copy; Nexus 2026 - Club de Videojuegos</p></div></footer>
</body>
</html>