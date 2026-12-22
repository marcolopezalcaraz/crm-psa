<?php
final class ContratoService
{
    public function __construct(private PDO $pdo,private ContratoRepository $repo,private ContratoValidator $validator,private ContratoEjecucionRepository $ejecuciones){}
    public function crear(array $post,?string $archivo,int $actorId):int
    {
        $d=$this->normalizar($post);$d['archivo_pdf']=$archivo;$this->validarReferencias($d);contratos_secuencia_ensure_table($this->pdo);contratos_ensure_area_negocio_column($this->pdo);
        return$this->tx(function()use(&$d,$actorId){$d['numero_contrato']=contratos_generar_numero_contrato($this->pdo,$d['ejercicio'],$d['area_negocio']);if($this->repo->numeroExiste($d['numero_contrato']))$d['numero_contrato']=contratos_generar_numero_contrato($this->pdo,$d['ejercicio'],$d['area_negocio']);$id=$this->repo->crear($d);$this->repo->reemplazarServicios($id,$d['servicios']);cliente_servicios_sincronizar_desde_ids($this->pdo,$d['cliente_id'],$d['servicios']);$this->crearEjecucionPrincipalSiCorresponde($id,$d,$actorId);return$id;});
    }
    public function actualizar(int $id,array $post,?string $archivo,int $actorId):void
    {
        $actual=$this->repo->buscar($id);if(!$actual)throw new InvalidArgumentException('Contrato no encontrado.');$d=$this->normalizar($post);$d['numero_contrato']=trim((string)($post['numero_contrato']??$actual['numero_contrato']));$d['oportunidad_id']=$actual['oportunidad_id']?(int)$actual['oportunidad_id']:null;$d['archivo_pdf']=$archivo??$actual['archivo_pdf'];$this->validarReferencias($d);if($d['numero_contrato']===''||$this->repo->numeroExiste($d['numero_contrato'],$id))throw new InvalidArgumentException('El número de contrato no es válido o ya existe.');
        $deps=$this->repo->dependencias($id);if((int)$actual['cliente_id']!==$d['cliente_id']&&array_sum($deps)>0)throw new InvalidArgumentException('No se puede cambiar el cliente porque el contrato ya tiene asignaciones o registros de horas.');
        if(!in_array($d['estado'],ContratoConfig::VIGENTES,true)){ $activas=$this->repo->asignacionesActivasFueraDeEquipo($id,[]);if($activas)throw new InvalidArgumentException('Antes de cerrar, vencer o cancelar el contrato debe completar o cancelar sus asignaciones activas.');if($this->repo->ejecucionesAbiertas($id)>0)throw new InvalidArgumentException('Antes de cerrar el contrato debe completar o cancelar sus ejecuciones abiertas.'); }
        $permitidos=array_values(array_unique(array_merge([$d['responsable_id']],$d['equipo_asignado'])));$fuera=$this->repo->asignacionesActivasFueraDeEquipo($id,$permitidos);if($fuera)throw new InvalidArgumentException('El cambio de responsable/equipo dejaría asignaciones activas sin usuario permitido: '.implode(', ',array_column($fuera,'name')).'.');
        $this->tx(function()use($id,$d,$actorId){if(!$this->repo->buscar($id,true))throw new RuntimeException('Contrato no encontrado.');$this->repo->actualizar($id,$d);$this->repo->reemplazarServicios($id,$d['servicios']);cliente_servicios_sincronizar_desde_ids($this->pdo,$d['cliente_id'],$d['servicios']);$this->crearEjecucionPrincipalSiCorresponde($id,$d,$actorId);});
    }
    public function eliminar(int $id):?string{$c=$this->repo->buscar($id);if(!$c)throw new InvalidArgumentException('Contrato no encontrado.');$deps=$this->repo->dependencias($id);if(array_sum($deps)>0)throw new InvalidArgumentException("No se puede eliminar: tiene {$deps['ejecuciones']} ejecuciones, {$deps['asignaciones']} asignaciones y {$deps['registros']} registros de horas. Cancele el contrato para conservar el historial.");$this->tx(fn()=>$this->repo->eliminar($id));return$c['archivo_pdf']?:null;}
    public function normalizar(array $p):array{return['oportunidad_id'=>!empty($p['oportunidad_id'])?(int)$p['oportunidad_id']:null,'cliente_id'=>(int)($p['cliente_id']??0),'ejercicio'=>(int)($p['ejercicio']??0),'area_negocio'=>trim((string)($p['area_negocio']??'')),'descripcion'=>trim((string)($p['descripcion']??'')),'moneda'=>(string)($p['moneda']??''),'valor_contratado'=>(float)str_replace('.','',(string)($p['valor_contratado']??0)),'tipo_cambio'=>(float)(!empty($p['tipo_cambio'])?$p['tipo_cambio']:7000),'horas_estimadas'=>(float)($p['horas_estimadas']??0),'fecha_inicio'=>(string)($p['fecha_inicio']??''),'fecha_fin_estimada'=>(string)($p['fecha_fin_estimada']??''),'estado'=>(string)($p['estado']??'borrador'),'prioridad'=>(string)($p['prioridad']??'Media'),'responsable_id'=>(int)($p['responsable_id']??0),'equipo_asignado'=>array_values(array_unique(array_filter(array_map('intval',(array)($p['equipo_asignado']??[]))))),'renovacion_automatica'=>!empty($p['renovacion_automatica'])?1:0,'fecha_renovacion'=>!empty($p['fecha_renovacion'])?(string)$p['fecha_renovacion']:null,'notas'=>trim((string)($p['notas']??'')),'servicios'=>array_values(array_unique(array_filter(array_map('intval',(array)($p['servicios']??[])))))];}
    private function validarReferencias(array $d):void{$this->validator->validar($d);if($d['oportunidad_id']!==null){$o=$this->repo->oportunidadGanada($d['oportunidad_id']);if(!$o)throw new InvalidArgumentException('Primero convierta el prospecto de la oportunidad ganada a cliente.');if((int)$o['cliente_id']!==$d['cliente_id'])throw new InvalidArgumentException('El cliente del contrato no coincide con el cliente de la oportunidad.');}if(!$this->repo->usuarioAdminActivo($d['responsable_id']))throw new InvalidArgumentException('El responsable debe ser un administrador activo.');if(!$this->repo->usuariosActivos($d['equipo_asignado']))throw new InvalidArgumentException('El equipo solo puede incluir usuarios activos.');}
    private function crearEjecucionPrincipalSiCorresponde(int $contratoId,array $d,int $actorId):?int
    {
        if(!in_array($d['estado'],ContratoConfig::VIGENTES,true)||$this->ejecuciones->existeParaContrato($contratoId))return null;
        $contrato=$this->repo->detalle($contratoId);if(!$contrato)throw new RuntimeException('No se pudo preparar la ejecución principal del contrato.');
        $estado='planificada';
        $ejecucionId=$this->ejecuciones->crear([
            'contrato_id'=>$contratoId,
            'titulo'=>mb_substr(trim($d['numero_contrato']).' — '.trim((string)$contrato['cliente_nombre']),0,255),
            'descripcion'=>'Ejecución principal creada automáticamente al activar el contrato.',
            'periodo_desde'=>$d['fecha_inicio']?:null,
            'periodo_hasta'=>$d['fecha_fin_estimada']?:null,
            'estado'=>$estado,
        ],$actorId);
        $participantes=array_values(array_unique(array_merge([(int)$d['responsable_id']],$d['equipo_asignado'])));
        $this->ejecuciones->sincronizarParticipantes($ejecucionId,$contratoId,$participantes,$actorId,$d['numero_contrato']);
        return$ejecucionId;
    }
    private function tx(callable $fn){$this->pdo->beginTransaction();try{$r=$fn();$this->pdo->commit();return$r;}catch(Throwable$e){if($this->pdo->inTransaction())$this->pdo->rollBack();throw$e;}}
}
