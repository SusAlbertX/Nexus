<?php
require_once 'config.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$pdo = getPDO();
$pdo->exec("SET NAMES utf8mb4"); 

$mi_id = $_SESSION['usuario_id'];
$accion = $_POST['accion'] ?? '';

if ($accion === 'crear') {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $icono = $_POST['icono'] ?? '🛡️';
    $es_privado = isset($_POST['es_privado']) ? 1 : 0;

    if ($nombre === '') {
        header("Location: clubs.php?err=1&msg=" . urlencode('El nombre del club es obligatorio.'));
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id FROM miembros_club WHERE usuario_id = ?");
        $stmt->execute([$mi_id]);
        if ($stmt->fetch()) {
            header("Location: clubs.php?err=1&msg=" . urlencode('Ya perteneces a un club.'));
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO clubs (nombre, descripcion, icono, es_privado, lider_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $descripcion, $icono, $es_privado, $mi_id]);
        $nuevo_club_id = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO miembros_club (club_id, usuario_id) VALUES (?, ?)");
        $stmt->execute([$nuevo_club_id, $mi_id]);

        $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE usuario_id = ?");
        $stmt->execute([$mi_id]);

        header("Location: clubs.php?msg=" . urlencode('¡Club creado con éxito!'));
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: clubs.php?err=1&msg=" . urlencode('Ya existe un club con ese nombre.'));
        } else {
            header("Location: clubs.php?err=1&msg=" . urlencode('Error al crear el club.'));
        }
        exit;
    }
} 
elseif ($accion === 'unirse') {
    $club_id = (int)($_POST['club_id'] ?? 0);

    try {
        $stmt = $pdo->prepare("SELECT id FROM miembros_club WHERE usuario_id = ?");
        $stmt->execute([$mi_id]);
        if ($stmt->fetch()) {
            header("Location: clubs.php?err=1&msg=" . urlencode('Ya perteneces a un club.'));
            exit;
        }

        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM miembros_club WHERE club_id = ?");
        $stmt->execute([$club_id]);
        $total = $stmt->fetch()['total'];

        if ($total >= 10) {
            header("Location: clubs.php?err=1&msg=" . urlencode('El club ya está lleno (10/10).'));
            exit;
        }

        $stmt = $pdo->prepare("SELECT es_privado FROM clubs WHERE id = ?");
        $stmt->execute([$club_id]);
        $club = $stmt->fetch();
        
        if ($club['es_privado']) {
            header("Location: clubs.php?err=1&msg=" . urlencode('Este club es privado. Debes solicitar entrar.'));
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO miembros_club (club_id, usuario_id) VALUES (?, ?)");
        $stmt->execute([$club_id, $mi_id]);

        $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE usuario_id = ?");
        $stmt->execute([$mi_id]);

        header("Location: clubs.php?msg=" . urlencode('¡Te has unido al club!'));
        exit;

    } catch (PDOException $e) {
        header("Location: clubs.php?err=1&msg=" . urlencode('Error al unirse al club.'));
        exit;
    }
}
elseif ($accion === 'solicitar') {
    $club_id = (int)$_POST['club_id'];
    
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM miembros_club WHERE club_id = ?");
        $stmt->execute([$club_id]);
        if ($stmt->fetch()['total'] >= 10) {
            header("Location: clubs.php?err=1&msg=" . urlencode('El club está lleno.'));
            exit;
        }
        
        $stmt = $pdo->prepare("INSERT INTO solicitudes_club (club_id, usuario_id) VALUES (?, ?)");
        $stmt->execute([$club_id, $mi_id]);

        header("Location: clubs.php?msg=" . urlencode('Solicitud enviada. El líder del club la revisará.'));
        exit;
    } catch (PDOException $e) {
        header("Location: clubs.php?err=1&msg=" . urlencode('Ya has enviado una solicitud a este club.'));
        exit;
    }
}
elseif ($accion === 'aceptar') {
    $solicitud_id = (int)$_POST['solicitud_id'];
    $club_id = (int)$_POST['club_id'];

    $stmt = $pdo->prepare("SELECT c.lider_id, m.es_colider FROM clubs c LEFT JOIN miembros_club m ON c.id = m.club_id AND m.usuario_id = ? WHERE c.id = ?");
    $stmt->execute([$mi_id, $club_id]);
    $permisos = $stmt->fetch();
    if ($permisos['lider_id'] != $mi_id && $permisos['es_colider'] != 1) { die("No tienes permiso."); }

    $stmt = $pdo->prepare("SELECT usuario_id FROM solicitudes_club WHERE id = ? AND club_id = ?");
    $stmt->execute([$solicitud_id, $club_id]);
    $sol = $stmt->fetch();

    if ($sol) {
        $stmt = $pdo->prepare("SELECT id FROM miembros_club WHERE usuario_id = ?");
        $stmt->execute([$sol['usuario_id']]);
        if (!$stmt->fetch()) {
            $stmt = $pdo->prepare("INSERT INTO miembros_club (club_id, usuario_id) VALUES (?, ?)");
            $stmt->execute([$club_id, $sol['usuario_id']]);
            
            $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE usuario_id = ?");
            $stmt->execute([$sol['usuario_id']]);
        }
        $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE id = ?");
        $stmt->execute([$solicitud_id]);
    }

    header("Location: mi_club.php?id=" . $club_id . "&msg=" . urlencode('Jugador aceptado en el club.'));
    exit;
}
elseif ($accion === 'rechazar') {
    $solicitud_id = (int)$_POST['solicitud_id'];
    $club_id = (int)$_POST['club_id'];

    $stmt = $pdo->prepare("SELECT c.lider_id, m.es_colider FROM clubs c LEFT JOIN miembros_club m ON c.id = m.club_id AND m.usuario_id = ? WHERE c.id = ?");
    $stmt->execute([$mi_id, $club_id]);
    $permisos = $stmt->fetch();
    if ($permisos['lider_id'] != $mi_id && $permisos['es_colider'] != 1) { die("No tienes permiso."); }

    $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE id = ? AND club_id = ?");
    $stmt->execute([$solicitud_id, $club_id]);

    header("Location: mi_club.php?id=" . $club_id . "&msg=" . urlencode('Solicitud rechazada.'));
    exit;
}
elseif ($accion === 'editar') {
    $club_id = (int)$_POST['club_id'];
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $icono = $_POST['icono'];
    $es_privado = (int)($_POST['es_privado'] ?? 0);

    $stmt = $pdo->prepare("SELECT lider_id FROM clubs WHERE id = ?");
    $stmt->execute([$club_id]);
    if ($stmt->fetch()['lider_id'] != $mi_id) { die("No tienes permiso."); }

    try {
        $stmt = $pdo->prepare("UPDATE clubs SET nombre = ?, descripcion = ?, icono = ?, es_privado = ? WHERE id = ?");
        $stmt->execute([$nombre, $descripcion, $icono, $es_privado, $club_id]);
        header("Location: mi_club.php?id=" . $club_id . "&msg=" . urlencode('Club actualizado correctamente.'));
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: mi_club.php?id=" . $club_id . "&err=1&msg=" . urlencode('Ese nombre de club ya está en uso.'));
        } else {
            header("Location: mi_club.php?id=" . $club_id . "&err=1&msg=" . urlencode('Error al actualizar.'));
        }
    }
    exit;
}
elseif ($accion === 'borrar') {
    $club_id = (int)$_POST['club_id'];

    $stmt = $pdo->prepare("SELECT lider_id FROM clubs WHERE id = ?");
    $stmt->execute([$club_id]);
    if ($stmt->fetch()['lider_id'] != $mi_id) { die("No tienes permiso."); }

    try {
        $stmt = $pdo->prepare("DELETE FROM miembros_club WHERE club_id = ?");
        $stmt->execute([$club_id]);

        $stmt = $pdo->prepare("DELETE FROM solicitudes_club WHERE club_id = ?");
        $stmt->execute([$club_id]);

        $stmt = $pdo->prepare("DELETE FROM clubs WHERE id = ?");
        $stmt->execute([$club_id]);
        
        header("Location: clubs.php?msg=" . urlencode('El club ha sido eliminado y todos sus miembros liberados.'));
        exit;
    } catch (PDOException $e) {
        header("Location: mi_club.php?id=" . $club_id . "&err=1&msg=" . urlencode('Error al borrar el club.'));
        exit;
    }
}
elseif ($accion === 'expulsar') {
    $club_id = (int)$_POST['club_id'];
    $usuario_id = (int)$_POST['usuario_id'];

    $stmt = $pdo->prepare("SELECT c.lider_id, m.es_colider FROM clubs c LEFT JOIN miembros_club m ON c.id = m.club_id AND m.usuario_id = ? WHERE c.id = ?");
    $stmt->execute([$mi_id, $club_id]);
    $permisos = $stmt->fetch();
    if ($permisos['lider_id'] != $mi_id && $permisos['es_colider'] != 1) { die("No tienes permiso."); }

    $stmt = $pdo->prepare("DELETE FROM miembros_club WHERE club_id = ? AND usuario_id = ?");
    $stmt->execute([$club_id, $usuario_id]);
    
    $stmt = $pdo->prepare("UPDATE inscripciones_torneo SET club_id = NULL WHERE club_id = ? AND usuario_id = ?");
    $stmt->execute([$club_id, $usuario_id]);

    header("Location: mi_club.php?id=" . $club_id . "&msg=" . urlencode('Miembro expulsado del club.'));
    exit;
}
elseif ($accion === 'toggle_colider') {
    $club_id = (int)$_POST['club_id'];
    $usuario_id = (int)$_POST['usuario_id'];

    $stmt = $pdo->prepare("SELECT lider_id FROM clubs WHERE id = ?");
    $stmt->execute([$club_id]);
    if ($stmt->fetch()['lider_id'] != $mi_id) { die("No tienes permiso."); }

    $stmt = $pdo->prepare("UPDATE miembros_club SET es_colider = 1 - es_colider WHERE club_id = ? AND usuario_id = ?");
    $stmt->execute([$club_id, $usuario_id]);

    header("Location: mi_club.php?id=" . $club_id . "&msg=" . urlencode('Rol actualizado.'));
    exit;
}
elseif ($accion === 'salir_club') {
    $club_id = (int)$_POST['club_id'];

    $stmt = $pdo->prepare("DELETE FROM miembros_club WHERE club_id = ? AND usuario_id = ?");
    $stmt->execute([$club_id, $mi_id]);

    $stmt = $pdo->prepare("UPDATE inscripciones_torneo SET club_id = NULL WHERE club_id = ? AND usuario_id = ?");
    $stmt->execute([$club_id, $mi_id]);

    header("Location: clubs.php?msg=" . urlencode('Has salido del club. Sigues inscrito en los torneos donde estabas, pero ya no apareces con el club.'));
    exit;
}
elseif ($accion === 'crear_encuesta') {
    $club_id = (int)$_POST['club_id'];
    $pregunta = trim($_POST['pregunta']);
    $multivoto = isset($_POST['multivoto']) ? 1 : 0;
    $fecha_limite = !empty($_POST['fecha_limite']) ? str_replace('T', ' ', $_POST['fecha_limite']) : null;
    
    $opciones = [];
    for ($i = 1; $i <= 4; $i++) {
        if (!empty($_POST["opcion$i"])) {
            $opciones[] = trim($_POST["opcion$i"]);
        }
    }

    if (count($opciones) < 2) {
        header("Location: mi_club.php?id=$club_id&err=1&msg=" . urlencode('Necesitas al menos 2 opciones.'));
        exit;
    }

    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO encuestas_club (club_id, creador_id, pregunta, multivoto, fecha_limite) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$club_id, $mi_id, $pregunta, $multivoto, $fecha_limite]);
        $encuesta_id = $pdo->lastInsertId();

        $stmt_op = $pdo->prepare("INSERT INTO opciones_encuesta (encuesta_id, texto) VALUES (?, ?)");
        foreach ($opciones as $op) {
            $stmt_op->execute([$encuesta_id, $op]);
        }
        
        $pdo->commit();
        header("Location: mi_club.php?id=$club_id&msg=" . urlencode('¡Encuesta creada con éxito!'));
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        header("Location: mi_club.php?id=$club_id&err=1&msg=" . urlencode('Error al crear la encuesta.'));
        exit;
    }
}
elseif ($accion === 'borrar_encuesta') {
    $club_id = (int)$_POST['club_id'];
    $stmt = $pdo->prepare("SELECT lider_id FROM clubs WHERE id = ?");
    $stmt->execute([$club_id]);
    if ($stmt->fetch()['lider_id'] != $mi_id) { die("No tienes permiso."); }

    $stmt = $pdo->prepare("DELETE FROM encuestas_club WHERE club_id = ?");
    $stmt->execute([$club_id]);
    header("Location: mi_club.php?id=$club_id&msg=" . urlencode('Encuesta eliminada.'));
    exit;
}
elseif ($accion === 'votar') {
    $club_id = (int)$_POST['club_id'];
    $opcion_id = (int)$_POST['opcion_id'];

    $stmt = $pdo->prepare("SELECT e.multivoto, e.fecha_limite FROM encuestas_club e JOIN opciones_encuesta o ON e.id = o.encuesta_id WHERE o.id = ? AND e.club_id = ?");
    $stmt->execute([$opcion_id, $club_id]);
    $enc = $stmt->fetch();

    if (!$enc) {
        header("Location: ver_club.php?id=$club_id&err=1&msg=" . urlencode('Opción no válida.'));
        exit;
    }

    if ($enc['fecha_limite'] && strtotime($enc['fecha_limite']) < time()) {
        header("Location: ver_club.php?id=$club_id&err=1&msg=" . urlencode('La encuesta ya ha terminado.'));
        exit;
    }

    if ($enc['multivoto'] == 0) {
        $stmt_borrar = $pdo->prepare("DELETE v FROM votos_encuesta v JOIN opciones_encuesta o ON v.opcion_id = o.id JOIN encuestas_club e ON o.encuesta_id = e.id WHERE e.club_id = ? AND v.usuario_id = ?");
        $stmt_borrar->execute([$club_id, $mi_id]);
    }

    $stmt_check = $pdo->prepare("SELECT id FROM votos_encuesta WHERE opcion_id = ? AND usuario_id = ?");
    $stmt_check->execute([$opcion_id, $mi_id]);
    if (!$stmt_check->fetch()) {
        $stmt_ins = $pdo->prepare("INSERT INTO votos_encuesta (opcion_id, usuario_id) VALUES (?, ?)");
        $stmt_ins->execute([$opcion_id, $mi_id]);
    }

    header("Location: ver_club.php?id=$club_id&msg=" . urlencode('¡Voto registrado!'));
    exit;
}
else {
    header("Location: clubs.php");
    exit;
}