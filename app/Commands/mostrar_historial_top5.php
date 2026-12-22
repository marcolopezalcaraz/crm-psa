<?php
require 'includes/db.php';
require 'includes/AuthMiddleware.php';
require_once 'includes/rbac_config.php';

// Inicializar el sistema RBAC
$auth = new AuthMiddleware($pdo);

$user_id = $auth->getUserId();

// Obtener historial del top 5 del usuario
$stmt = $pdo->prepare("
    SELECT 
        posicion,
        horas_totales,
        mes,
        anio,
        fecha_registro
    FROM top5_mensual 
    WHERE user_id = ? 
    ORDER BY anio DESC, mes DESC
    LIMIT 10
");
$stmt->execute([$user_id]);
$historial_top5 = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Nombres de los meses
$meses = [
    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril', 5 => 'Mayo', 6 => 'Junio',
    7 => 'Julio', 8 => 'Agosto', 9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
];

if (!empty($historial_top5)) {
    echo '<div class="card shadow mb-4">';
    echo '<div class="card-header py-3">';
    echo '<h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-trophy"></i> Historial Top 5</h6>';
    echo '</div>';
    echo '<div class="card-body">';
    echo '<div class="table-responsive">';
    echo '<table class="table table-bordered" width="100%" cellspacing="0">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>Posición</th>';
    echo '<th>Mes/Año</th>';
    echo '<th>Horas</th>';
    echo '<th>Fecha Registro</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    foreach ($historial_top5 as $registro) {
        $mes_nombre = $meses[$registro['mes']];
        $posicion_icon = '';
        
        // Iconos según la posición
        if ($registro['posicion'] == 1) {
            $posicion_icon = '<i class="fas fa-medal text-warning"></i> ';
        } elseif ($registro['posicion'] == 2) {
            $posicion_icon = '<i class="fas fa-medal text-secondary"></i> ';
        } elseif ($registro['posicion'] == 3) {
            $posicion_icon = '<i class="fas fa-medal text-danger"></i> ';
        }
        
        echo '<tr>';
        echo '<td>' . $posicion_icon . $registro['posicion'] . '° Lugar</td>';
        echo '<td>' . $mes_nombre . ' ' . $registro['anio'] . '</td>';
        echo '<td>' . $registro['horas_totales'] . ' horas</td>';
        echo '<td>' . date('d/m/Y H:i', strtotime($registro['fecha_registro'])) . '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
} else {
    echo '<div class="alert alert-info">';
    echo '<i class="fas fa-info-circle"></i> Aún no has estado en el top 5 de ningún mes. ¡Sigue trabajando duro!';
    echo '</div>';
}
?> 