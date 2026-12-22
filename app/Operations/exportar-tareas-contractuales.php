<?php
require_once dirname(__DIR__,2).'/includes/db.php';
require_once dirname(__DIR__,2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__,2).'/includes/contratos_module.php';
require_once dirname(__DIR__,2).'/includes/oportunidades_export_xlsx_helper.php';

$auth=new AuthMiddleware();$auth->requirePermission('contratos_asignaciones.view');$userId=(int)$auth->getUserId();
$stmt=$pdo->prepare("SELECT ca.titulo,e.titulo ejecucion,c.numero_contrato,cli.nombre cliente,
        GROUP_CONCAT(DISTINCT u.name ORDER BY ar.es_principal DESC,u.name SEPARATOR ', ') responsables,
        ca.fecha_inicio,ca.fecha_limite,ca.horas_estimadas,ca.estado,
        (SELECT COUNT(*) FROM registros r WHERE r.contrato_asignacion_id=ca.id) registros
    FROM contratos_asignaciones ca
    JOIN contratos_asignacion_responsables acceso ON acceso.asignacion_id=ca.id AND acceso.usuario_id=?
    JOIN contratos_asignacion_responsables ar ON ar.asignacion_id=ca.id
    JOIN users u ON u.id=ar.usuario_id
    JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id
    JOIN contratos c ON c.id=ca.contrato_id
    JOIN clientes cli ON cli.id=c.cliente_id
    WHERE ca.tipo='tarea'
    GROUP BY ca.id ORDER BY ca.fecha_limite IS NULL,ca.fecha_limite,ca.titulo");
$stmt->execute([$userId]);
$filas=[['Tarea','Ejecución','Contrato','Cliente','Responsables','Fecha inicio','Fecha vencimiento','Horas estimadas','Estado','Registros']];
foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as$f){$filas[]=[(string)$f['titulo'],(string)$f['ejecucion'],(string)$f['numero_contrato'],(string)$f['cliente'],(string)$f['responsables'],$f['fecha_inicio']?new PropuestasXlsxDate($f['fecha_inicio']):'',$f['fecha_limite']?new PropuestasXlsxDate($f['fecha_limite']):'',$f['horas_estimadas']!==null?(float)$f['horas_estimadas']:'',contratos_asignaciones_estado_label($f['estado']),(int)$f['registros']];}
$xlsx=new PropuestasSimpleXlsx();$xlsx->addSheet('Tareas contractuales',$filas);$xlsx->download('Mis_tareas_contractuales_'.date('Y-m-d').'.xlsx');
