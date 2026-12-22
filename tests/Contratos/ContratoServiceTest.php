<?php
$root=dirname(__DIR__,2);require_once $root.'/includes/db.php';require_once $root.'/includes/contratos_module.php';
$service=contratos_service($pdo);$repo=new ContratoRepository($pdo);$errors=[];
$normal=$service->normalizar(['cliente_id'=>'2','ejercicio'=>'2026','area_negocio'=>'Auditoria','moneda'=>'PYG','valor_contratado'=>'1.250.000','fecha_inicio'=>'2026-01-01','fecha_fin_estimada'=>'2026-12-31','estado'=>'vigente','prioridad'=>'Alta','responsable_id'=>'3','equipo_asignado'=>['3','4','4'],'servicios'=>['1','2','2']]);
if($normal['valor_contratado']!==1250000.0)$errors[]='No normaliza monto local';if($normal['equipo_asignado']!==[3,4])$errors[]='No normaliza equipo';if($normal['servicios']!==[1,2])$errors[]='No normaliza servicios';
$validator=new ContratoValidator();try{$x=$normal;$x['fecha_fin_estimada']='2025-01-01';$validator->validar($x);$errors[]='Acepta rango de fechas invertido';}catch(InvalidArgumentException $e){}
$id=(int)$pdo->query('SELECT id FROM contratos ORDER BY id LIMIT 1')->fetchColumn();if($id&&$repo->buscar($id)===null)$errors[]='No encuentra contrato existente';
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "ContratoService: OK\n";
