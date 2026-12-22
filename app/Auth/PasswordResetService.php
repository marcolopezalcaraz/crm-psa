<?php
final class PasswordResetService
{
    public function __construct(private PDO$pdo,private PasswordResetRepository$repo){}
    public function solicitar(string$email,string$ip):bool
    {
        $email=trim($email);if(!filter_var($email,FILTER_VALIDATE_EMAIL))return true;$user=$this->repo->usuarioActivoPorEmail($email);if(!$user||$this->repo->solicitudesUltimaHora((int)$user['id'])>=3)return true;
        $token=bin2hex(random_bytes(32));$url=rtrim(CRM_PUBLIC_URL,'/').AuthRoutes::restablecerPasswordPublico(['token'=>$token]);
        $sp='password_reset_solicitar';$propia=$this->iniciar($sp);
        try{$this->repo->invalidarUsuario((int)$user['id']);$this->repo->crear((int)$user['id'],hash('sha256',$token),$ip?:null);if(!enviarEmailCorporativo($user['email'],$user['name'],'Restablecer contraseña - Russell Bedford Paraguay','auth/restablecer-password',['nombre'=>$user['name'],'url_restablecer'=>$url])){$this->revertir($propia,$sp);return false;}$this->confirmar($propia,$sp);return true;}
        catch(Throwable$e){$this->revertir($propia,$sp);error_log('Error solicitando recuperación de contraseña: '.$e->getMessage());return false;}
    }
    public function buscar(string$token):?array{return$this->tokenValido($token)?$this->repo->buscar(hash('sha256',$token)):null;}
    public function consumir(string$token,string$nueva,string$confirmacion):bool
    {
        PasswordPolicy::validar($nueva,$confirmacion);if(!$this->tokenValido($token))return false;
        $sp='password_reset_consumir';$propia=$this->iniciar($sp);
        try{$reset=$this->repo->buscar(hash('sha256',$token),true);if(!$reset){$this->revertir($propia,$sp);return false;}if(!$this->repo->actualizarPassword((int)$reset['user_id'],password_hash($nueva,PASSWORD_DEFAULT)))throw new RuntimeException('No se pudo actualizar la contraseña.');$this->repo->invalidarUsuario((int)$reset['user_id']);$this->confirmar($propia,$sp);return true;}
        catch(Throwable$e){$this->revertir($propia,$sp);if($e instanceof InvalidArgumentException)throw$e;error_log('Error restableciendo contraseña: '.$e->getMessage());return false;}
    }
    private function tokenValido(string$token):bool{return(bool)preg_match('/^[a-f0-9]{64}$/',$token);}
    private function iniciar(string$sp):bool{$propia=!$this->pdo->inTransaction();if($propia)$this->pdo->beginTransaction();else$this->pdo->exec("SAVEPOINT {$sp}");return$propia;}
    private function confirmar(bool$propia,string$sp):void{if($propia)$this->pdo->commit();else$this->pdo->exec("RELEASE SAVEPOINT {$sp}");}
    private function revertir(bool$propia,string$sp):void{if(!$this->pdo->inTransaction())return;if($propia)$this->pdo->rollBack();else$this->pdo->exec("ROLLBACK TO SAVEPOINT {$sp}");}
}
