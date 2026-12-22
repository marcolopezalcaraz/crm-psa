<?php

function oportunidades_normalizar_ruc(string $ruc): string {
    return strtoupper((string) preg_replace('/[^0-9a-z]/i', '', trim($ruc)));
}

function oportunidades_convertir_prospecto(PDO $pdo, int $oportunidadId, int $usuarioId): int {
    $propia = !$pdo->inTransaction();
    if ($propia) $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("SELECT o.*, cp.nombre, cp.empresa, cp.ruc, cp.email, cp.telefono, cp.direccion, cp.ciudad, cp.ente_id, cp.rubro_id, cp.estado prospecto_estado FROM oportunidades o INNER JOIN clientes_potenciales cp ON cp.id=o.cliente_potencial_id WHERE o.id=? FOR UPDATE");
        $stmt->execute([$oportunidadId]);
        $o = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$o) throw new RuntimeException('La oportunidad no está vinculada a un prospecto.');
        if ($o['etapa'] !== 'Cerrado Ganado') throw new RuntimeException('Solo se convierten oportunidades ganadas.');
        if ($o['prospecto_estado'] === 'Convertido') throw new RuntimeException('El prospecto ya fue convertido.');

        $yaConvertida = $pdo->prepare('SELECT cliente_id FROM conversiones_prospecto_cliente WHERE prospecto_id=? OR oportunidad_id=? LIMIT 1 FOR UPDATE');
        $yaConvertida->execute([$o['cliente_potencial_id'],$oportunidadId]);
        if ($yaConvertida->fetchColumn()) throw new RuntimeException('La oportunidad o el prospecto ya fueron convertidos.');

        $rucNormalizado = oportunidades_normalizar_ruc((string)$o['ruc']);
        if ($rucNormalizado === '') throw new RuntimeException('El prospecto no tiene un RUC válido para convertir.');
        $duplicado = $pdo->prepare("SELECT id FROM clientes WHERE UPPER(REPLACE(REPLACE(REPLACE(REPLACE(TRIM(ruc),'.',''),'-',''),' ',''),'/',''))=? LIMIT 1");
        $duplicado->execute([$rucNormalizado]);
        if ($duplicado->fetch()) throw new RuntimeException('Ya existe un cliente con el mismo RUC.');

        $ciudadId = null;
        if (!empty($o['ciudad'])) { $stCiudad=$pdo->prepare('SELECT id FROM ciudades WHERE LOWER(TRIM(nombre))=LOWER(TRIM(?)) LIMIT 1');$stCiudad->execute([$o['ciudad']]);$ciudadId=$stCiudad->fetchColumn()?:null; }
        $gerenteId = $o['responsable_id'] ?: ($usuarioId ?: null);
        $ins = $pdo->prepare("INSERT INTO clientes (nombre,ruc,email,telefono,direccion,contacto,ciudad_id,ente_id,rubro_id,gerente_id,estado) VALUES (?,?,?,?,?,?,?,?,?,?,'Activo')");
        $ins->execute([$o['nombre'],$o['ruc'],$o['email'],$o['telefono'],$o['direccion'],$o['nombre'],$ciudadId,$o['ente_id']??null,$o['rubro_id']??null,$gerenteId]);
        $clienteId = (int) $pdo->lastInsertId();

        $pdo->prepare('UPDATE oportunidades SET cliente_id=?, cliente_potencial_id=NULL WHERE id=?')->execute([$clienteId,$oportunidadId]);
        $pdo->prepare("UPDATE clientes_potenciales SET estado='Convertido', etapa_venta='Cierre' WHERE id=?")->execute([$o['cliente_potencial_id']]);
        $pdo->prepare("INSERT INTO contactos_cliente (cliente_id,tipo_entidad,nombre,cargo,email,telefono,canal_preferido,notas) SELECT ?, 'cliente', nombre,cargo,email,telefono,canal_preferido,notas FROM contactos_cliente WHERE cliente_id=? AND tipo_entidad='prospecto'")->execute([$clienteId,$o['cliente_potencial_id']]);
        $pdo->prepare('INSERT IGNORE INTO cliente_servicios (cliente_id,servicio_id) SELECT ?,servicio_id FROM oportunidades_servicios WHERE oportunidad_id=?')->execute([$clienteId,$oportunidadId]);

        $stCantidad=$pdo->prepare('SELECT COUNT(*) FROM cliente_servicios WHERE cliente_id=?');$stCantidad->execute([$clienteId]);$cantidadServicios=(int)$stCantidad->fetchColumn();
        $notaConversion='Cliente creado automáticamente desde oportunidad #'.$oportunidadId.'. Contactos y '.$cantidadServicios.' servicio(s) copiados.';
        $responsableConversion = $o['responsable_id'] ?: ($usuarioId ?: null);
        $pdo->prepare("INSERT INTO conversiones_prospecto_cliente (prospecto_id,cliente_id,oportunidad_id,responsable_id,fecha_conversion,valor_oportunidad,notas,tipo_conversion) VALUES (?,?,?,?,NOW(),?,?,'prospecto')")->execute([$o['cliente_potencial_id'],$clienteId,$oportunidadId,$responsableConversion,$o['valor_propuesto'],$notaConversion]);
        crm_registrar_historial_oportunidad($pdo,$oportunidadId,$o['etapa'],$o['etapa'],$usuarioId,$notaConversion);

        if ($propia) $pdo->commit();
        return $clienteId;
    } catch (Throwable $e) {
        if ($propia && $pdo->inTransaction()) $pdo->rollBack();
        throw $e;
    }
}
