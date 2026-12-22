<?php
final class ContratoEstadisticaRepository
{
    public function __construct(private PDO $pdo){}
    public function porMoneda(string $moneda,?int $scope=null):array
    {
        $sql="SELECT COUNT(*) total_contratos,COALESCE(SUM(valor_contratado),0) valor_total,COALESCE(AVG(valor_contratado),0) valor_promedio,SUM(LOWER(estado)='vigente') vigentes,SUM(LOWER(estado)='finalizado') finalizados,SUM(LOWER(estado)='vencido') vencidos,SUM(LOWER(estado)='cancelado') cancelados FROM contratos WHERE moneda=?";$params=[$moneda];
        if($scope!==null){$sql.=' AND responsable_id=?';$params[]=$scope;}$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetch(PDO::FETCH_ASSOC)?:[];
    }
    public function porEjercicio(?int $scope=null):array
    {
        $sql='SELECT ejercicio AS ejercicio_anio,moneda,COUNT(*) total_contratos,COALESCE(SUM(valor_contratado),0) valor_total FROM contratos';$params=[];if($scope!==null){$sql.=' WHERE responsable_id=?';$params[]=$scope;}$sql.=' GROUP BY ejercicio,moneda ORDER BY ejercicio DESC,moneda';$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function topClientes(string $moneda,?int $scope=null):array
    {
        $sql='SELECT c.nombre cliente,COUNT(co.id) total_contratos,COALESCE(SUM(co.valor_contratado),0) valor_total FROM clientes c JOIN contratos co ON c.id=co.cliente_id WHERE co.moneda=?';$params=[$moneda];if($scope!==null){$sql.=' AND co.responsable_id=?';$params[]=$scope;}$sql.=' GROUP BY c.id,c.nombre ORDER BY valor_total DESC LIMIT 5';$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetchAll(PDO::FETCH_ASSOC);
    }
    public function serviciosPorMoneda(?int $scope=null):array
    {
        $sql='SELECT co.moneda,s.nombre servicio,COUNT(cs.contrato_id) total_contratos,COALESCE(SUM(co.valor_contratado),0) valor_total FROM servicios s JOIN contratos_servicios cs ON s.id=cs.servicio_id JOIN contratos co ON cs.contrato_id=co.id';$params=[];if($scope!==null){$sql.=' WHERE co.responsable_id=?';$params[]=$scope;}$sql.=' GROUP BY co.moneda,s.id,s.nombre ORDER BY co.moneda,valor_total DESC';$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetchAll(PDO::FETCH_ASSOC);
    }
}
