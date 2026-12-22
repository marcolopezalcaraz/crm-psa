<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__).'/includes/db.php';
require_once dirname(__DIR__).'/includes/contratos_module.php';
require_once dirname(__DIR__).'/includes/contratos_asignaciones_notificaciones_helper.php';

$hoy=date('Y-m-d');
$diasAnticipacion=max(1,min(30,(int)(getenv('CONTRATOS_ALERTAS_DIAS')?:3)));
$stmt=$pdo->prepare("SELECT ca.id asignacion_id,ca.titulo,ca.fecha_limite,ca.estado,
        c.numero_contrato,cli.nombre cliente_nombre,u.id usuario_id,u.name usuario_nombre,u.email usuario_email,
        DATEDIFF(ca.fecha_limite,CURDATE()) dias
    FROM contratos_asignaciones ca
    JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id AND e.estado<>'pausada'
    JOIN contratos c ON c.id=ca.contrato_id
    JOIN clientes cli ON cli.id=c.cliente_id
    JOIN contratos_asignacion_responsables ar ON ar.asignacion_id=ca.id
    JOIN users u ON u.id=ar.usuario_id AND u.activo=1
    WHERE ca.tipo='tarea' AND ca.estado NOT IN('completada','cancelada')
      AND ca.fecha_limite IS NOT NULL AND ca.fecha_limite<=DATE_ADD(CURDATE(),INTERVAL {$diasAnticipacion} DAY)
    ORDER BY ca.fecha_limite,u.name");
$stmt->execute();
$insert=$pdo->prepare("INSERT IGNORE INTO contratos_asignacion_alertas_email(asignacion_id,usuario_id,tipo,fecha_referencia) VALUES(?,?,?,?)");
$estadoAlerta=$pdo->prepare("SELECT estado,intentos FROM contratos_asignacion_alertas_email WHERE asignacion_id=? AND usuario_id=? AND tipo=? AND fecha_referencia=?");
$marcar=$pdo->prepare("UPDATE contratos_asignacion_alertas_email SET estado=?,intentos=intentos+1,ultimo_error=?,enviado_at=? WHERE asignacion_id=? AND usuario_id=? AND tipo=? AND fecha_referencia=?");
$enviadas=0;$fallidas=0;
foreach($stmt->fetchAll(PDO::FETCH_ASSOC) as$f){
    $dias=(int)$f['dias'];$tipo=$dias<0?'vencida':($dias===0?'vence_hoy':'proxima');
    $insert->execute([(int)$f['asignacion_id'],(int)$f['usuario_id'],$tipo,$hoy]);
    if($insert->rowCount()===0){$estadoAlerta->execute([(int)$f['asignacion_id'],(int)$f['usuario_id'],$tipo,$hoy]);$previa=$estadoAlerta->fetch(PDO::FETCH_ASSOC);if(!$previa||$previa['estado']==='enviada'||(int)$previa['intentos']>=3)continue;}
    $titulo=$tipo==='vencida'?'Tarea contractual vencida':($tipo==='vence_hoy'?'Tarea contractual vence hoy':'Tarea contractual próxima a vencer');
    $fecha=date('d/m/Y',strtotime($f['fecha_limite']));
    $url=contratos_asignaciones_notificacion_url_usuario();
    $resultado=contratos_asignaciones_notificacion_enviar_email_destinatario(
        (string)$f['usuario_email'],
        (string)$f['usuario_nombre'],
        '[Russell Bedford CRM] '.$titulo.' — '.$f['titulo'],
        '',
        '',
        'contratos/vencimiento-tarea',
        [
            'nombre'=>(string)$f['usuario_nombre'],
            'titulo_aviso'=>$titulo,
            'tipo'=>$tipo,
            'tarea'=>(string)$f['titulo'],
            'contrato'=>(string)$f['numero_contrato'],
            'cliente'=>(string)$f['cliente_nombre'],
            'fecha_limite'=>$fecha,
            'url'=>$url,
        ]
    );
    $estado=$resultado['enviado']?'enviada':'fallida';
    $marcar->execute([$estado,$resultado['error'],$resultado['enviado']?date('Y-m-d H:i:s'):null,(int)$f['asignacion_id'],(int)$f['usuario_id'],$tipo,$hoy]);
    $resultado['enviado']?$enviadas++:$fallidas++;
}
echo "Alertas enviadas: {$enviadas}; fallidas: {$fallidas}.\n";
exit($fallidas?1:0);
