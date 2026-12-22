<!-- Nav Item - Notifications -->
<li class="nav-item dropdown no-arrow mx-1">
    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        <!-- Counter - Alerts -->
        <?php if ($total_no_leidas > 0): ?>
            <span class="badge badge-danger badge-counter"><?= $total_no_leidas > 99 ? '99+' : $total_no_leidas ?></span>
        <?php endif; ?>
    </a>
    <!-- Dropdown - Alerts -->
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
        aria-labelledby="alertsDropdown" data-notification-read-url="<?=htmlspecialchars(NotificationRoutes::marcarLeida(),ENT_QUOTES,'UTF-8')?>">
        <h6 class="dropdown-header">
            Centro de Notificaciones
        </h6>
        
        <?php if (empty($notificaciones_no_leidas)): ?>
            <a class="dropdown-item text-center small text-gray-500" href="#">
                <i class="fas fa-check-circle text-success mr-2"></i>
                No tienes notificaciones pendientes
            </a>
        <?php else: ?>
            <?php foreach ($notificaciones_no_leidas as $notif): ?>
                <a class="dropdown-item d-flex align-items-center" href="<?=htmlspecialchars($notif['url_destino'] ?: '#',ENT_QUOTES,'UTF-8')?>"
                   data-notification-id="<?=(int)$notif['id']?>">
                    <div class="mr-3">
                        <div class="icon-circle bg-<?= TopbarNavigation::notificationColor((string)$notif['tipo']) ?>">
                            <i class="fas fa-<?= TopbarNavigation::notificationIcon((string)$notif['tipo']) ?> text-white"></i>
                        </div>
                    </div>
                    <div>
                        <div class="small text-gray-500"><?= date('d/m/Y H:i', strtotime($notif['fecha_creacion'])) ?></div>
                        <span class="<?= $notif['prioridad'] === 'urgente' ? 'font-weight-bold' : '' ?>">
                            <?= htmlentities($notif['titulo']) ?>
                        </span>
                        <div class="small text-muted">
                            <?= htmlentities(substr($notif['mensaje'], 0, 50)) ?>...
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
            
            <a class="dropdown-item text-center small text-gray-500" href="<?=NotificationRoutes::dashboard()?>">
                Ver todas las notificaciones
            </a>
        <?php endif; ?>
    </div>
</li>

<script src="assets/js/notifications.js"></script>
