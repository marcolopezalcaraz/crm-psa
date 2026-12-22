<?php
require_once 'includes/db.php';
require_once 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';
require_once 'includes/contratos_module.php';

$escapeContrato = static fn($value): string => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');

// Inicializar el sistema RBAC
$auth = new AuthMiddleware($pdo);

// Verificar que el usuario esté logueado
if (!$auth->getUserId()) {
    http_response_code(401);
    exit('No autorizado');
}

$contrato_id = $_GET['id'] ?? null;

if (!$contrato_id) {
    echo '<div class="alert alert-danger">ID de contrato no proporcionado</div>';
    exit;
}
$scope=CrmVisibility::responsibleScope($auth);
if(!CrmVisibility::canAccessResponsibleRecord($pdo,'contrato',(int)$contrato_id,$scope)){http_response_code(404);echo '<div class="alert alert-danger">Contrato no encontrado</div>';exit;}

try {
    $stmt = $pdo->prepare("
        SELECT c.*, 
               cli.nombre as cliente_nombre,
               cli.ruc as cliente_ruc,
               u.name as responsable_nombre,
               s.nombre as servicio_nombre,
               s.categoria as servicio_categoria
        FROM contratos c
        LEFT JOIN clientes cli ON c.cliente_id = cli.id
        LEFT JOIN users u ON c.responsable_id = u.id
        LEFT JOIN servicios s ON c.servicio_id = s.id
        WHERE c.id = ?
    ");
    $stmt->execute([$contrato_id]);
    $contrato = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$contrato) {
        echo '<div class="alert alert-danger">Contrato no encontrado</div>';
        exit;
    }
    
    // Decodificar equipo asignado
    $equipo_asignado = [];
    if (isset($contrato['equipo_asignado']) && $contrato['equipo_asignado']) {
        $equipo_ids = json_decode($contrato['equipo_asignado'], true) ?: [];
        if (!empty($equipo_ids)) {
            $placeholders = str_repeat('?,', count($equipo_ids) - 1) . '?';
            $stmt = $pdo->prepare("SELECT name, rol FROM users WHERE id IN ($placeholders)");
            $stmt->execute($equipo_ids);
            $equipo_asignado = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
    
    // Calcular días restantes
    $dias_restantes = null;
    if (isset($contrato['fecha_fin_estimada']) && $contrato['fecha_fin_estimada']) {
        $fecha_fin = new DateTime($contrato['fecha_fin_estimada']);
        $hoy = new DateTime();
        $diferencia = $hoy->diff($fecha_fin);
        $dias_restantes = $diferencia->invert ? -$diferencia->days : $diferencia->days;
    }
    
} catch (Exception $e) {
    echo '<div class="alert alert-danger">Error al cargar los datos del contrato</div>';
    exit;
}
?>

<div class="row">
    <div class="col-md-6">
        <h6 class="font-weight-bold text-primary">Información General</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Título:</strong></td>
                <td><?= $escapeContrato($contrato['titulo'] ?? $contrato['numero_contrato'] ?? '') ?></td>
            </tr>
            <tr>
                <td><strong>Cliente:</strong></td>
                <td><?= $escapeContrato($contrato['cliente_nombre'] ?? '') ?> (<?= $escapeContrato($contrato['cliente_ruc'] ?? '') ?>)</td>
            </tr>
            <tr>
                <td><strong>Servicio:</strong></td>
                <td><?= $escapeContrato($contrato['servicio_nombre'] ?? 'No especificado') ?></td>
            </tr>
            <tr>
                <td><strong>Rama de Servicio:</strong></td>
                <td><?= $escapeContrato($contrato['servicio_categoria'] ?? 'No especificada') ?></td>
            </tr>
            <tr>
                <td><strong>Valor Contratado:</strong></td>
                <td class="font-weight-bold text-success">₲<?= number_format(isset($contrato['valor_contratado']) ? $contrato['valor_contratado'] : 0, 0, ',', '.') ?></td>
            </tr>
            <tr>
                <td><strong>Horas Estimadas:</strong></td>
                <td><?= number_format(isset($contrato['horas_estimadas']) ? $contrato['horas_estimadas'] : 0, 0) ?> horas</td>
            </tr>
        </table>
    </div>
    
    <div class="col-md-6">
        <h6 class="font-weight-bold text-primary">Estado y Fechas</h6>
        <table class="table table-sm">
            <tr>
                <td><strong>Estado:</strong></td>
                <td>
                    <span class="badge badge-<?= getEstadoColor($contrato['estado']) ?>">
                        <?= $escapeContrato($contrato['estado'] ?? '') ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Prioridad:</strong></td>
                <td>
                    <span class="badge badge-<?= getPrioridadColor($contrato['prioridad']) ?>">
                        <?= $escapeContrato($contrato['prioridad'] ?? '') ?>
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Fecha Inicio:</strong></td>
                <td><?= date('d/m/Y', strtotime($contrato['fecha_inicio'])) ?></td>
            </tr>
            <tr>
                <td><strong>Fecha Fin Estimada:</strong></td>
                <td>
                    <?= date('d/m/Y', strtotime($contrato['fecha_fin_estimada'])) ?>
                    <?php if ($dias_restantes !== null): ?>
                        <br><small class="text-<?= $dias_restantes < 0 ? 'danger' : ($dias_restantes <= 7 ? 'warning' : 'muted') ?>">
                            <?= $dias_restantes < 0 ? 'Vencido hace ' . abs($dias_restantes) . ' días' : 
                                ($dias_restantes == 0 ? 'Vence hoy' : 'Vence en ' . $dias_restantes . ' días') ?>
                        </small>
                    <?php endif; ?>
                </td>
            </tr>
            <?php if ($contrato['fecha_fin_real']): ?>
            <tr>
                <td><strong>Fecha Fin Real:</strong></td>
                <td><?= date('d/m/Y', strtotime($contrato['fecha_fin_real'])) ?></td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php if (!empty($equipo_asignado)): ?>
<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold text-primary">Equipo Asignado</h6>
        <div class="row">
            <?php foreach ($equipo_asignado as $miembro): ?>
            <div class="col-md-4 mb-2">
                <div class="card border-left-primary">
                    <div class="card-body py-2">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    <?= $escapeContrato($miembro['name'] ?? '') ?>
                                </div>
                                <div class="text-xs text-muted">
                                    <?= ucfirst($escapeContrato($miembro['rol'] ?? '')) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($contrato['descripcion']): ?>
<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold text-primary">Descripción</h6>
        <p class="text-muted"><?= nl2br($escapeContrato($contrato['descripcion'] ?? '')) ?></p>
    </div>
</div>
<?php endif; ?>

<?php if ($contrato['notas']): ?>
<div class="row mt-3">
    <div class="col-12">
        <h6 class="font-weight-bold text-primary">Notas Adicionales</h6>
        <p class="text-muted"><?= nl2br($escapeContrato($contrato['notas'] ?? '')) ?></p>
    </div>
</div>
<?php endif; ?>

<?php
// Funciones auxiliares
function getEstadoColor($estado) {
    switch ($estado) {
        case 'Vigente': return 'success';
        case 'Finalizado': return 'primary';
        case 'Borrador': return 'secondary';
        case 'Completado': return 'success';
        case 'Cancelado': return 'danger';
        case 'Vencido': return 'warning';
        default: return 'secondary';
    }
}

function getPrioridadColor($prioridad) {
    switch ($prioridad) {
        case 'Alta': return 'danger';
        case 'Media': return 'warning';
        case 'Baja': return 'success';
        case 'Crítica': return 'dark';
        default: return 'secondary';
    }
}
?>
