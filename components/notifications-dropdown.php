<?php
require_once dirname(__DIR__).'/includes/notificaciones_module.php';
require_once dirname(__DIR__).'/app/Navigation/TopbarNavigation.php';
$current_user_id = (int)($auth->getUserId() ?? $user_id ?? 0);
$notificationRepository = new NotificationRepository($pdo);
$notificaciones_no_leidas = $current_user_id > 0 ? $notificationRepository->unreadForUser($current_user_id) : [];
$total_no_leidas = $current_user_id > 0 ? $notificationRepository->unreadCountForUser($current_user_id) : 0;
require dirname(__DIR__).'/views/navigation/notifications-dropdown.php';
