<?php
final class ClienteReporteRepository
{
    public function __construct(private PDO $pdo) {}

    public function filtros(): array
    {
        return [
            'clientes' => $this->todos('SELECT id,nombre FROM clientes ORDER BY nombre'),
            'usuarios' => $this->todos('SELECT id,name FROM users ORDER BY name'),
            'departamentos' => $this->todos('SELECT id,nombre FROM departamentos ORDER BY nombre'),
        ];
    }

    public function resumen(array $f): array
    {
        [$where, $params] = $this->condiciones($f, true);
        $sql = "SELECT c.id cliente_id,c.nombre cliente_nombre,c.ruc,c.estado,
                       COUNT(r.id) total_actividades,
                       COALESCE(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin)),0) total_minutos_periodo,
                       MAX(r.fecha_actividad) ultima_actividad,COUNT(DISTINCT r.user_id) usuarios_involucrados
                FROM clientes c
                LEFT JOIN registros r ON r.cliente_id=c.id AND r.fecha_actividad BETWEEN :desde AND :hasta
                    AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL{$where}
                GROUP BY c.id,c.nombre,c.ruc,c.estado
                ORDER BY total_minutos_periodo DESC,total_actividades DESC";
        $rows = $this->preparar($sql, $params);
        foreach ($rows as &$row) {
            $minutos = (int)$row['total_minutos_periodo'];
            $row['total_horas'] = intdiv($minutos, 60);
            $row['total_minutos'] = $minutos % 60;
        }
        return $rows;
    }

    public function topClientes(array $f): array
    {
        [$where, $params] = $this->condiciones($f, false);
        return $this->preparar("SELECT c.nombre cliente,ROUND(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin))/60,2) horas
            FROM registros r JOIN clientes c ON c.id=r.cliente_id
            WHERE r.fecha_actividad BETWEEN :desde AND :hasta AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL{$where}
            GROUP BY c.id,c.nombre ORDER BY horas DESC LIMIT 10", $params);
    }

    public function distribucionDepartamentos(array $f): array
    {
        [$where, $params] = $this->condiciones($f, false, false);
        return $this->preparar("SELECT d.nombre departamento,ROUND(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin))/60,2) horas
            FROM registros r JOIN departamentos d ON d.id=r.departamento_id JOIN clientes c ON c.id=r.cliente_id
            WHERE r.fecha_actividad BETWEEN :desde AND :hasta AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL{$where}
            GROUP BY d.id,d.nombre ORDER BY horas DESC", $params);
    }

    public function detalle(int $clienteId, string $desde, string $hasta): ?array
    {
        $cliente = $this->uno('SELECT c.*,ci.nombre ciudad_nombre,e.nombre ente_nombre,r.nombre rubro_nombre,u.name gerente_nombre
            FROM clientes c LEFT JOIN ciudades ci ON ci.id=c.ciudad_id LEFT JOIN ente e ON e.id=c.ente_id
            LEFT JOIN rubro r ON r.id=c.rubro_id LEFT JOIN users u ON u.id=c.gerente_id WHERE c.id=?', [$clienteId]);
        if (!$cliente) return null;
        $base = [$clienteId, $desde, $hasta];
        $actividades = $this->prepararPosicional('SELECT r.fecha_actividad,r.hora_inicio,r.hora_fin,r.comentario_adicional,r.mes,r.ejercicio_anio,
            u.name usuario_nombre,d.nombre departamento_nombre,a.descripcion actividad_nombre,
            TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin) minutos_totales,
            FLOOR(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin)/60) horas,
            MOD(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin),60) minutos
            FROM registros r LEFT JOIN users u ON u.id=r.user_id LEFT JOIN departamentos d ON d.id=r.departamento_id
            LEFT JOIN actividades a ON a.id=r.actividad_id WHERE r.cliente_id=? AND r.fecha_actividad BETWEEN ? AND ?
            AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL ORDER BY r.fecha_actividad DESC,r.hora_inicio DESC', $base);
        $agrupado = fn(string $join, string $nombre) => $this->prepararPosicional("SELECT {$nombre},COUNT(r.id) actividades,
            FLOOR(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin))/60) horas,
            MOD(SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin)),60) minutos FROM registros r {$join}
            WHERE r.cliente_id=? AND r.fecha_actividad BETWEEN ? AND ? AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
            GROUP BY 1 ORDER BY SUM(TIMESTAMPDIFF(MINUTE,r.hora_inicio,r.hora_fin)) DESC", $base);
        $totalMinutos = array_sum(array_map(fn($a)=>(int)$a['minutos_totales'], $actividades));
        return ['cliente'=>$cliente,'actividades'=>$actividades,
            'resumen_departamentos'=>$agrupado('JOIN departamentos d ON d.id=r.departamento_id','d.nombre departamento'),
            'resumen_usuarios'=>$agrupado('JOIN users u ON u.id=r.user_id','u.name usuario'),
            'total_actividades'=>count($actividades),'total_horas'=>intdiv($totalMinutos,60),'total_minutos'=>$totalMinutos%60];
    }

    private function condiciones(array $f, bool $enJoin, bool $incluirDepartamento=true): array
    {
        $prefix = $enJoin ? ' AND ' : ' AND ';
        $sql=''; $params=['desde'=>$f['fecha_desde'],'hasta'=>$f['fecha_hasta']];
        foreach (['cliente_id'=>'c.id','usuario_id'=>'r.user_id'] as $key=>$col) if ($f[$key] !== null) {$sql.=$prefix."{$col}=:{$key}";$params[$key]=$f[$key];}
        if ($incluirDepartamento && $f['departamento_id'] !== null) {$sql.=$prefix.'r.departamento_id=:departamento_id';$params['departamento_id']=$f['departamento_id'];}
        return [$sql,$params];
    }
    private function preparar(string $sql,array $params):array{$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetchAll(PDO::FETCH_ASSOC);}
    private function prepararPosicional(string $sql,array $params):array{$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetchAll(PDO::FETCH_ASSOC);}
    private function uno(string $sql,array $params):?array{$s=$this->pdo->prepare($sql);$s->execute($params);return$s->fetch(PDO::FETCH_ASSOC)?:null;}
    private function todos(string $sql):array{return$this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);}
}
