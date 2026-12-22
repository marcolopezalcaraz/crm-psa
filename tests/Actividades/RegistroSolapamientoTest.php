<?php

$root = dirname(__DIR__, 2);
require_once $root.'/includes/db.php';
require_once $root.'/includes/actividades_module.php';

$userId = (int) $pdo->query('SELECT id FROM users WHERE activo=1 ORDER BY id LIMIT 1')->fetchColumn();
$clienteId = (int) $pdo->query('SELECT id FROM clientes ORDER BY id LIMIT 1')->fetchColumn();
$departamentoId = (int) $pdo->query('SELECT id FROM departamentos ORDER BY id LIMIT 1')->fetchColumn();
$actividadId = (int) $pdo->query('SELECT id FROM actividades ORDER BY id LIMIT 1')->fetchColumn();

if (!$userId || !$clienteId || !$departamentoId || !$actividadId) {
    fwrite(STDERR, "No hay datos base para probar solapamientos.\n");
    exit(1);
}

$fecha = '2099-01-15';
$pdo->beginTransaction();
try {
    bloquearUsuarioParaRegistro($pdo, $userId);
    $insert = $pdo->prepare('INSERT INTO registros
        (fecha_actividad,cliente_id,departamento_id,actividad_id,ejercicio_anio,hora_inicio,hora_fin,user_id)
        VALUES (?,?,?,?,?,?,?,?)');
    $insert->execute([$fecha,$clienteId,$departamentoId,$actividadId,2099,'09:00','10:00',$userId]);

    try {
        validarHorarioDisponibleRegistro($pdo, $userId, $fecha, '09:30', '10:30');
        throw new RuntimeException('Permitió una actividad superpuesta.');
    } catch (InvalidArgumentException $e) {
        if (!str_contains($e->getMessage(), 'superpone')) {
            throw new RuntimeException('El mensaje de solapamiento es incorrecto.');
        }
    }

    validarHorarioDisponibleRegistro($pdo, $userId, $fecha, '10:00', '11:00');
    echo "RegistroSolapamiento: OK\n";
    $pdo->rollBack();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, $e->getMessage()."\n");
    exit(1);
}
