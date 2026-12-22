<?php
final class PasswordResetRepository
{
    public function __construct(private PDO$pdo){}
    public function usuarioActivoPorEmail(string$email):?array{$s=$this->pdo->prepare('SELECT id,name,email FROM users WHERE email=? AND activo=1 LIMIT 1');$s->execute([$email]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function solicitudesUltimaHora(int$user):int{$s=$this->pdo->prepare('SELECT COUNT(*) FROM password_reset_tokens WHERE user_id=? AND created_at>=DATE_SUB(NOW(),INTERVAL 1 HOUR)');$s->execute([$user]);return(int)$s->fetchColumn();}
    public function invalidarUsuario(int$user):void{$s=$this->pdo->prepare('UPDATE password_reset_tokens SET used_at=NOW() WHERE user_id=? AND used_at IS NULL');$s->execute([$user]);}
    public function crear(int$user,string$hash,?string$ip):int{$s=$this->pdo->prepare('INSERT INTO password_reset_tokens(user_id,token_hash,request_ip,expires_at) VALUES(?,?,?,DATE_ADD(NOW(),INTERVAL 30 MINUTE))');$s->execute([$user,$hash,$ip]);return(int)$this->pdo->lastInsertId();}
    public function buscar(string$hash,bool$bloquear=false):?array{$sql='SELECT prt.id token_id,prt.user_id,u.name,u.email,u.rol FROM password_reset_tokens prt JOIN users u ON u.id=prt.user_id WHERE prt.token_hash=? AND prt.used_at IS NULL AND prt.expires_at>NOW() AND u.activo=1 LIMIT 1'.($bloquear?' FOR UPDATE':'');$s=$this->pdo->prepare($sql);$s->execute([$hash]);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    public function actualizarPassword(int$user,string$hash):bool{$s=$this->pdo->prepare('UPDATE users SET password=?,debe_cambiar_password=0 WHERE id=? AND activo=1');$s->execute([$hash,$user]);return$s->rowCount()===1;}
}
