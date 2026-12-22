<?php
final class CrmActividadRepository
{
    public function __construct(private PDO$pdo){}
    public function catalogos():array{return['clientes'=>$this->pdo->query("SELECT id,nombre FROM clientes WHERE estado='Activo' ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC),'usuarios'=>$this->pdo->query('SELECT id,name FROM users ORDER BY name')->fetchAll(PDO::FETCH_ASSOC),'tipos'=>$this->pdo->query('SELECT id,nombre FROM crm_tipos_actividad ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC)];}
    public function crear(array$d):void{$s=$this->pdo->prepare('INSERT INTO crm_actividades(cliente_id,user_id,tipo_actividad_id,fecha_hora,duracion,notas,resultado,proximo_paso,recordatorio_fecha) VALUES(?,?,?,?,?,?,?,?,?)');$s->execute([$d['cliente_id'],$d['user_id'],$d['tipo_actividad_id'],$d['fecha_hora'],$d['duracion'],$d['notas'],$d['resultado'],$d['proximo_paso'],$d['recordatorio_fecha']]);}
    public function listar(int$limit=50):array{return$this->pdo->query($this->selectBase().' ORDER BY ca.fecha_hora DESC LIMIT '.max(1,$limit))->fetchAll(PDO::FETCH_ASSOC);}
    public function delUsuarioEnFecha(int$user,string$fecha):array{$s=$this->pdo->prepare($this->selectBase().' WHERE ca.user_id=? AND DATE(ca.fecha_hora)=? ORDER BY ca.fecha_hora DESC');$s->execute([$user,$fecha]);return$s->fetchAll(PDO::FETCH_ASSOC);}
    private function selectBase():string{return'SELECT ca.id,ca.fecha_hora,ca.duracion,ca.notas,ca.resultado,ca.proximo_paso,ca.recordatorio_fecha,c.nombre cliente_nombre,u.name usuario_nombre,ta.nombre tipo_actividad_nombre FROM crm_actividades ca LEFT JOIN clientes c ON ca.cliente_id=c.id LEFT JOIN users u ON ca.user_id=u.id LEFT JOIN crm_tipos_actividad ta ON ca.tipo_actividad_id=ta.id';}
}
