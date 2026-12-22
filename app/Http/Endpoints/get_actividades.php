<?php
require 'includes/db.php';
require 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';

// Inicializar el sistema RBAC
$auth = new AuthMiddleware($pdo);

// Verificar que el usuario esté logueado
if (!$auth->getUserId()) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

$departamento_id = $_GET['departamento_id'] ?? null;
$search = $_GET['search'] ?? null;

try {
    $sql = "SELECT id, descripcion, departamento_id FROM actividades WHERE activo=1";
    $params = [];
    
    // Filtrar por departamento si se especifica
    if ($departamento_id) {
        $sql .= " AND departamento_id = ?";
        $params[] = $departamento_id;
    }
    
    // Buscar por texto si se especifica
    if ($search) {
        $sql .= " AND descripcion LIKE ?";
        $params[] = "%$search%";
    }
    
    $sql .= " ORDER BY descripcion ASC";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $actividades = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($actividades);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al cargar actividades']);
}
?>
