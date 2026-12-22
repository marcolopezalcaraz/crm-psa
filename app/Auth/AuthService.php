<?php
final class AuthService
{
    public function __construct(private AuthRepository $repo){}
    public function autenticar(string $email,string $password):?array
    {
        $email=trim($email);if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='')return null;
        $user=$this->repo->buscarPorEmail($email);if(!$user||empty($user['activo']))return null;
        $guardada=(string)$user['password'];$info=password_get_info($guardada);$valida=false;
        if(($info['algoName']??'unknown')!=='unknown'){$valida=password_verify($password,$guardada);if($valida&&password_needs_rehash($guardada,PASSWORD_DEFAULT))$this->repo->actualizarHash((int)$user['id'],password_hash($password,PASSWORD_DEFAULT));}
        else{$valida=hash_equals($guardada,$password);if($valida)$this->repo->actualizarHash((int)$user['id'],password_hash($password,PASSWORD_DEFAULT));}
        return$valida?$user:null;
    }
    public function usuarioActivo(int $id):?array{$u=$this->repo->buscarPorId($id);return$u&&!empty($u['activo'])?$u:null;}
    public function cambiarPasswordObligatorio(int $id,string $nueva,string $confirmacion):void
    {
        PasswordPolicy::validar($nueva,$confirmacion);
        if(!$this->repo->completarCambioPassword($id,password_hash($nueva,PASSWORD_DEFAULT)))throw new RuntimeException('No se pudo actualizar la contraseña del usuario.');
    }
    public function cambiarPassword(int $id,string $actual,string $nueva,string $confirmacion):void
    {
        $user=$this->repo->buscarPorId($id);
        if(!$user||empty($user['activo']))throw new RuntimeException('El usuario ya no está disponible.');
        $guardada=(string)$user['password'];$info=password_get_info($guardada);
        $valida=($info['algoName']??'unknown')!=='unknown'?password_verify($actual,$guardada):hash_equals($guardada,$actual);
        if(!$valida)throw new InvalidArgumentException('La contraseña actual no es correcta.');
        PasswordPolicy::validar($nueva,$confirmacion);
        if($actual===$nueva)throw new InvalidArgumentException('La nueva contraseña debe ser diferente de la actual.');
        if(!$this->repo->completarCambioPassword($id,password_hash($nueva,PASSWORD_DEFAULT)))throw new RuntimeException('No se pudo actualizar la contraseña del usuario.');
    }
    public function destinoPorRol(string $rol):string{return$rol==='admin'?AuthRoutes::inicio():($rol==='agente'?ActividadRoutes::dashboardAgente():ActividadRoutes::dashboardUsuario());}
}
