<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

function e($str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function fechaBonita(string $fecha): string {
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y H:i', $ts) : $fecha;
}

define('DB_HOST', 'sql311.byethost7.com'); 
define('DB_NAME', 'b7_43426224_nexus');    
define('DB_USER', 'b7_43426224');          
define('DB_PASS', 'pogchamp2022');        

function getPDO(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die("Error de conexión a la base de datos: " . $e->getMessage());
        }
    }
    return $pdo;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario_id'])) {
    $stmt_ban = getPDO()->prepare("SELECT baneado FROM usuarios WHERE id = ?");
    $stmt_ban->execute([$_SESSION['usuario_id']]);
    $usuario_actual = $stmt_ban->fetch();

    if (!$usuario_actual || $usuario_actual['baneado'] == 1) {
        session_unset();
        session_destroy();
        header("Location: login.php?err=1&msg=" . urlencode('Tu cuenta ha sido suspendida.'));
        exit;
    }
}

$archivos_sin_toast = ['login.php', 'enviar_reporte.php', 'accion_club.php', 'accion_admin.php', 'accion_inscripcion.php', 'guardar_soporte.php', 'enviar_recuperacion.php', 'logout.php'];
if (!in_array(basename($_SERVER['PHP_SELF']), $archivos_sin_toast)) {
    echo '<div class="toast-container" id="toast-container"></div>';
    echo '<script>
        function showToast(mensaje, tipo = "success") {
            const container = document.getElementById("toast-container");
            if (!container) return;
            const toast = document.createElement("div");
            toast.className = "toast " + tipo;
            toast.innerText = mensaje;
            container.appendChild(toast);
            setTimeout(() => { toast.remove(); }, 3000);
        }
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has("msg")) {
            const esError = urlParams.get("err") === "1";
            const texto = urlParams.get("msg");
            setTimeout(() => showToast(texto, esError ? "error" : "success"), 500);
        }
    </script>';
}