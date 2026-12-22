<?php
final class RbacAdminRepository
{
    public function __construct(private PDO $pdo){}
    public function roles():array{return$this->pdo->query('SELECT id,name,description FROM roles ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);}
    public function permisos():array{return$this->pdo->query('SELECT id,name,description,module,action FROM permissions ORDER BY module,action')->fetchAll(PDO::FETCH_ASSOC);}
    public function rolExiste(int$id):bool{$s=$this->pdo->prepare('SELECT 1 FROM roles WHERE id=?');$s->execute([$id]);return(bool)$s->fetchColumn();}
    public function permisoExiste(int$id):bool{$s=$this->pdo->prepare('SELECT 1 FROM permissions WHERE id=?');$s->execute([$id]);return(bool)$s->fetchColumn();}
    public function rolNombre(int$id):?string{$s=$this->pdo->prepare('SELECT name FROM roles WHERE id=?');$s->execute([$id]);$v=$s->fetchColumn();return$v===false?null:(string)$v;}
    public function permisoNombre(int$id):?string{$s=$this->pdo->prepare('SELECT name FROM permissions WHERE id=?');$s->execute([$id]);$v=$s->fetchColumn();return$v===false?null:(string)$v;}
    public function asignar(int$rol,int$permiso):void{$s=$this->pdo->prepare('INSERT INTO role_permissions(role_id,permission_id) VALUES(?,?) ON DUPLICATE KEY UPDATE role_id=VALUES(role_id)');$s->execute([$rol,$permiso]);}
    public function remover(int$rol,int$permiso):void{$s=$this->pdo->prepare('DELETE FROM role_permissions WHERE role_id=? AND permission_id=?');$s->execute([$rol,$permiso]);}
    public function permisosPorRol():array{$out=[];$s=$this->pdo->query('SELECT role_id,permission_id FROM role_permissions ORDER BY role_id,permission_id');foreach($s as$r)$out[(int)$r['role_id']][]=(int)$r['permission_id'];return$out;}
}
