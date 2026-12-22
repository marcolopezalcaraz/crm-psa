<?php
final class UsuarioRepository
{
    public function __construct(private PDO$pdo){}
    public function departamentos():array{return$this->pdo->query('SELECT id,nombre FROM departamentos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);}
    public function cargosProfesionales():array{return$this->pdo->query('SELECT id,nombre,nivel_jerarquico FROM cargos_profesionales WHERE activo=1 ORDER BY nivel_jerarquico,nombre')->fetchAll(PDO::FETCH_ASSOC);}
    public function listar():array{return$this->pdo->query('SELECT u.*,d.nombre departamento_nombre,cp.nombre cargo_profesional_nombre FROM users u LEFT JOIN departamentos d ON u.departamento_id=d.id LEFT JOIN cargos_profesionales cp ON u.cargo_profesional_id=cp.id ORDER BY u.name')->fetchAll(PDO::FETCH_ASSOC);}
    public function buscar(int$id):?array{$s=$this->pdo->prepare('SELECT * FROM users WHERE id=?');$s->execute([$id]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function administradoresActivos():int{return(int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE rol='admin' AND activo=1")->fetchColumn();}
    public function superAdministradoresActivos():int{return(int)$this->pdo->query("SELECT COUNT(*) FROM users WHERE es_super_admin=1 AND activo=1")->fetchColumn();}
    public function departamentoExiste(?int$id):bool{if($id===null)return true;$s=$this->pdo->prepare('SELECT COUNT(*) FROM departamentos WHERE id=?');$s->execute([$id]);return(bool)$s->fetchColumn();}
    public function cargoProfesionalExiste(?int$id):bool{if($id===null)return true;$s=$this->pdo->prepare('SELECT COUNT(*) FROM cargos_profesionales WHERE id=? AND activo=1');$s->execute([$id]);return(bool)$s->fetchColumn();}
    public function crear(array$d):int{$s=$this->pdo->prepare('INSERT INTO users(name,email,password,debe_cambiar_password,rol,departamento_id,cargo_profesional_id) VALUES(?,?,?,1,?,?,?)');$s->execute([$d['name'],$d['email'],$d['password'],$d['rol'],$d['departamento_id'],$d['cargo_profesional_id']]);return(int)$this->pdo->lastInsertId();}
    public function actualizar(int$id,array$d):void{$sql='UPDATE users SET name=?,email=?,rol=?,departamento_id=?,cargo_profesional_id=?';$p=[$d['name'],$d['email'],$d['rol'],$d['departamento_id'],$d['cargo_profesional_id']];if($d['password']!==null){$sql.=',password=?,debe_cambiar_password=1';$p[]=$d['password'];}$p[]=$id;$s=$this->pdo->prepare($sql.' WHERE id=?');$s->execute($p);}
    public function cambiarEstado(int$id,bool$activo):void{$s=$this->pdo->prepare('UPDATE users SET activo=? WHERE id=?');$s->execute([$activo?1:0,$id]);}
    public function setSuperAdmin(int$id,bool$enabled):void{$s=$this->pdo->prepare('UPDATE users SET es_super_admin=? WHERE id=?');$s->execute([$enabled?1:0,$id]);}
}
