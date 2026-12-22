<?php
final class ContratoEjecucionRepository
{
    public function __construct(private PDO $pdo){}
    public function existeParaContrato(int $contratoId):bool{$s=$this->pdo->prepare('SELECT 1 FROM contratos_ejecuciones WHERE contrato_id=? LIMIT 1');$s->execute([$contratoId]);return(bool)$s->fetchColumn();}
    public function listarContrato(int $contratoId):array
    {
        $s=$this->pdo->prepare("SELECT e.*,u.name creador_nombre,(SELECT COUNT(*) FROM contratos_asignaciones ca WHERE ca.ejecucion_id=e.id AND ca.tipo='acceso' AND ca.estado IN ('pendiente','en_progreso')) participantes_total,(SELECT COUNT(*) FROM contratos_asignaciones ca WHERE ca.ejecucion_id=e.id AND ca.tipo='tarea' AND ca.estado NOT IN ('completada','cancelada')) tareas_activas,(SELECT p.motivo FROM contratos_ejecuciones_pausas p WHERE p.ejecucion_id=e.id AND p.reanudada_at IS NULL ORDER BY p.id DESC LIMIT 1) pausa_motivo,(SELECT p.pausada_at FROM contratos_ejecuciones_pausas p WHERE p.ejecucion_id=e.id AND p.reanudada_at IS NULL ORDER BY p.id DESC LIMIT 1) pausada_at FROM contratos_ejecuciones e JOIN users u ON u.id=e.created_by WHERE e.contrato_id=? ORDER BY e.created_at,e.id");
        $s->execute([$contratoId]);
        $filas=$s->fetchAll(PDO::FETCH_ASSOC);
        foreach($filas as$i=>&$fila){$fila['orden_ejecucion']=$i+1;$fila['etiqueta_ejecucion']=$i===0?'Ejecución principal':'Ejecución adicional #'.$i;}
        unset($fila);
        return$filas;
    }
    public function tieneSuperposicion(int $contratoId,string $desde,string $hasta,?int $excluirId=null):bool
    {
        $sql="SELECT 1 FROM contratos_ejecuciones WHERE contrato_id=? AND estado<>'cancelada' AND periodo_desde IS NOT NULL AND periodo_hasta IS NOT NULL AND periodo_desde<=? AND periodo_hasta>=?";
        $params=[$contratoId,$hasta,$desde];
        if($excluirId!==null){$sql.=' AND id<>?';$params[]=$excluirId;}
        $sql.=' LIMIT 1';$s=$this->pdo->prepare($sql);$s->execute($params);return(bool)$s->fetchColumn();
    }
    public function buscar(int $id,bool $lock=false):?array
    {
        $s=$this->pdo->prepare("SELECT e.*,c.numero_contrato,c.estado contrato_estado,c.responsable_id contrato_responsable_id,cli.nombre cliente_nombre,u.name creador_nombre,(SELECT COUNT(*) FROM contratos_ejecuciones e2 WHERE e2.contrato_id=e.contrato_id AND (e2.created_at<e.created_at OR (e2.created_at=e.created_at AND e2.id<=e.id))) orden_ejecucion,(SELECT p.motivo FROM contratos_ejecuciones_pausas p WHERE p.ejecucion_id=e.id AND p.reanudada_at IS NULL ORDER BY p.id DESC LIMIT 1) pausa_motivo,(SELECT p.pausada_at FROM contratos_ejecuciones_pausas p WHERE p.ejecucion_id=e.id AND p.reanudada_at IS NULL ORDER BY p.id DESC LIMIT 1) pausada_at,(SELECT up.name FROM contratos_ejecuciones_pausas p JOIN users up ON up.id=p.pausada_por WHERE p.ejecucion_id=e.id AND p.reanudada_at IS NULL ORDER BY p.id DESC LIMIT 1) pausada_por_nombre FROM contratos_ejecuciones e JOIN contratos c ON c.id=e.contrato_id JOIN clientes cli ON cli.id=c.cliente_id JOIN users u ON u.id=e.created_by WHERE e.id=?".($lock?' FOR UPDATE':''));
        $s->execute([$id]);$fila=$s->fetch(PDO::FETCH_ASSOC)?:null;
        if($fila)$fila['etiqueta_ejecucion']=(int)$fila['orden_ejecucion']===1?'Ejecución principal':'Ejecución adicional #'.((int)$fila['orden_ejecucion']-1);
        return$fila;
    }
    public function crear(array $d,int $actor):int{$s=$this->pdo->prepare('INSERT INTO contratos_ejecuciones(contrato_id,titulo,descripcion,periodo_desde,periodo_hasta,estado,created_by) VALUES(?,?,?,?,?,?,?)');$s->execute([$d['contrato_id'],$d['titulo'],$d['descripcion'],$d['periodo_desde'],$d['periodo_hasta'],$d['estado'],$actor]);return(int)$this->pdo->lastInsertId();}
    public function actualizar(int $id,array $d,int $actor):void{$cerrada=ContratoEjecucionConfig::cerrada($d['estado']);$s=$this->pdo->prepare('UPDATE contratos_ejecuciones SET titulo=?,descripcion=?,periodo_desde=?,periodo_hasta=?,estado=?,closed_by=?,closed_at=? WHERE id=?');$s->execute([$d['titulo'],$d['descripcion'],$d['periodo_desde'],$d['periodo_hasta'],$d['estado'],$cerrada?$actor:null,$cerrada?date('Y-m-d H:i:s'):null,$id]);}
    public function iniciarPausa(int$id,string$motivo,int$actor):void{$s=$this->pdo->prepare('INSERT INTO contratos_ejecuciones_pausas(ejecucion_id,motivo,pausada_por)VALUES(?,?,?)');$s->execute([$id,$motivo,$actor]);}
    public function actualizarPausa(int$id,string$motivo):void{$s=$this->pdo->prepare('UPDATE contratos_ejecuciones_pausas SET motivo=? WHERE ejecucion_id=? AND reanudada_at IS NULL ORDER BY id DESC LIMIT 1');$s->execute([$motivo,$id]);}
    public function cerrarPausa(int$id,int$actor):void{$s=$this->pdo->prepare('UPDATE contratos_ejecuciones_pausas SET reanudada_por=?,reanudada_at=NOW() WHERE ejecucion_id=? AND reanudada_at IS NULL ORDER BY id DESC LIMIT 1');$s->execute([$actor,$id]);}
    public function asignaciones(int $id):array{return $this->participantes($id);}
    public function participantes(int $id):array{$s=$this->pdo->prepare("SELECT ca.*,u.name usuario_nombre,(SELECT COUNT(*) FROM registros r WHERE r.contrato_asignacion_id=ca.id) registros_total FROM contratos_asignaciones ca JOIN users u ON u.id=ca.usuario_id WHERE ca.ejecucion_id=? AND ca.tipo='acceso' ORDER BY u.name");$s->execute([$id]);return$s->fetchAll(PDO::FETCH_ASSOC);}
    public function tareas(int $id):array{$s=$this->pdo->prepare("SELECT ca.*,tc.nombre tarea_catalogo_nombre,a.descripcion actividad_nombre,(SELECT COUNT(*) FROM registros r WHERE r.contrato_asignacion_id=ca.id) registros_total,(SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin))/60,0) FROM registros r WHERE r.contrato_asignacion_id=ca.id AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL) horas_reales,GROUP_CONCAT(DISTINCT u.name ORDER BY ar.es_principal DESC,u.name SEPARATOR ', ') responsables_nombres FROM contratos_asignaciones ca LEFT JOIN contratos_tareas_catalogo tc ON tc.id=ca.tarea_catalogo_id LEFT JOIN actividades a ON a.id=ca.actividad_id LEFT JOIN contratos_asignacion_responsables ar ON ar.asignacion_id=ca.id LEFT JOIN users u ON u.id=ar.usuario_id WHERE ca.ejecucion_id=? AND ca.tipo='tarea' GROUP BY ca.id ORDER BY ca.fecha_limite IS NULL,ca.fecha_limite,ca.created_at");$s->execute([$id]);return$s->fetchAll(PDO::FETCH_ASSOC);}
    public function registros(int $id):array{$s=$this->pdo->prepare("SELECT r.*,u.name usuario_nombre,COALESCE(a.descripcion,ca.titulo) actividad_nombre,d.nombre departamento_nombre FROM registros r JOIN contratos_asignaciones ca ON ca.id=r.contrato_asignacion_id JOIN users u ON u.id=r.user_id LEFT JOIN actividades a ON a.id=r.actividad_id LEFT JOIN departamentos d ON d.id=r.departamento_id WHERE ca.ejecucion_id=? ORDER BY r.fecha_actividad DESC,r.hora_inicio DESC,r.id DESC");$s->execute([$id]);return$s->fetchAll(PDO::FETCH_ASSOC);}
    public function participantesIds(int $id):array{$s=$this->pdo->prepare("SELECT usuario_id FROM contratos_asignaciones WHERE ejecucion_id=? AND tipo='acceso' AND estado IN ('pendiente','en_progreso')");$s->execute([$id]);return array_map('intval',$s->fetchAll(PDO::FETCH_COLUMN));}
    public function sincronizarParticipantes(int $ejecucionId,int $contratoId,array $usuarios,int $actor,string $numeroContrato):void
    {
        $actual=$this->pdo->prepare("SELECT id,usuario_id,estado FROM contratos_asignaciones WHERE ejecucion_id=? AND tipo='acceso'");$actual->execute([$ejecucionId]);$porUsuario=[];foreach($actual->fetchAll(PDO::FETCH_ASSOC)as$f)$porUsuario[(int)$f['usuario_id']]=$f;
        $nombres=$this->pdo->prepare('SELECT id,name FROM users WHERE id IN ('.implode(',',array_fill(0,count($usuarios),'?')).')');$nombres->execute($usuarios);$map=[];foreach($nombres->fetchAll(PDO::FETCH_ASSOC)as$u)$map[(int)$u['id']]=$u['name'];
        foreach($usuarios as$usuarioId){if(isset($porUsuario[$usuarioId])){$this->pdo->prepare("UPDATE contratos_asignaciones SET estado='en_progreso',cancelacion_horas=NULL WHERE id=?")->execute([$porUsuario[$usuarioId]['id']]);continue;}$this->pdo->prepare("INSERT INTO contratos_asignaciones(contrato_id,ejecucion_id,tipo,usuario_id,actividad_id,titulo,descripcion,horas_estimadas,fecha_limite,estado,asignado_por)VALUES(?,?,'acceso',?,NULL,?,'Participante habilitado para registrar actividades en la ejecución.',NULL,NULL,'en_progreso',?)")->execute([$contratoId,$ejecucionId,$usuarioId,$numeroContrato.' | '.($map[$usuarioId]??'Usuario'),$actor]);$asignacionId=(int)$this->pdo->lastInsertId();$this->pdo->prepare('INSERT IGNORE INTO contratos_asignacion_responsables(asignacion_id,usuario_id,es_principal,asignado_por)VALUES(?,?,1,?)')->execute([$asignacionId,$usuarioId,$actor]);}
        foreach($porUsuario as$usuarioId=>$fila)if(!in_array($usuarioId,$usuarios,true))$this->pdo->prepare("UPDATE contratos_asignaciones SET estado='cancelada',cancelacion_horas='mantener' WHERE id=?")->execute([$fila['id']]);
    }
}
