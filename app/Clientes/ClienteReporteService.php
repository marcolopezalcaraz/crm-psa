<?php
final class ClienteReporteService
{
    public function __construct(private ClienteReporteRepository $repo) {}
    public function filtros(array $get): array
    {
        $hoy = date('Y-m-d');
        $desde = (string)($get['fecha_desde'] ?? date('Y-m-01'));
        $hasta = (string)($get['fecha_hasta'] ?? $hoy);
        foreach ([$desde,$hasta] as $fecha) if (!DateTimeImmutable::createFromFormat('!Y-m-d',$fecha)) throw new InvalidArgumentException('El rango de fechas no es válido.');
        if ($desde > $hasta) throw new InvalidArgumentException('La fecha desde no puede ser posterior a la fecha hasta.');
        return ['fecha_desde'=>$desde,'fecha_hasta'=>$hasta,'usuario_id'=>$this->id($get['usuario_id']??null),
            'departamento_id'=>$this->id($get['departamento_id']??null),'cliente_id'=>$this->id($get['cliente_id']??null)];
    }
    public function reporte(array $get): array
    {
        $f=$this->filtros($get);$resumen=$this->repo->resumen($f);$catalogos=$this->repo->filtros();
        $minutos=array_sum(array_column($resumen,'total_minutos_periodo'));
        return array_merge($f,$catalogos,['resumen_clientes'=>$resumen,'total_horas_sistema'=>round($minutos/60,2),
            'total_actividades_sistema'=>array_sum(array_column($resumen,'total_actividades')),
            'total_clientes_activos'=>count(array_filter($resumen,fn($c)=>$c['estado']==='Activo')),
            'top_clientes_grafico'=>$this->repo->topClientes($f),'distribucion_departamentos'=>$this->repo->distribucionDepartamentos($f)]);
    }
    public function detalle(int $id,array $get): array{$f=$this->filtros($get);$d=$this->repo->detalle($id,$f['fecha_desde'],$f['fecha_hasta']);if(!$d)throw new InvalidArgumentException('Cliente no encontrado.');return array_merge($f,$d);}
    private function id($v):?int{return $v===null||$v===''?null:max(1,(int)$v);}
}
