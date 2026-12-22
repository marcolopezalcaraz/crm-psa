<?php
final class RegistroRepository
{
    public function __construct(private PDO $pdo){}

    public function buscarPropio(int $id,int $usuarioId):?array
    {
        $s=$this->pdo->prepare("SELECT r.*,c.nombre cliente_nombre,d.nombre departamento_nombre,COALESCE(a.descripcion,ca.titulo) actividad_nombre,ca.estado asignacion_estado,e.estado ejecucion_estado FROM registros r LEFT JOIN clientes c ON c.id=r.cliente_id LEFT JOIN departamentos d ON d.id=r.departamento_id LEFT JOIN actividades a ON a.id=r.actividad_id LEFT JOIN contratos_asignaciones ca ON ca.id=r.contrato_asignacion_id LEFT JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id WHERE r.id=? AND r.user_id=?");
        $s->execute([$id,$usuarioId]);return$s->fetch(PDO::FETCH_ASSOC)?:null;
    }

    public function eliminarPropio(int $id,int $usuarioId):bool
    {
        $s=$this->pdo->prepare('DELETE FROM registros WHERE id=? AND user_id=?');$s->execute([$id,$usuarioId]);return$s->rowCount()===1;
    }

    public function crear(array $d,int $usuarioId):int
    {
        $s=$this->pdo->prepare('INSERT INTO registros(fecha_actividad,cliente_id,departamento_id,actividad_id,ejercicio_anio,hora_inicio,hora_fin,comentario_adicional,enlace,mes,user_id) VALUES(?,?,?,?,?,?,?,?,?,?,?)');$s->execute([$d['fecha_actividad'],$d['cliente_id'],$d['departamento_id'],$d['actividad_id'],$d['ejercicio_anio'],$d['hora_inicio'],$d['hora_fin'],$d['comentario_adicional'],$d['enlace'],$d['mes'],$usuarioId]);return(int)$this->pdo->lastInsertId();
    }

    public function actualizarPropio(int $id,int $usuarioId,array $d):bool
    {
        $s=$this->pdo->prepare('UPDATE registros SET fecha_actividad=?,cliente_id=?,departamento_id=?,actividad_id=?,ejercicio_anio=?,hora_inicio=?,hora_fin=?,comentario_adicional=?,enlace=?,mes=?,contrato_id=?,contrato_asignacion_id=? WHERE id=? AND user_id=?');$s->execute([$d['fecha_actividad'],$d['cliente_id'],$d['departamento_id'],$d['actividad_id'],$d['ejercicio_anio'],$d['hora_inicio'],$d['hora_fin'],$d['comentario_adicional'],$d['enlace'],$d['mes'],$d['contrato_id'],$d['contrato_asignacion_id'],$id,$usuarioId]);return$s->rowCount()===1;
    }

    public function asignacionHabilitadaUsuario(int $asignacionId,int $usuarioId):?array
    {
        $s=$this->pdo->prepare("SELECT ca.id asignacion_id,ca.contrato_id,c.cliente_id,c.ejercicio FROM contratos_asignaciones ca JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id JOIN contratos c ON c.id=ca.contrato_id WHERE ca.id=? AND ca.usuario_id=? AND ca.estado IN('pendiente','en_progreso') AND e.estado NOT IN('pausada','completada','cancelada')");
        $s->execute([$asignacionId,$usuarioId]);return$s->fetch(PDO::FETCH_ASSOC)?:null;
    }

    public function listar(array $filtros):array
    {
        $sql="SELECT r.*,u.name usuario_nombre,c.nombre cliente_nombre,d.nombre departamento_nombre,COALESCE(a.descripcion,ca.titulo) actividad_nombre FROM registros r LEFT JOIN users u ON u.id=r.user_id LEFT JOIN clientes c ON c.id=r.cliente_id LEFT JOIN departamentos d ON d.id=r.departamento_id LEFT JOIN actividades a ON a.id=r.actividad_id LEFT JOIN contratos_asignaciones ca ON ca.id=r.contrato_asignacion_id WHERE r.fecha_actividad BETWEEN :fecha_desde AND :fecha_hasta";$p=[':fecha_desde'=>$filtros['fecha_desde'],':fecha_hasta'=>$filtros['fecha_hasta']];foreach(['usuario_id'=>'user_id','cliente_id'=>'cliente_id','departamento_id'=>'departamento_id'] as$k=>$col)if(!empty($filtros[$k])){$sql.=" AND r.{$col}=:{$k}";$p[":{$k}"]=(int)$filtros[$k];}$s=$this->pdo->prepare($sql.' ORDER BY r.fecha_actividad DESC,r.hora_inicio DESC');$s->execute($p);return$s->fetchAll(PDO::FETCH_ASSOC);
    }

    public function solapamientos(array $filtros,int $limite=500):array
    {
        $sql="SELECT r1.id registro_a_id,r2.id registro_b_id,r1.fecha_actividad,u.name usuario_nombre,
            r1.hora_inicio hora_inicio_a,r1.hora_fin hora_fin_a,
            r2.hora_inicio hora_inicio_b,r2.hora_fin hora_fin_b,
            COALESCE(a1.descripcion,ca1.titulo,'Sin actividad') actividad_a,
            COALESCE(a2.descripcion,ca2.titulo,'Sin actividad') actividad_b,
            CASE WHEN r1.contrato_asignacion_id IS NULL THEN 'Actividad' ELSE 'Tarea contractual' END tipo_a,
            CASE WHEN r2.contrato_asignacion_id IS NULL THEN 'Actividad' ELSE 'Tarea contractual' END tipo_b
            FROM registros r1
            JOIN registros r2 ON r2.user_id=r1.user_id
                AND r2.fecha_actividad=r1.fecha_actividad
                AND r2.id>r1.id
                AND r1.hora_inicio<r2.hora_fin
                AND r1.hora_fin>r2.hora_inicio
            JOIN users u ON u.id=r1.user_id
            LEFT JOIN actividades a1 ON a1.id=r1.actividad_id
            LEFT JOIN contratos_asignaciones ca1 ON ca1.id=r1.contrato_asignacion_id
            LEFT JOIN actividades a2 ON a2.id=r2.actividad_id
            LEFT JOIN contratos_asignaciones ca2 ON ca2.id=r2.contrato_asignacion_id
            WHERE r1.fecha_actividad BETWEEN :fecha_desde AND :fecha_hasta
                AND r1.hora_inicio IS NOT NULL AND r1.hora_fin IS NOT NULL
                AND r2.hora_inicio IS NOT NULL AND r2.hora_fin IS NOT NULL";
        $p=[':fecha_desde'=>$filtros['fecha_desde'],':fecha_hasta'=>$filtros['fecha_hasta']];
        if(!empty($filtros['usuario_id'])){$sql.=' AND r1.user_id=:usuario_id';$p[':usuario_id']=(int)$filtros['usuario_id'];}
        $sql.=' ORDER BY r1.fecha_actividad DESC,u.name,r1.hora_inicio,r2.hora_inicio LIMIT '.max(1,min($limite,500));
        $s=$this->pdo->prepare($sql);$s->execute($p);return$s->fetchAll(PDO::FETCH_ASSOC);
    }

    public function catalogosFiltros():array{return['usuarios'=>$this->pdo->query('SELECT id,name FROM users ORDER BY name')->fetchAll(PDO::FETCH_ASSOC),'clientes'=>$this->pdo->query('SELECT id,nombre FROM clientes ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC),'departamentos'=>$this->pdo->query('SELECT id,nombre FROM departamentos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC)];}
}
