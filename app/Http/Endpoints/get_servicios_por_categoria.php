<?php
require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
if(session_status()===PHP_SESSION_NONE)session_start();
require_once 'includes/AuthMiddleware.php';
require_once 'includes/RBACManager.php';
require_once 'includes/rbac_config.php';
require 'includes/db.php';

$auth = new AuthMiddleware();
$rbac = $auth->getRBAC();

if (!$rbac->hasAnyPermission(getCatalogoServiciosPermissions())) {
    http_response_code(403);
    exit('Acceso denegado');
}

$categoria_id = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['categoria_id'])) {
    $categoria_id = intval($_GET['categoria_id']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['categoria_id'])) {
    $categoria_id = intval($_POST['categoria_id']);
}

if ($categoria_id) {
    try {
        $stmt = $pdo->prepare("SELECT id, nombre FROM servicios WHERE categoria_id = ? AND activo = 1 ORDER BY nombre ASC");
        $stmt->execute([$categoria_id]);
        $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($servicios as $servicio) {
            echo '<option value="' . $servicio['id'] . '">' . htmlentities($servicio['nombre']) . '</option>';
        }
        
    } catch (PDOException $e) {
        echo '<option value="">Error al cargar servicios</option>';
    }
} else {
    echo '<option value="">Parámetros inválidos</option>';
}
