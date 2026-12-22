<?php if ($alertMessages['error'] !== ''): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($alertMessages['error']) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if ($alertMessages['success'] !== ''): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= htmlentities($alertMessages['success']) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if ($alertMessages['warning'] !== ''): ?>
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($alertMessages['warning']) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if ($alertMessages['info'] !== ''): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle"></i> <?= htmlentities($alertMessages['info']) ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if (isset($alertas) && is_array($alertas) && array_sum($alertas) > 0): ?>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-russell-blue">
                <i class="fas fa-exclamation-triangle"></i> Alertas y Tareas
            </h6>
        </div>
        <div class="card-body">
            <?php if (array_sum($alertas) == 0): ?>
                <div class="text-center text-success">
                    <i class="fas fa-check-circle fa-2x mb-2"></i>
                    <p>¡Todo está al día!</p>
                </div>
            <?php else: ?>
                <?php if (isset($alertas['contratos_vencer']) && $alertas['contratos_vencer'] > 0): ?>
                    <div class="alert alert-russell-orange alert-sm">
                        <i class="fas fa-clock"></i> 
                        <strong><?= $alertas['contratos_vencer'] ?></strong> contratos vencen esta semana
                    </div>
                <?php endif; ?>
                
                <?php if (isset($alertas['prospectos_sin_contacto']) && $alertas['prospectos_sin_contacto'] > 0): ?>
                    <div class="alert alert-russell-cyan alert-sm">
                        <i class="fas fa-phone"></i> 
                        <strong><?= $alertas['prospectos_sin_contacto'] ?></strong> prospectos sin contacto en 7 días
                    </div>
                <?php endif; ?>
                
                <?php if (isset($alertas['oportunidades_estancadas']) && $alertas['oportunidades_estancadas'] > 0): ?>
                    <div class="alert alert-danger alert-sm">
                        <i class="fas fa-pause"></i> 
                        <strong><?= $alertas['oportunidades_estancadas'] ?></strong> oportunidades requieren seguimiento
                    </div>
                <?php endif; ?>
                
                <?php if (isset($alertas['tareas_pendientes']) && $alertas['tareas_pendientes'] > 0): ?>
                    <div class="alert alert-warning alert-sm">
                        <i class="fas fa-tasks"></i> 
                        <strong><?= $alertas['tareas_pendientes'] ?></strong> tareas pendientes
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<script src="assets/js/alerts.js"></script> 