<?php

$root = dirname(__DIR__, 2);
require_once $root.'/includes/db.php';
require_once $root.'/includes/auth_module.php';
require_once $root.'/includes/usuarios_module.php';
require_once $root.'/includes/security_module.php';

$errors = [];
$pdo->beginTransaction();
try {
    // Aislar la prueba sin alterar permanentemente la cuenta local protegida.
    $pdo->exec('UPDATE users SET es_super_admin = 0');
    $suffix = bin2hex(random_bytes(5));
    $insert = $pdo->prepare(
        "INSERT INTO users (name, email, password, debe_cambiar_password, rol, activo)
         VALUES (?, ?, ?, 0, 'admin', 1)"
    );
    $insert->execute(['Superadmin prueba 1', "superadmin-1-{$suffix}@example.test", password_hash('Temporal123', PASSWORD_DEFAULT)]);
    $firstId = (int)$pdo->lastInsertId();
    $insert->execute(['Superadmin prueba 2', "superadmin-2-{$suffix}@example.test", password_hash('Temporal123', PASSWORD_DEFAULT)]);
    $secondId = (int)$pdo->lastInsertId();

    $superService = super_admin_service($pdo);
    $superService->enable($firstId, null, 'test');
    $first = usuarios_repository($pdo)->buscar($firstId);
    if (empty($first['es_super_admin'])) $errors[] = 'No habilita la marca de superadministrador.';

    $authUser = auth_repository($pdo)->buscarPorId($firstId);
    if (empty($authUser['es_super_admin'])) $errors[] = 'Autenticación no recupera la marca de superadministrador.';

    $users = usuarios_service($pdo);
    try {
        $users->guardar([
            'usuario_id'=>$firstId,
            'name'=>'Intento admin común',
            'email'=>$first['email'],
            'rol'=>'admin',
            'departamento_id'=>'',
            'password'=>'',
        ], $secondId, false);
        $errors[] = 'Un administrador común pudo editar al superadministrador.';
    } catch (InvalidArgumentException $expected) {}

    try {
        $users->alternar($firstId, $secondId, false);
        $errors[] = 'Un administrador común pudo desactivar al superadministrador.';
    } catch (InvalidArgumentException $expected) {}

    try {
        $superService->disable($firstId, null, 'test');
        $errors[] = 'Permite retirar al último superadministrador activo.';
    } catch (InvalidArgumentException $expected) {}

    $superService->enable($secondId, $firstId, 'test');
    $superService->disable($firstId, $secondId, 'test');
    $first = usuarios_repository($pdo)->buscar($firstId);
    $second = usuarios_repository($pdo)->buscar($secondId);
    if (!empty($first['es_super_admin']) || empty($second['es_super_admin'])) {
        $errors[] = 'No transfiere correctamente la condición protegida entre administradores.';
    }

    $auditCount = (int)$pdo->query(
        "SELECT COUNT(*) FROM security_audit_logs WHERE target_user_id IN ({$firstId}, {$secondId})"
    )->fetchColumn();
    if ($auditCount < 4) $errors[] = 'No registra las operaciones sensibles en la auditoría.';
} catch (Throwable $error) {
    $errors[] = $error->getMessage();
} finally {
    if ($pdo->inTransaction()) $pdo->rollBack();
}

$view = file_get_contents($root.'/views/catalogos/usuarios.php');
if ($view === false || str_contains($view, 'name="es_super_admin"')) {
    $errors[] = 'La interfaz web permite asignar la condición de superadministrador.';
}
$command = file_get_contents($root.'/app/Commands/set_super_admin.php');
if ($command === false || !str_contains($command, "PHP_SAPI !== 'cli'")) {
    $errors[] = 'El comando de superadministrador no está restringido a CLI.';
}

if ($errors) {
    fwrite(STDERR, implode(PHP_EOL, $errors).PHP_EOL);
    exit(1);
}
echo "SuperAdminTest OK\n";
