<?php
final class RbacAdminService
{
    public function __construct(private RbacAdminRepository $repo){}
    public function cambiar(int$rol,int$permiso,bool$asignar):string
    {
        if($rol<1||$permiso<1||!$this->repo->rolExiste($rol)||!$this->repo->permisoExiste($permiso))throw new InvalidArgumentException('El rol o el permiso seleccionado no existe.');
        if(!$asignar&&$this->repo->rolNombre($rol)==='admin'&&$this->repo->permisoNombre($permiso)==='usuarios.manage')throw new InvalidArgumentException('El permiso usuarios.manage del rol admin está protegido para evitar bloquear la administración del sistema.');
        if($asignar)$this->repo->asignar($rol,$permiso);else$this->repo->remover($rol,$permiso);
        return$asignar?'Permiso asignado exitosamente.':'Permiso removido exitosamente.';
    }
    public function dashboard():array
    {
        $roles=$this->repo->roles();$permissions=$this->repo->permisos();$porModulo=[];
        foreach($permissions as$p)$porModulo[$p['module']][]=$p;
        return['roles'=>$roles,'permissions'=>$permissions,'role_permissions'=>$this->repo->permisosPorRol(),'permissions_by_module'=>$porModulo];
    }
}
