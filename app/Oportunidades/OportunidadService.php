<?php

final class OportunidadService
{
    private PDO $pdo; private OportunidadRepository $repo; private OportunidadValidator $validator;
    public function __construct(PDO $pdo,OportunidadRepository $repo,OportunidadValidator $validator){$this->pdo=$pdo;$this->repo=$repo;$this->validator=$validator;}

    public function crearDesdeFormulario(array $post,array $files,int $usuario): int { return $this->guardar(null,$post,$files,$usuario); }
    public function actualizarDesdeFormulario(int $id,array $post,array $files,int $usuario): void
    {
        if (!$this->repo->buscarPorId($id)) throw new InvalidArgumentException('Oportunidad no encontrada.');
        $this->guardar($id,$post,$files,$usuario);
    }

    public function eliminar(int $id): string
    {
        $oportunidad=$this->repo->buscarPorId($id);
        if(!$oportunidad) throw new InvalidArgumentException('La oportunidad no existe.');
        if(in_array($oportunidad['etapa'],['Cerrado Ganado','Cerrado Perdido'],true)) throw new InvalidArgumentException('No se puede eliminar una oportunidad cerrada.');
        $documentos=$this->repo->documentos($id);
        oportunidades_envios_ensure_table($this->pdo);
        $propia=!$this->pdo->inTransaction();$savepoint='oportunidad_eliminar';
        if($propia)$this->pdo->beginTransaction();else $this->pdo->exec("SAVEPOINT {$savepoint}");
        try{$this->repo->eliminarOportunidad($id);if($propia)$this->pdo->commit();else $this->pdo->exec("RELEASE SAVEPOINT {$savepoint}");}
        catch(Throwable $e){if($propia&&$this->pdo->inTransaction())$this->pdo->rollBack();elseif($this->pdo->inTransaction())$this->pdo->exec("ROLLBACK TO SAVEPOINT {$savepoint}");throw $e;}
        if($propia)foreach($documentos as $documento){$ruta=documentos_oportunidad_resolver_ruta($documento);if($ruta&&!@unlink($ruta))error_log('No se pudo retirar archivo huérfano: '.$ruta);}
        return (string)$oportunidad['titulo'];
    }

    public function convertirProspecto(int $id,int $usuarioId): int
    {
        return oportunidades_convertir_prospecto($this->pdo,$id,$usuarioId);
    }

    public function normalizar(array $post, ?array $actual=null): array
    {
        $propuesta=oportunidades_campos_propuesta_desde_post($post);
        $tipo=(string)($post['tipo_cliente']??'');
        $servicios=$post['servicios_seleccionados']??[];
        if (is_string($servicios)) $servicios=explode(',',$servicios);
        $etapa=(string)($post['etapa']??'');
        $fechaCierre=$propuesta['fecha_cierre_real'];
        $motivoPerdida=$propuesta['motivo_perdida'];
        if($actual&&$etapa===(string)($actual['etapa']??'')&&in_array($etapa,['Cerrado Ganado','Cerrado Perdido'],true)){
            $fechaCierre=$fechaCierre?:($actual['fecha_cierre_real']??null);
            $motivoPerdida=$motivoPerdida?:($actual['motivo_perdida']??null);
        }
        [$probabilidad,$fechaReal,$motivo]=crm_normalizar_cierre_oportunidad($etapa,$post['probabilidad']??0,$fechaCierre,$motivoPerdida);
        $tipoDocumento=trim((string)($post['tipo_documento']??''))?:'otro';
        $d=['tipo_cliente'=>$tipo,'cliente_id'=>$tipo==='cliente_existente'&&!empty($post['cliente_id'])?(int)$post['cliente_id']:null,'cliente_potencial_id'=>$tipo==='prospecto'&&!empty($post['cliente_potencial_id'])?(int)$post['cliente_potencial_id']:null,'titulo'=>trim((string)($post['titulo']??'')),'descripcion'=>trim((string)($post['descripcion']??'')),'valor_propuesto'=>$propuesta['valor_propuesto'],'moneda'=>$propuesta['moneda'],'tipo_cambio_usd_pyg'=>$propuesta['tipo_cambio_usd_pyg'],'valor_moneda_origen'=>$propuesta['valor_moneda_origen'],'horas_presupuestadas'=>!empty($post['horas_presupuestadas'])?$post['horas_presupuestadas']:null,'etapa'=>$etapa,'probabilidad'=>$probabilidad,'fecha_cierre_estimada'=>!empty($post['fecha_cierre_estimada'])?$post['fecha_cierre_estimada']:null,'fecha_envio_propuesta'=>$propuesta['fecha_envio_propuesta'],'fecha_cierre_real'=>$fechaReal,'motivo_perdida'=>$motivo,'responsable_id'=>!empty($post['responsable_id'])?(int)$post['responsable_id']:null,'fuente_oportunidad'=>trim((string)($post['fuente_oportunidad']??'')),'prioridad'=>trim((string)($post['prioridad']??'')),'notas'=>trim((string)($post['notas']??'')),'resumen'=>trim((string)($post['resumen']??'')),'recomendacion'=>trim((string)($post['recomendacion']??'')),'fecha_proximo_contacto'=>!empty($post['fecha_proximo_contacto'])?$post['fecha_proximo_contacto']:null,'estado_seguimiento'=>(string)($post['estado_seguimiento']??($actual['estado_seguimiento']??'Activa')),'servicios'=>array_values(array_unique(array_filter(array_map('intval',(array)$servicios)))),'tipo_documento'=>$tipoDocumento,'descripcion_documento'=>trim((string)($post['descripcion_documento']??''))];
        $this->validator->validar($d); return $d;
    }

    private function guardar(?int $id,array $post,array $files,int $usuario): int
    {
        $actual=$id?$this->repo->buscarPorId($id):null; $d=$this->normalizar($post,$actual); $archivo=null;
        oportunidades_secuencia_ensure_schema($this->pdo);
        $propia = !$this->pdo->inTransaction();
        $savepoint = 'oportunidad_guardar';
        if ($propia) $this->pdo->beginTransaction(); else $this->pdo->exec("SAVEPOINT {$savepoint}");
        try {
            $d['numero_propuesta']=oportunidades_resolver_numero_propuesta($this->pdo,$d['etapa'],$actual&&$actual['numero_propuesta']!==null?(int)$actual['numero_propuesta']:null);
            if ($id === null) $id=$this->repo->crear($d); else $this->repo->actualizar($id,$d);
            $this->repo->reemplazarServicios($id,$d['servicios']);
            $entidad=(int)($d['cliente_id']?:$d['cliente_potencial_id']);
            if($entidad>0) contactos_cliente_agregar_desde_post($this->pdo,$entidad,$d['tipo_cliente']==='prospecto'?CONTACTOS_ENTIDAD_PROSPECTO:CONTACTOS_ENTIDAD_CLIENTE,$post);
            if(isset($files['documento'])&&($files['documento']['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_OK){$archivo=documentos_oportunidad_guardar_upload($files['documento'],$id);$this->repo->agregarDocumento($id,$archivo,$d['tipo_documento'],$d['descripcion_documento'],$usuario);}
            crm_registrar_historial_oportunidad($this->pdo,$id,$actual['etapa']??null,$d['etapa'],$usuario,$actual?null:'Oportunidad creada');
            if ($propia) $this->pdo->commit(); else $this->pdo->exec("RELEASE SAVEPOINT {$savepoint}");
            if ($propia) {
                if($actual)oportunidades_notificar_responsable_tras_actualizar($this->pdo,$id,['etapa'=>$actual['etapa'],'responsable_id'=>$actual['responsable_id']]); else oportunidades_notificar_responsable_tras_crear($this->pdo,$id,$d['etapa']);
            }
            return $id;
        }catch(Throwable $e){if($propia&&$this->pdo->inTransaction())$this->pdo->rollBack();elseif($this->pdo->inTransaction())$this->pdo->exec("ROLLBACK TO SAVEPOINT {$savepoint}");documentos_oportunidad_eliminar_archivo_guardado($archivo);throw $e;}
    }
}
