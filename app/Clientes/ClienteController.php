<?php
final class ClienteController{
    private PDO $pdo;private ClienteService $service;private ClienteRepository $repo;
    public function __construct(PDO $pdo,ClienteService $service,ClienteRepository $repo){$this->pdo=$pdo;$this->service=$service;$this->repo=$repo;}
    public function crear(array $post):int{return$this->service->crear($post);}
    public function actualizar(int $id,array $post):void{$this->service->actualizar($id,$post);}
    public function eliminar(int $id):string{return$this->service->eliminar($id);}
    public function cambiarEstado(int $id,string $accion):string{return$this->service->cambiarEstado($id,$accion);}
    public function datosDashboard(?int $scope=null):array{return$this->repo->datosDashboard($scope);}
    public function datosAlta():array{return$this->repo->catalogos();}
    public function datosEdicion(int $id,?int $scope=null):array{
        $c=$this->repo->detallePorId($id,$scope);if(!$c)throw new InvalidArgumentException('Cliente no encontrado.');$lista=$this->repo->servicios($id);$porCategoria=[];$nombres=[];
        foreach($lista as $s){$cid=(int)$s['categoria_id'];$nombres[$cid]=$s['categoria_nombre'];$porCategoria[$cid][]=['id'=>(int)$s['id'],'nombre'=>$s['nombre']];}
        $primera=$lista?['id'=>(int)$lista[0]['categoria_id'],'nombre'=>$lista[0]['categoria_nombre']]:null;
        $config=[];foreach($nombres as $cid=>$nombre)$config[]=['categoria_id'=>$cid,'categoria_nombre'=>$nombre,'servicios'=>$porCategoria[$cid]];
        return array_merge($this->repo->catalogos(),['cliente'=>$c,'servicios_seleccionados'=>$lista,'serviciosCliente'=>$lista,'serviciosPorCategoria'=>$porCategoria,'categoriasCliente'=>$nombres,'categoriaCliente'=>$primera,'configServicios'=>$config,'contactos'=>contactos_cliente_listar($this->pdo,$id,CONTACTOS_ENTIDAD_CLIENTE)]);
    }
    public function detalle(int $id,?int $scope=null):array{$c=$this->repo->detallePorId($id,$scope);if(!$c)throw new InvalidArgumentException('Cliente no encontrado.');$servicios=$this->repo->servicios($id);return['cliente'=>$c,'servicios'=>array_column($servicios,'nombre'),'servicios_detalle'=>$servicios,'contactos'=>contactos_cliente_listar($this->pdo,$id,CONTACTOS_ENTIDAD_CLIENTE)];}
    public function buscar(string $texto,?int $scope=null):array{return$this->repo->buscar($texto,$scope);}
}
