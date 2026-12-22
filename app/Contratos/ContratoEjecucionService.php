<?php
final class ContratoEjecucionService
{
    public function __construct(private PDO $pdo,private ContratoEjecucionRepository $repo){}
    public function crear(array $post,int $actor,string $nombre):int
    {
        $d=$this->normalizar($post);$d['estado']='planificada';$equipo=$this->validarParticipantes($d['contrato_id'],$post);if(!contratos_asignaciones_puede_gestionar_contrato($this->pdo,$actor,$nombre,$d['contrato_id']))throw new InvalidArgumentException('No tiene permiso para gestionar ese contrato.');$s=$this->pdo->prepare('SELECT c.estado,c.numero_contrato,cli.nombre cliente_nombre FROM contratos c JOIN clientes cli ON cli.id=c.cliente_id WHERE c.id=?');$s->execute([$d['contrato_id']]);$contrato=$s->fetch(PDO::FETCH_ASSOC);if(!$contrato||!contratos_asignaciones_contrato_es_vigente($contrato['estado']))throw new InvalidArgumentException('Solo se pueden crear ejecuciones en contratos vigentes.');$d['titulo']=$this->nombreAutomatico($contrato['numero_contrato'],$contrato['cliente_nombre']);$this->validar($d);$this->validarSuperposicion($d);$this->pdo->beginTransaction();try{$id=$this->repo->crear($d,$actor);$this->repo->sincronizarParticipantes($id,$d['contrato_id'],$equipo,$actor,$contrato['numero_contrato']);$this->pdo->commit();return$id;}catch(Throwable$e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw$e;}
    }
    public function actualizar(int $id,array $post,int $actor,string $nombre):void
    {
        $actual=$this->repo->buscar($id,true);
        if(!$actual)throw new InvalidArgumentException('Ejecución no encontrada.');
        if(!contratos_asignaciones_puede_gestionar_contrato($this->pdo,$actor,$nombre,(int)$actual['contrato_id']))throw new InvalidArgumentException('No tiene permiso para gestionar esta ejecución.');
        if(ContratoEjecucionConfig::cerrada($actual['estado'])&&($post['estado']??$actual['estado'])!==$actual['estado'])throw new InvalidArgumentException('Una ejecución cerrada no puede reabrirse desde este formulario.');
        $equipo=$this->validarParticipantes((int)$actual['contrato_id'],$post);
        $d=$this->normalizar(array_merge($post,['contrato_id'=>$actual['contrato_id']]));
        $d['titulo']=$this->nombreAutomatico($actual['numero_contrato'],$actual['cliente_nombre']);
        $this->validar($d);$this->validarSuperposicion($d,$id);
        $sePausa=$actual['estado']!=='pausada'&&$d['estado']==='pausada';
        $siguePausada=$actual['estado']==='pausada'&&$d['estado']==='pausada';
        $seReanuda=$actual['estado']==='pausada'&&$d['estado']!=='pausada';
        if(($sePausa||$siguePausada)&&$d['pausa_motivo']==='')throw new InvalidArgumentException('Indique el motivo de la pausa.');
        $actuales=$this->repo->participantesIds($id);sort($actuales);
        if(ContratoEjecucionConfig::cerrada($actual['estado'])&&$equipo!==$actuales)throw new InvalidArgumentException('No se pueden cambiar participantes de una ejecución cerrada.');
        $this->pdo->beginTransaction();
        try{
            $this->repo->sincronizarParticipantes($id,(int)$actual['contrato_id'],$equipo,$actor,$actual['numero_contrato']);
            $this->repo->actualizar($id,$d,$actor);
            if($sePausa)$this->repo->iniciarPausa($id,$d['pausa_motivo'],$actor);
            elseif($siguePausada)$this->repo->actualizarPausa($id,$d['pausa_motivo']);
            elseif($seReanuda)$this->repo->cerrarPausa($id,$actor);
            $this->pdo->commit();
        }catch(Throwable$e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw$e;}
    }
    private function validarParticipantes(int$contratoId,array$post):array{$ids=array_values(array_unique(array_filter(array_map('intval',(array)($post['usuarios_ejecucion']??[])))));if(!$ids)throw new InvalidArgumentException('Seleccione al menos un participante de la ejecución.');$permitidos=contratos_asignaciones_ids_usuarios_contrato($this->pdo,$contratoId);if(array_diff($ids,$permitidos))throw new InvalidArgumentException('Todos los participantes deben pertenecer al equipo asignado del contrato.');sort($ids);return$ids;}
    private function nombreAutomatico(string $contrato,string $cliente):string{return mb_substr(trim($contrato).' — '.trim($cliente),0,255);}
    private function normalizar(array $p):array{return['contrato_id'=>(int)($p['contrato_id']??0),'titulo'=>'','descripcion'=>trim((string)($p['descripcion']??''))?:null,'periodo_desde'=>!empty($p['periodo_desde'])?$p['periodo_desde']:null,'periodo_hasta'=>!empty($p['periodo_hasta'])?$p['periodo_hasta']:null,'estado'=>(string)($p['estado']??'planificada'),'pausa_motivo'=>trim((string)($p['pausa_motivo']??''))];}
    private function validar(array $d):void{if($d['contrato_id']<1||$d['titulo']==='')throw new InvalidArgumentException('El contrato es obligatorio.');if(!in_array($d['estado'],ContratoEjecucionConfig::ESTADOS,true))throw new InvalidArgumentException('Estado inválido.');if(!$d['periodo_desde']||!$d['periodo_hasta'])throw new InvalidArgumentException('Defina las fechas desde y hasta de la ejecución.');if($d['periodo_hasta']<$d['periodo_desde'])throw new InvalidArgumentException('La fecha hasta no puede ser anterior a la fecha desde.');}
    private function validarSuperposicion(array$d,?int$excluirId=null):void{if($this->repo->tieneSuperposicion($d['contrato_id'],$d['periodo_desde'],$d['periodo_hasta'],$excluirId))throw new InvalidArgumentException('El período se superpone con otra ejecución del contrato. Ajuste las fechas antes de continuar.');}
}
