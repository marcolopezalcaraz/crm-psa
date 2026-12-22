<?php
final class ContratoController
{
    public function __construct(private ContratoRepository $repo,private ContratoService $service){}
    public function datosAlta(?int $oportunidadId):array{$d=$this->repo->catalogos();$o=$oportunidadId?$this->repo->oportunidadGanada($oportunidadId):null;$pre=[];if($o)$pre=['oportunidad_id'=>$oportunidadId,'cliente_id'=>$o['cliente_id'],'cliente_nombre'=>$o['cliente_nombre'],'ejercicio'=>date('Y'),'moneda'=>'PYG','valor_contratado'=>number_format((float)$o['valor_propuesto'],0,',','.'),'horas_estimadas'=>$o['horas_presupuestadas']!==null?(float)$o['horas_presupuestadas']:null,'responsable_id'=>$o['responsable_id'],'responsable_nombre'=>$o['responsable_nombre'],'servicios_oportunidad'=>$o['servicios_oportunidad']];return array_merge($d,['oportunidad'=>$o,'datos_prellenados'=>$pre]);}
    public function datosEdicion(int $id):array{$c=$this->repo->detalle($id);if(!$c)throw new InvalidArgumentException('Contrato no encontrado.');$datos=$this->repo->catalogos();$clienteId=(int)$c['cliente_id'];if($clienteId&&!array_filter($datos['clientes'],fn($cliente)=>(int)$cliente['id']===$clienteId))$datos['clientes'][]=['id'=>$clienteId,'nombre'=>$c['cliente_nombre'].' (archivado)'];return array_merge($datos,['contrato'=>$c,'servicios_contrato'=>$this->repo->serviciosDetalle($id)]);}
    public function crear(array $post,?string $archivo,int $actorId):int{return$this->service->crear($post,$archivo,$actorId);}
    public function actualizar(int $id,array $post,?string $archivo,int $actorId):void{$this->service->actualizar($id,$post,$archivo,$actorId);}
}
