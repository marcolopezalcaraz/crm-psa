<?php
final class ContratoConsultaRepository
{
    public function __construct(private PDO $pdo){}
    public function dashboard(array $get,?int $responsibleScope=null):array
    {
        $map=['cliente'=>'c.cliente_id','responsable'=>'c.responsable_id','estado'=>'c.estado','moneda'=>'c.moneda','ejercicio'=>'c.ejercicio'];$where=[];$params=[];$filtros=[];
        if($responsibleScope!==null){$where[]='c.responsable_id=?';$params[]=$responsibleScope;}
        foreach($map as $key=>$col)if(isset($get[$key])&&$get[$key]!==''){$where[]="{$col}=?";$params[]=$get[$key];$filtros[$key]=$get[$key];}
        $sql='SELECT c.*,cli.nombre nombre_cliente,u.name nombre_responsable,DATEDIFF(c.fecha_fin_estimada,CURDATE()) dias_restantes FROM contratos c LEFT JOIN clientes cli ON cli.id=c.cliente_id LEFT JOIN users u ON u.id=c.responsable_id'.($where?' WHERE '.implode(' AND ',$where):'').' ORDER BY c.fecha_creacion DESC';
        $s=$this->pdo->prepare($sql);$s->execute($params);
        $metricWhere=$responsibleScope!==null?' WHERE responsable_id=?':'';
        $ks=$this->pdo->prepare("SELECT COUNT(*) total,SUM(estado='vigente') vigentes,SUM(estado='finalizado') finalizados,SUM(estado='vencido') vencidos,SUM(estado='cancelado') cancelados,SUM(moneda='PYG') total_pyg,SUM(moneda='USD') total_usd,COALESCE(SUM(CASE WHEN moneda='PYG' AND estado<>'cancelado' THEN valor_contratado ELSE 0 END),0) valor_total_pyg,COALESCE(SUM(CASE WHEN moneda='USD' AND estado<>'cancelado' THEN valor_contratado ELSE 0 END),0) valor_total_usd FROM contratos{$metricWhere}");$ks->execute($responsibleScope!==null?[$responsibleScope]:[]);$k=$ks->fetch(PDO::FETCH_ASSOC);
        $catalogWhere=$responsibleScope!==null?' WHERE responsable_id='.(int)$responsibleScope:'';
        return['filtros'=>$filtros,'contratos'=>$s->fetchAll(PDO::FETCH_ASSOC),'clientes'=>$this->todos('SELECT id,nombre FROM clientes'.($responsibleScope!==null?' WHERE gerente_id='.(int)$responsibleScope:'').' ORDER BY nombre'),'responsables'=>$this->todos("SELECT id,name FROM users WHERE rol IN ('admin','agente')".($responsibleScope!==null?' AND id='.(int)$responsibleScope:'').' ORDER BY name'),'ejercicios'=>$this->todos('SELECT DISTINCT ejercicio FROM contratos'.$catalogWhere.' ORDER BY ejercicio DESC'),'estados'=>ContratoConfig::ESTADOS,'monedas'=>['PYG'=>'Guaraníes (₲)','USD'=>'Dólares ($)'],'total'=>(int)$k['total'],'vigentes'=>(int)$k['vigentes'],'finalizados'=>(int)$k['finalizados'],'vencidos'=>(int)$k['vencidos'],'cancelados'=>(int)$k['cancelados'],'total_pyg'=>(int)$k['total_pyg'],'total_usd'=>(int)$k['total_usd'],'valor_total_pyg'=>(float)$k['valor_total_pyg'],'valor_total_usd'=>(float)$k['valor_total_usd']];
    }
    public function detalle(int $id,?int $responsibleScope=null):?array
    {
        $scopeSql=$responsibleScope!==null?' AND c.responsable_id=?':'';$params=[$id];if($responsibleScope!==null)$params[]=$responsibleScope;
        $s=$this->pdo->prepare('SELECT c.*,cli.nombre cliente_nombre,cli.ruc cliente_ruc,cli.email cliente_email,cli.telefono cliente_telefono,u.name responsable_nombre,u.email responsable_email,o.titulo oportunidad_titulo FROM contratos c LEFT JOIN clientes cli ON cli.id=c.cliente_id LEFT JOIN users u ON u.id=c.responsable_id LEFT JOIN oportunidades o ON o.id=c.oportunidad_id WHERE c.id=?'.$scopeSql);$s->execute($params);$c=$s->fetch(PDO::FETCH_ASSOC);if(!$c)return null;
        $sv=$this->pdo->prepare('SELECT cs.servicio_id,s.nombre servicio_nombre,s.categoria servicio_categoria,cat.nombre categoria_nombre FROM contratos_servicios cs JOIN servicios s ON s.id=cs.servicio_id LEFT JOIN categoria cat ON cat.id=s.categoria_id WHERE cs.contrato_id=? ORDER BY cat.nombre,s.nombre');$sv->execute([$id]);$equipo=[];$ids=json_decode($c['equipo_asignado']??'[]',true)?:[];if($ids){$ph=implode(',',array_fill(0,count($ids),'?'));$u=$this->pdo->prepare("SELECT id,name,email FROM users WHERE id IN ({$ph}) ORDER BY name");$u->execute(array_map('intval',$ids));$equipo=$u->fetchAll(PDO::FETCH_ASSOC);}
        $activas=0;if($this->tablaExiste('contratos_asignaciones')){$a=$this->pdo->prepare("SELECT COUNT(*) FROM contratos_asignaciones WHERE contrato_id=? AND estado IN ('pendiente','en_progreso')");$a->execute([$id]);$activas=(int)$a->fetchColumn();}
        return['contrato'=>$c,'servicios_contrato'=>$sv->fetchAll(PDO::FETCH_ASSOC),'equipo_asignado'=>$equipo,'asignaciones_activas_count'=>$activas];
    }
    private function todos(string $sql):array{return$this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);}
    private function tablaExiste(string $t):bool{$s=$this->pdo->prepare('SELECT 1 FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name=?');$s->execute([$t]);return(bool)$s->fetchColumn();}
}
