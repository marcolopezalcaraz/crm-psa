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

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->query("SELECT id, nombre FROM categoria WHERE activo = 1 ORDER BY nombre ASC");
        $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($categorias as $categoria) {
            echo '<option value="' . $categoria['id'] . '">' . htmlentities($categoria['nombre']) . '</option>';
        }
        
    } catch (PDOException $e) {
        echo '<option value="">Error al cargar categorías</option>';
    }
} else {
    echo '<option value="">Método no permitido</option>';
}
