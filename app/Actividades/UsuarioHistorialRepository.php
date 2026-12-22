<?php

final class UsuarioHistorialRepository
{
    public function __construct(private PDO $pdo) {}

    public function top5(int $usuarioId): array
    {
        $s=$this->pdo->prepare('SELECT posicion,horas_totales,mes,anio,fecha_registro FROM top5_mensual WHERE user_id=? ORDER BY anio DESC,mes DESC LIMIT 10');
        $s->execute([$usuarioId]); return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    public function dashboardArchivado(int $usuarioId,string $mes): ?array
    {
        $s=$this->pdo->prepare('SELECT * FROM historial_dashboard_agente WHERE usuario_id=? AND mes=?');
        $s->execute([$usuarioId,$mes]); return $s->fetch(PDO::FETCH_ASSOC)?:null;
    }

    public function resumenRegistros(int $usuarioId,string $mes): array
    {
        $s=$this->pdo->prepare("SELECT COALESCE(SUM(TIMESTAMPDIFF(MINUTE,hora_inicio,hora_fin))/60,0) total_horas,COUNT(*) total_actividades,COUNT(DISTINCT cliente_id) total_clientes FROM registros WHERE user_id=? AND fecha_actividad LIKE ?");
        $s->execute([$usuarioId,$mes.'%']); return $s->fetch(PDO::FETCH_ASSOC)?:['total_horas'=>0,'total_actividades'=>0,'total_clientes'=>0];
    }

    public function tendencias(int $usuarioId): array
    {
        $s=$this->pdo->prepare("SELECT DATE_FORMAT(fecha_actividad,'%Y-%m') mes,COUNT(*) total_actividades,COALESCE(SUM(TIMESTAMPDIFF(MINUTE,hora_inicio,hora_fin))/60,0) total_horas,COUNT(DISTINCT cliente_id) total_clientes FROM registros WHERE user_id=? AND fecha_actividad>=DATE_SUB(CURRENT_DATE,INTERVAL 6 MONTH) GROUP BY DATE_FORMAT(fecha_actividad,'%Y-%m') ORDER BY mes");
        $s->execute([$usuarioId]); return $s->fetchAll(PDO::FETCH_ASSOC);
    }

    public function diasSinRegistro(int $usuarioId,string $mes): array
    {
        $primero=$mes.'-01'; $ultimo=date('Y-m-t',strtotime($primero)); $dias=[];
        for($d=1,$total=(int)date('t',strtotime($primero));$d<=$total;$d++)$dias[]=sprintf('%02d',$d);
        $s=$this->pdo->prepare('SELECT DISTINCT DAY(fecha_actividad) FROM registros WHERE user_id=? AND fecha_actividad BETWEEN ? AND ?');
        $s->execute([$usuarioId,$primero,$ultimo]); $con=array_map(fn($d)=>sprintf('%02d',(int)$d),$s->fetchAll(PDO::FETCH_COLUMN));
        $sin=array_values(array_diff($dias,$con)); sort($sin); return ['dias_mes'=>$dias,'dias_sin_registros'=>$sin];
    }

    public function metas(int $usuarioId,string $mes): array
    {
        $s=$this->pdo->prepare('SELECT * FROM historial_metas_alcanzadas WHERE user_id=? ORDER BY anio DESC,mes DESC LIMIT 6');$s->execute([$usuarioId]);$historicas=$s->fetchAll(PDO::FETCH_ASSOC);
        $s=$this->pdo->prepare('SELECT * FROM historial_metas_alcanzadas WHERE user_id=? AND mes=? AND anio=?');$s->execute([$usuarioId,(int)substr($mes,5,2),(int)substr($mes,0,4)]);
        return ['historicas'=>$historicas,'seleccionada'=>$s->fetch(PDO::FETCH_ASSOC)?:null];
    }
}
