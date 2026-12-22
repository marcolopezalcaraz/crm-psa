<?php
require_once __DIR__.'/../app/Notificaciones/NotificationRepository.php';
require_once __DIR__.'/../app/Notificaciones/NotificationService.php';
require_once __DIR__.'/../app/Notificaciones/NotificationRoutes.php';
require_once __DIR__.'/../app/Notificaciones/NotificationView.php';

function notification_service(PDO $pdo): NotificationService { return new NotificationService($pdo); }
