<?php

require dirname(__DIR__, 2).'/includes/db.php';
require dirname(__DIR__, 2).'/includes/RBACManager.php';

$pdo->beginTransaction();

try {
    $before = (int) $pdo->query('SELECT COUNT(*) FROM access_logs')->fetchColumn();
    $rbac = new RBACManager($pdo, 1, 'admin');
    $rbac->requirePermission('dashboard.view');
    $after = (int) $pdo->query('SELECT COUNT(*) FROM access_logs')->fetchColumn();

    if ($after !== $before + 1) {
        throw new RuntimeException('El intento de acceso no se registró en access_logs.');
    }

    echo "RbacAccessLogTest OK\n";
} finally {
    $pdo->rollBack();
}
