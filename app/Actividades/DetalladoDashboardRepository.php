<?php
final class DetalladoDashboardRepository
{
    public function __construct(private PDO $pdo){}
    public function usuariosActivos():array{return$this->pdo->query('SELECT id,name FROM users WHERE activo=1 ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);}
    public function historial(string $mes,?int $usuarioId):array{$sql='SELECT h.*,u.name usuario_nombre FROM historial_dashboard_agente h JOIN users u ON u.id=h.usuario_id WHERE h.mes=?';$p=[$mes];if($usuarioId){$sql.=' AND h.usuario_id=?';$p[]=$usuarioId;}$s=$this->pdo->prepare($sql.' ORDER BY u.name');$s->execute($p);return$s->fetchAll(PDO::FETCH_ASSOC);}
    public function complementos(array $historial,string $mes):array{$desde=$mes.'-01';$hasta=date('Y-m-t',strtotime($desde));$mesN=(int)substr($mes,5,2);$anio=(int)substr($mes,0,4);$dias=[];$metas=[];$d=$this->pdo->prepare('SELECT DISTINCT DAY(fecha_actividad) FROM registros WHERE user_id=? AND fecha_actividad BETWEEN ? AND ?');$m=$this->pdo->prepare('SELECT * FROM historial_metas_alcanzadas WHERE user_id=? AND mes=? AND anio=?');foreach($historial as$item){$id=(int)$item['usuario_id'];$d->execute([$id,$desde,$hasta]);$dias[$id]=array_map('intval',$d->fetchAll(PDO::FETCH_COLUMN));$m->execute([$id,$mesN,$anio]);$metas[$id]=$m->fetch(PDO::FETCH_ASSOC)?:null;}return['dias'=>$dias,'metas'=>$metas];}
}
