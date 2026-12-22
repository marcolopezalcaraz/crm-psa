<?php
final class AuthRepository
{
    public function __construct(private PDO $pdo){}
    public function buscarPorEmail(string $email):?array{$s=$this->pdo->prepare('SELECT id,name,email,password,rol,es_super_admin,activo,debe_cambiar_password FROM users WHERE email=? LIMIT 1');$s->execute([$email]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function buscarPorId(int $id):?array{$s=$this->pdo->prepare('SELECT id,name,email,password,rol,es_super_admin,activo,debe_cambiar_password FROM users WHERE id=? LIMIT 1');$s->execute([$id]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function actualizarHash(int $id,string $hash):void{$s=$this->pdo->prepare('UPDATE users SET password=? WHERE id=? AND activo=1');$s->execute([$hash,$id]);}
    public function completarCambioPassword(int $id,string $hash):bool{$s=$this->pdo->prepare('UPDATE users SET password=?,debe_cambiar_password=0 WHERE id=? AND activo=1');$s->execute([$hash,$id]);return$s->rowCount()===1;}
}
