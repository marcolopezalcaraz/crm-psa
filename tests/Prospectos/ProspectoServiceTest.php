<?php

require __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/crm_flujo_helper.php';
require_once __DIR__ . '/../../includes/prospectos_module.php';

$servicioId = (int) $pdo->query('SELECT id FROM servicios WHERE activo = 1 ORDER BY id LIMIT 1')->fetchColumn();
if (!$servicioId) {
    throw new RuntimeException('La prueba necesita al menos un servicio activo.');
}

$marca = bin2hex(random_bytes(5));
$datos = [
    'ruc' => 'TEST-' . $marca,
    'empresa' => 'Prospecto temporal ' . $marca,
    'email' => 'temporal@example.test',
    'telefono' => '0000',
    'direccion' => 'Temporal',
    'ciudad' => 'Asunción',
    'fuente_contacto' => 'Otro',
    'fecha_contacto' => date('Y-m-d'),
    'estado' => 'Nuevo',
    'prioridad' => 'Media',
    'servicios' => [$servicioId],
    'contactos_nombre' => ['Contacto temporal'],
    'contactos_email' => ['contacto@example.test'],
];

$pdo->beginTransaction();
try {
    $service = prospectos_service($pdo);
    $id = $service->crearDesdeFormulario($datos);
    $creado = $pdo->prepare('SELECT empresa, etapa_venta FROM clientes_potenciales WHERE id = ?');
    $creado->execute([$id]);
    $fila = $creado->fetch(PDO::FETCH_ASSOC);
    if (!$fila || $fila['empresa'] !== $datos['empresa'] || $fila['etapa_venta'] !== 'Prospección') {
        throw new RuntimeException('El alta no conservó los datos esperados.');
    }

    $datos['empresa'] = 'Prospecto actualizado ' . $marca;
    $datos['estado'] = 'Calificado';
    $service->actualizarDesdeFormulario($id, $datos);
    $actualizado = $pdo->prepare('SELECT empresa, etapa_venta FROM clientes_potenciales WHERE id = ?');
    $actualizado->execute([$id]);
    $fila = $actualizado->fetch(PDO::FETCH_ASSOC);
    if (!$fila || $fila['empresa'] !== $datos['empresa'] || $fila['etapa_venta'] !== 'Propuesta') {
        throw new RuntimeException('La edición no conservó las reglas esperadas.');
    }

    $casosInvalidos = [
        'sin servicios' => array_merge($datos, ['servicios' => []]),
        'conversión manual' => array_merge($datos, ['estado' => 'Convertido']),
    ];
    foreach ($casosInvalidos as $nombreCaso => $caso) {
        try {
            $service->crearDesdeFormulario($caso);
            throw new RuntimeException("La validación permitió el caso: {$nombreCaso}");
        } catch (InvalidArgumentException $esperada) {
            // Resultado esperado.
        }
    }

    try {
        $service->crearDesdeFormulario($datos);
        throw new RuntimeException('La validación permitió un RUC duplicado.');
    } catch (InvalidArgumentException $esperada) {
        // Resultado esperado.
    }

    try {
        $service->actualizarDesdeFormulario(2147483647, $datos);
        throw new RuntimeException('La edición aceptó un prospecto inexistente.');
    } catch (InvalidArgumentException $esperada) {
        // Resultado esperado.
    }

    $pdo->prepare("UPDATE clientes_potenciales SET estado='Convertido' WHERE id=?")->execute([$id]);
    try {
        $service->eliminar($id, 'ELIMINAR');
        throw new RuntimeException('La eliminación permitió borrar un convertido.');
    } catch (InvalidArgumentException $esperada) {
        // Resultado esperado.
    }
    $pdo->prepare("UPDATE clientes_potenciales SET estado='Calificado' WHERE id=?")->execute([$id]);

    $datosFallo = $datos;
    $datosFallo['ruc'] = 'TEST-ROLLBACK-' . $marca;
    $datosFallo['servicios'] = [2147483647];
    try {
        $service->crearDesdeFormulario($datosFallo);
        throw new RuntimeException('La prueba esperaba un fallo de servicio relacionado.');
    } catch (Throwable $esperada) {
        $verificarRollback = $pdo->prepare('SELECT COUNT(*) FROM clientes_potenciales WHERE ruc=?');
        $verificarRollback->execute([$datosFallo['ruc']]);
        if ((int) $verificarRollback->fetchColumn() !== 0) {
            throw new RuntimeException('El rollback dejó el prospecto parcialmente creado.');
        }
    }

    $catalogos = prospectos_controller($pdo)->datosAlta();
    foreach (['servicios','responsables','ciudades','entes','rubros','clientes_referencia','usuarios_referidos'] as $catalogo) {
        if (!array_key_exists($catalogo, $catalogos)) {
            throw new RuntimeException("Falta el catálogo {$catalogo}.");
        }
    }

    try {
        $service->eliminar($id, 'texto incorrecto');
        throw new RuntimeException('La eliminación aceptó una confirmación incorrecta.');
    } catch (InvalidArgumentException $esperada) {
        // Resultado esperado.
    }

    $service->eliminar($id, 'ELIMINAR');
    $existeEliminado = $pdo->prepare('SELECT COUNT(*) FROM clientes_potenciales WHERE id = ?');
    $existeEliminado->execute([$id]);
    if ((int) $existeEliminado->fetchColumn() !== 0) {
        throw new RuntimeException('El servicio no eliminó el prospecto elegible.');
    }

    echo "ProspectoService: OK\n";
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}
