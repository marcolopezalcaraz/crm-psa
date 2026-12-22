<?php
final class RegistroService
{
    public function __construct(private PDO $pdo, private RegistroRepository $repo, private RegistroAuditRepository $audit){}

    public function detallePropio(int $id,int $usuarioId,bool $soloHoy=true):array
    {
        $r=$this->repo->buscarPropio($id,$usuarioId);if(!$r)throw new InvalidArgumentException('Actividad no encontrada o no autorizada.');$this->exigirModificable($r,$soloHoy);return$r;
    }

    public function eliminarPropio(int $id,int $usuarioId,bool $soloHoy=true):void
    {
        $r=$this->repo->buscarPropio($id,$usuarioId);if(!$r)throw new InvalidArgumentException('Actividad no encontrada o no autorizada.');$this->exigirModificable($r,$soloHoy);
        $this->pdo->beginTransaction();
        try {
            if(!$this->repo->eliminarPropio($id,$usuarioId))throw new RuntimeException('No se pudo eliminar la actividad.');
            $this->audit->registrar($id,$usuarioId,'eliminar',$r,null);
            $this->pdo->commit();
        } catch(Throwable$e) {
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            throw$e;
        }
    }

    public function crearPropio(array $post,int $usuarioId,bool $soloHoy=true):int
    {
        $d=$this->normalizar($post);$this->validarDatos($d,$soloHoy);
        $this->pdo->beginTransaction();
        try {
            bloquearUsuarioParaRegistro($this->pdo,$usuarioId);
            validarHorarioDisponibleRegistro($this->pdo,$usuarioId,$d['fecha_actividad'],(string)$d['hora_inicio'],(string)$d['hora_fin']);
            $id=$this->repo->crear($d,$usuarioId);
            $this->audit->registrar($id,$usuarioId,'crear',null,$d+['user_id'=>$usuarioId]);
            $this->pdo->commit();
            return$id;
        } catch(Throwable$e) {
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            throw$e;
        }
    }

    public function actualizarPropio(int $id,array $post,int $usuarioId,bool $soloHoy=true):void
    {
        $actual=$this->repo->buscarPropio($id,$usuarioId);if(!$actual)throw new InvalidArgumentException('No tienes autorización para editar esta actividad.');$this->exigirModificable($actual,$soloHoy);$d=$this->normalizar($post,true);$asignacionId=(int)($d['contrato_asignacion_id']??0);if($asignacionId>0){$asignacion=$this->repo->asignacionHabilitadaUsuario($asignacionId,$usuarioId);if(!$asignacion)throw new InvalidArgumentException('La ejecución seleccionada no está habilitada para este usuario.');$d['tipo_registro']='contrato';$d['contrato_asignacion_id']=$asignacionId;$d['contrato_id']=(int)$asignacion['contrato_id'];$d['cliente_id']=(int)$asignacion['cliente_id'];$d['ejercicio_anio']=(int)($asignacion['ejercicio']??$d['ejercicio_anio']);}else{$d['tipo_registro']='general';$d['contrato_asignacion_id']=null;$d['contrato_id']=null;}$this->validarDatos($d,$soloHoy);
        $this->pdo->beginTransaction();
        try {
            bloquearUsuarioParaRegistro($this->pdo,$usuarioId);
            validarHorarioDisponibleRegistro($this->pdo,$usuarioId,$d['fecha_actividad'],(string)$d['hora_inicio'],(string)$d['hora_fin'],$id);
            if(!$this->repo->actualizarPropio($id,$usuarioId,$d)&&!$this->repo->buscarPropio($id,$usuarioId))throw new RuntimeException('El registro dejó de existir antes de actualizarse.');
            $this->audit->registrar($id,$usuarioId,'editar',$actual,$d+['user_id'=>$usuarioId]);
            $this->pdo->commit();
        } catch(Throwable$e) {
            if($this->pdo->inTransaction())$this->pdo->rollBack();
            throw$e;
        }
    }

    public function puedeModificar(array $registro,bool $soloHoy=true):array
    {
        if(in_array(($registro['asignacion_estado']??''),['completada','cancelada'],true))return['permitido'=>false,'motivo'=>'La asignación está cerrada.'];
        if(($registro['ejecucion_estado']??'')==='pausada')return['permitido'=>false,'motivo'=>'La ejecución está pausada.'];
        if(in_array(($registro['ejecucion_estado']??''),['completada','cancelada'],true))return['permitido'=>false,'motivo'=>'La ejecución está cerrada.'];
        if($soloHoy&&date('Y-m-d',strtotime((string)$registro['fecha_actividad']))!==date('Y-m-d'))return['permitido'=>false,'motivo'=>'Solo se pueden modificar actividades del día de hoy.'];
        return['permitido'=>true,'motivo'=>''];
    }

    private function exigirModificable(array $registro,bool $soloHoy):void{$r=$this->puedeModificar($registro,$soloHoy);if(!$r['permitido'])throw new DomainException($r['motivo']);}
    private function normalizar(array $p,bool $edicion=false):array{return['fecha_actividad'=>trim((string)($p['fecha_actividad']??'')),'cliente_id'=>(int)($p['cliente_id']??0),'departamento_id'=>(int)($p['departamento_id']??0),'actividad_id'=>(int)($p[$edicion?'actividad_id_form':'actividad_id']??0),'ejercicio_anio'=>(int)($p['ejercicio_anio']??0),'hora_inicio'=>trim((string)($p['hora_inicio']??''))?:null,'hora_fin'=>trim((string)($p['hora_fin']??''))?:null,'comentario_adicional'=>trim((string)($p['comentario_adicional']??''))?:null,'enlace'=>trim((string)($p['enlace']??''))?:null,'mes'=>trim((string)($p['mes']??''))?:null,'tipo_registro'=>(string)($p['tipo_registro']??'general'),'contrato_id'=>!empty($p['contrato_id'])?(int)$p['contrato_id']:null,'contrato_asignacion_id'=>!empty($p['contrato_asignacion_id'])?(int)$p['contrato_asignacion_id']:null];}
    private function validarDatos(array $d,bool $soloHoy):void{if($d['cliente_id']<1||$d['departamento_id']<1||$d['actividad_id']<1)throw new InvalidArgumentException('Debes seleccionar cliente, departamento y actividad.');if($d['fecha_actividad']==='')throw new InvalidArgumentException('La fecha es obligatoria.');if($d['hora_inicio']===null||$d['hora_fin']===null)throw new InvalidArgumentException('La hora de inicio y la hora de fin son obligatorias.');if($soloHoy&&$d['fecha_actividad']!==date('Y-m-d'))throw new DomainException('Solo puedes registrar o editar actividades del día de hoy.');$v=validarHorasExtrasRegistro($d['hora_inicio'],$d['hora_fin'],$d['fecha_actividad']);if(!$v['valido'])throw new InvalidArgumentException($v['mensaje']);}
}
