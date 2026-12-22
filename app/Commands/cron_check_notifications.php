<?php
/**
 * Alias histórico. El procesamiento canónico vive en cron_notificaciones.php.
 * No programe ambos archivos en crontab.
 */
require __DIR__.'/cron_notificaciones.php';
