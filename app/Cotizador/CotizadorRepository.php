<?php

final class CotizadorRepository
{
    public function __construct(private PDO $pdo) {}

    public function schemaDisponible(): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'cotizaciones' LIMIT 1");
        $stmt->execute();
        return (bool) $stmt->fetchColumn();
    }

    public function buscarEntidadesCotizables(string $busqueda, int $limite = 20, ?int $scope = null): array
    {
        $like='%'.$busqueda.'%';
        $scopeCliente=$scope!==null?' AND gerente_id=?':'';
        $scopeProspecto=$scope!==null?' AND responsable_id=?':'';
        $sql="SELECT entidad.id,entidad.nombre,entidad.ruc,entidad.tipo FROM (
            SELECT id,nombre,ruc,'cliente' tipo FROM clientes
            WHERE estado='Activo' AND (nombre LIKE ? OR ruc LIKE ?){$scopeCliente}
            UNION ALL
            SELECT id,COALESCE(NULLIF(TRIM(empresa),''),nombre) nombre,ruc,'prospecto' tipo
            FROM clientes_potenciales
            WHERE estado NOT IN ('Convertido','Descartado')
              AND (nombre LIKE ? OR empresa LIKE ? OR ruc LIKE ?){$scopeProspecto}
        ) entidad ORDER BY entidad.nombre,entidad.tipo LIMIT ?";
        $params=[$like,$like];if($scope!==null)$params[]=$scope;
        array_push($params,$like,$like,$like);if($scope!==null)$params[]=$scope;
        $stmt=$this->pdo->prepare($sql);$position=1;
        foreach($params as $value)$stmt->bindValue($position++,$value,is_int($value)?PDO::PARAM_INT:PDO::PARAM_STR);
        $stmt->bindValue($position,max(1,min(50,$limite)),PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarClientesActivos(string $busqueda,int $limite=20,?int $scope=null):array
    {
        return array_values(array_filter($this->buscarEntidadesCotizables($busqueda,$limite,$scope),static fn(array $fila):bool=>$fila['tipo']==='cliente'));
    }

    public function administradoresActivos(): array
    {
        return $this->pdo->query("SELECT id, name
            FROM users
            WHERE rol = 'admin' AND activo = 1
            ORDER BY name")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function clienteActivoExiste(string $nombre): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM clientes
            WHERE nombre = ? AND estado = 'Activo' LIMIT 1");
        $stmt->execute([$nombre]);
        return (bool) $stmt->fetchColumn();
    }

    public function entidadCotizableExiste(string $nombre,string $tipo):bool
    {
        if($tipo==='cliente')return $this->clienteActivoExiste($nombre);
        if($tipo!=='prospecto')return false;
        $stmt=$this->pdo->prepare("SELECT 1 FROM clientes_potenciales
            WHERE COALESCE(NULLIF(TRIM(empresa),''),nombre)=?
              AND estado NOT IN ('Convertido','Descartado') LIMIT 1");
        $stmt->execute([$nombre]);
        return(bool)$stmt->fetchColumn();
    }

    public function administradorActivoExiste(string $nombre): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM users
            WHERE name = ? AND rol = 'admin' AND activo = 1 LIMIT 1");
        $stmt->execute([$nombre]);
        return (bool) $stmt->fetchColumn();
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO cotizaciones
            (numero, cliente, responsable, area, servicio, modo, lugar, detalle_json,
             precio_sugerido_sin_iva, precio_final_sin_iva, iva, precio_final_con_iva,
             comision, margen_neto, margen_porcentaje, creado_por)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $temporal = 'PEND-' . bin2hex(random_bytes(8));
        $stmt->execute([
            $temporal, $datos['cliente'], $datos['responsable'], $datos['area'], $datos['servicio'],
            $datos['modo'], $datos['lugar'], json_encode($datos['detalle'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            $datos['precio_sugerido_sin_iva'], $datos['precio_final_sin_iva'], $datos['iva'],
            $datos['precio_final_con_iva'], $datos['comision'], $datos['margen_neto'],
            $datos['margen_porcentaje'], $datos['creado_por'],
        ]);
        $id = (int) $this->pdo->lastInsertId();
        $numero = sprintf('COT-%s-%05d', date('Y'), $id);
        $this->pdo->prepare('UPDATE cotizaciones SET numero = ? WHERE id = ?')->execute([$numero, $id]);
        return $id;
    }

    public function recientes(int $limite = 20): array
    {
        $stmt = $this->pdo->prepare('SELECT c.*, u.name creado_por_nombre
            FROM cotizaciones c JOIN users u ON u.id = c.creado_por
            ORDER BY c.id DESC LIMIT ?');
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
