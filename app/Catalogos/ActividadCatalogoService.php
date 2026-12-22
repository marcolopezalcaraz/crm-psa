<?php
final class ActividadCatalogoService
{
    public function __construct(private PDO $pdo) {}
    public function guardar(array $datos):string
    {
        $descripcion=trim((string)($datos['nombre']??''));$departamentoId=(int)($datos['departamento_id']??0);$id=(int)($datos['actividad_id']??0);
        if($descripcion===''||$departamentoId<1)throw new InvalidArgumentException('El nombre y el departamento son obligatorios.');
        $dep=$this->pdo->prepare('SELECT COUNT(*) FROM departamentos WHERE id=?');$dep->execute([$departamentoId]);if(!(int)$dep->fetchColumn())throw new InvalidArgumentException('El departamento seleccionado no existe.');
        if($id>0){if(!$this->buscar($id))throw new InvalidArgumentException('La actividad no existe.');$stmt=$this->pdo->prepare('UPDATE actividades SET descripcion=?,departamento_id=? WHERE id=?');$stmt->execute([$descripcion,$departamentoId,$id]);return'Actividad actualizada exitosamente.';}
        $stmt=$this->pdo->prepare('INSERT INTO actividades(descripcion,departamento_id)VALUES(?,?)');$stmt->execute([$descripcion,$departamentoId]);return'Actividad agregada exitosamente.';
    }
    public function alternar(int$id):string{$actual=$this->buscar($id);if(!$actual)throw new InvalidArgumentException('La actividad no existe.');$nuevo=empty($actual['activo'])?1:0;$stmt=$this->pdo->prepare('UPDATE actividades SET activo=? WHERE id=?');$stmt->execute([$nuevo,$id]);return$nuevo?'Actividad activada exitosamente.':'Actividad desactivada exitosamente.';}
    public function buscar(int$id):?array{$stmt=$this->pdo->prepare('SELECT * FROM actividades WHERE id=?');$stmt->execute([$id]);return$stmt->fetch(PDO::FETCH_ASSOC)?:null;}
    public function departamentos():array{return$this->pdo->query('SELECT id,nombre FROM departamentos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);}
    public function listar():array{return$this->pdo->query('SELECT a.*,d.nombre departamento_nombre FROM actividades a LEFT JOIN departamentos d ON d.id=a.departamento_id ORDER BY d.nombre,a.descripcion')->fetchAll(PDO::FETCH_ASSOC);}
}
