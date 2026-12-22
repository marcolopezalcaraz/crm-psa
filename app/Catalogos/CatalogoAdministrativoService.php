<?php
final class CatalogoAdministrativoService
{
    private const CONFIG=[
        'categoria'=>['tabla'=>'categoria','uso'=>'SELECT COUNT(*) FROM servicios WHERE categoria_id=?'],
        'ente'=>['tabla'=>'ente','uso'=>'SELECT COUNT(*) FROM clientes WHERE ente_id=?'],
        'rubro'=>['tabla'=>'rubro','uso'=>'SELECT COUNT(*) FROM clientes WHERE rubro_id=?'],
    ];
    public function __construct(private PDO$pdo,private string$tipo){if(!isset(self::CONFIG[$tipo]))throw new InvalidArgumentException('Catálogo no válido.');}
    public function buscar(int$id):?array{$tabla=$this->tabla();$s=$this->pdo->prepare("SELECT * FROM {$tabla} WHERE id=?");$s->execute([$id]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function listar():array{$tabla=$this->tabla();$uso=self::CONFIG[$this->tipo]['uso'];$filas=$this->pdo->query("SELECT * FROM {$tabla} ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);$s=$this->pdo->prepare($uso);foreach($filas as&$fila){$s->execute([(int)$fila['id']]);$fila['uso_count']=(int)$s->fetchColumn();}return$filas;}
    public function guardar(array$p):string{$id=(int)($p[$this->tipo.'_id']??0);$nombre=trim((string)($p['nombre']??''));$descripcion=trim((string)($p['descripcion']??''));$activo=isset($p['activo'])?1:0;if($nombre==='')throw new InvalidArgumentException('El nombre es obligatorio.');$tabla=$this->tabla();$sql="SELECT COUNT(*) FROM {$tabla} WHERE nombre=?".($id?' AND id<>?':'');$s=$this->pdo->prepare($sql);$s->execute($id?[$nombre,$id]:[$nombre]);if($s->fetchColumn())throw new InvalidArgumentException('Ya existe un registro con ese nombre.');if($id){if(!$this->buscar($id))throw new InvalidArgumentException('El registro no existe.');$s=$this->pdo->prepare("UPDATE {$tabla} SET nombre=?,descripcion=?,activo=? WHERE id=?");$s->execute([$nombre,$descripcion,$activo,$id]);return'Registro actualizado exitosamente.';}$s=$this->pdo->prepare("INSERT INTO {$tabla}(nombre,descripcion,activo)VALUES(?,?,?)");$s->execute([$nombre,$descripcion,$activo]);return'Registro agregado exitosamente.';}
    public function alternar(int$id):string{$actual=$this->buscar($id);if(!$actual)throw new InvalidArgumentException('El registro no existe.');$nuevo=empty($actual['activo'])?1:0;$tabla=$this->tabla();$s=$this->pdo->prepare("UPDATE {$tabla} SET activo=? WHERE id=?");$s->execute([$nuevo,$id]);return$nuevo?'Registro activado exitosamente.':'Registro desactivado exitosamente.';}
    private function tabla():string{return self::CONFIG[$this->tipo]['tabla'];}
}
