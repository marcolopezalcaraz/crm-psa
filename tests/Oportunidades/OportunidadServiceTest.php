<?php

require __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/oportunidades_module.php';

$clienteId = (int) $pdo->query("SELECT id FROM clientes WHERE estado='Activo' ORDER BY id LIMIT 1")->fetchColumn();
$servicioId = (int) $pdo->query('SELECT id FROM servicios ORDER BY id LIMIT 1')->fetchColumn();
if (!$clienteId || !$servicioId) throw new RuntimeException('La prueba necesita un cliente activo y un servicio.');

$post = [
    'tipo_cliente' => 'cliente_existente', 'cliente_id' => $clienteId,
    'titulo' => 'Oportunidad temporal ' . bin2hex(random_bytes(4)),
    'descripcion' => 'Prueba automática', 'servicios_seleccionados' => (string) $servicioId,
    'valor_moneda_origen' => '1000000', 'moneda' => 'PYG', 'tipo_cambio_usd_pyg' => '7000',
    'horas_presupuestadas' => '10', 'etapa' => 'Prospección', 'probabilidad' => '20',
    'fuente_oportunidad' => 'Referido', 'prioridad' => 'Media', 'notas' => '',
    'resumen' => '', 'recomendacion' => '', 'estado_seguimiento' => 'Activa',
];

$pdo->beginTransaction();
try {
    $service = oportunidades_service($pdo);
    $catalogos = oportunidades_controller($pdo)->datosAlta();
    foreach (['clientes', 'prospectos', 'usuarios'] as $catalogo) {
        if (!array_key_exists($catalogo, $catalogos)) throw new RuntimeException("Falta el catálogo {$catalogo}.");
    }
    $dashboard = oportunidades_controller($pdo)->datosDashboard();
    foreach (['total_oportunidades', 'oportunidades_abiertas', 'oportunidades_ganadas', 'oportunidades_perdidas',
        'valor_total', 'tasa_conversion', 'valor_promedio', 'pipeline_ventas', 'oportunidades_por_fuente',
        'oportunidades_por_responsable', 'oportunidades', 'oportunidades_por_vencer'] as $dato) {
        if (!array_key_exists($dato, $dashboard)) throw new RuntimeException("Falta el dato de dashboard {$dato}.");
    }
    foreach ([[false,false],[false,true],[true,false]] as [$historicas,$soloAdjunto]) {
        $propuestas=oportunidades_controller($pdo)->datosPropuestas($pdo,$historicas,$soloAdjunto);
        foreach(['total_propuesta','equivalente_pyg_total','cerradas_mes','cotizacion_usd_dia','propuestas_por_vencer','oportunidades'] as $dato) {
            if(!array_key_exists($dato,$propuestas)) throw new RuntimeException("Falta el dato de propuestas {$dato}.");
        }
    }

    $postCerrada=$post;
    $postCerrada['etapa']='Cerrado Ganado';
    $postCerrada['tipo_documento']='';
    $normalCerrada=$service->normalizar($postCerrada,['etapa'=>'Cerrado Ganado','fecha_cierre_real'=>'2026-08-01','motivo_perdida'=>null,'estado_seguimiento'=>'Activa']);
    if($normalCerrada['fecha_cierre_real']!=='2026-08-01')throw new RuntimeException('La edición no conserva la fecha de una oportunidad ya cerrada.');
    if($normalCerrada['tipo_documento']!=='otro')throw new RuntimeException('La edición sin documento no aplica el tipo predeterminado.');
    try{$service->normalizar($postCerrada,null);throw new RuntimeException('El alta permite cerrar una oportunidad sin fecha real.');}
    catch(InvalidArgumentException $esperada){}

    $marcaConversion='OPP-'.bin2hex(random_bytes(4));
    $pdo->prepare("INSERT INTO clientes_potenciales (ruc,nombre,empresa,estado,etapa_venta,fecha_contacto,ciudad,fuente_contacto,prioridad) VALUES (?,?,?,'Calificado','Propuesta',CURDATE(),'Asunción','Otro','Media')")
        ->execute([$marcaConversion,'Prospecto '.$marcaConversion,'Prospecto '.$marcaConversion]);
    $prospectoId=(int)$pdo->lastInsertId();
    $postConversion=$post;
    $postConversion['tipo_cliente']='prospecto';unset($postConversion['cliente_id']);$postConversion['cliente_potencial_id']=$prospectoId;
    $postConversion['titulo']='Conversión temporal '.$marcaConversion;$postConversion['etapa']='Cerrado Ganado';$postConversion['fecha_cierre_real']=date('Y-m-d');
    $oportunidadConversion=$service->crearDesdeFormulario($postConversion,[],0);
    $clienteConvertido=$service->convertirProspecto($oportunidadConversion,0);
    $estado=$pdo->prepare('SELECT estado FROM clientes_potenciales WHERE id=?');$estado->execute([$prospectoId]);
    if(!$clienteConvertido||$estado->fetchColumn()!=='Convertido')throw new RuntimeException('La conversión no completó el flujo esperado.');
    $serviciosConvertidos=$pdo->prepare('SELECT COUNT(*) FROM cliente_servicios WHERE cliente_id=?');$serviciosConvertidos->execute([$clienteConvertido]);
    if((int)$serviciosConvertidos->fetchColumn()!==1)throw new RuntimeException('La conversión no copió los servicios.');
    $auditoria=$pdo->prepare('SELECT notas FROM conversiones_prospecto_cliente WHERE oportunidad_id=?');$auditoria->execute([$oportunidadConversion]);
    if(strpos((string)$auditoria->fetchColumn(),'servicio(s) copiados')===false)throw new RuntimeException('La conversión no registró auditoría.');
    if(oportunidades_normalizar_ruc(' 800.123-4 ')!=='8001234')throw new RuntimeException('La normalización de RUC no es consistente.');
    $id = $service->crearDesdeFormulario($post, [], 0);
    $fila = oportunidades_repository($pdo)->buscarPorId($id);
    if (!$fila || $fila['titulo'] !== $post['titulo'] || $fila['etapa'] !== 'Prospección') {
        throw new RuntimeException('El alta no conservó los datos esperados.');
    }

    $post['titulo'] .= ' editada';
    $post['etapa'] = 'Propuesta';
    $post['probabilidad'] = '60';
    $service->actualizarDesdeFormulario($id, $post, [], 0);
    $fila = oportunidades_repository($pdo)->buscarPorId($id);
    if (!$fila || $fila['titulo'] !== $post['titulo'] || $fila['etapa'] !== 'Propuesta') {
        throw new RuntimeException('La edición no conservó los datos esperados.');
    }

    try { $service->eliminar(2147483647); throw new RuntimeException('Se eliminó una oportunidad inexistente.'); }
    catch (InvalidArgumentException $esperada) {}

    $tituloEliminado=$service->eliminar($id);
    if($tituloEliminado!==$post['titulo']||oportunidades_repository($pdo)->buscarPorId($id)) throw new RuntimeException('La eliminación no respetó el contrato.');
    $id=$service->crearDesdeFormulario($post,[],0);

    foreach ([
        array_merge($post, ['servicios_seleccionados' => '']),
        array_merge($post, ['tipo_cliente' => 'cliente_existente', 'cliente_id' => '']),
        array_merge($post, ['estado_seguimiento' => 'inventado']),
    ] as $invalido) {
        try { $service->crearDesdeFormulario($invalido, [], 0); throw new RuntimeException('Se aceptó un caso inválido.'); }
        catch (InvalidArgumentException $esperada) {}
    }

    $post['servicios_seleccionados'] = '2147483647';
    try { $service->crearDesdeFormulario($post, [], 0); throw new RuntimeException('Se esperaba un fallo relacionado.'); }
    catch (Throwable $esperada) {
        $stmt=$pdo->prepare('SELECT COUNT(*) FROM oportunidades WHERE titulo=?'); $stmt->execute([$post['titulo']]);
        if ((int)$stmt->fetchColumn() !== 1) throw new RuntimeException('El rollback interno alteró la oportunidad previa.');
    }
    echo "OportunidadService: OK\n";
} finally {
    if ($pdo->inTransaction()) $pdo->rollBack();
}
