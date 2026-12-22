<?php
final class ContactoRepository
{
    public function __construct(private PDO $pdo) {}

    public function listar(string $canal = '', string $tipo = '', ?int $scope = null): array
    {
        $sql = "SELECT c.*, CASE WHEN c.tipo_entidad='prospecto' THEN cp.nombre WHEN c.tipo_entidad='cliente' THEN cl.nombre ELSE 'N/A' END cliente_nombre, CASE WHEN c.tipo_entidad='prospecto' THEN 'Cliente Potencial' WHEN c.tipo_entidad='cliente' THEN 'Cliente' ELSE 'N/A' END tipo_cliente FROM contactos_cliente c LEFT JOIN clientes_potenciales cp ON c.cliente_id=cp.id AND c.tipo_entidad='prospecto' LEFT JOIN clientes cl ON c.cliente_id=cl.id AND c.tipo_entidad='cliente' WHERE 1=1";
        $params = [];
        if($scope!==null){$sql.=" AND ((c.tipo_entidad='cliente' AND cl.gerente_id=?) OR (c.tipo_entidad='prospecto' AND cp.responsable_id=?))";$params[]=$scope;$params[]=$scope;}
        if ($canal !== '') { $sql .= ' AND c.canal_preferido=?'; $params[] = $canal; }
        if ($tipo === 'Cliente') $sql .= " AND c.tipo_entidad='cliente'";
        if ($tipo === 'Cliente Potencial') $sql .= " AND c.tipo_entidad='prospecto'";
        $stmt = $this->pdo->prepare($sql.' ORDER BY c.nombre');
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function metricas(?int $scope = null): array
    {
        $sql="SELECT COUNT(*) total,SUM(cc.tipo_entidad='cliente') clientes,SUM(cc.tipo_entidad='prospecto') prospectos FROM contactos_cliente cc LEFT JOIN clientes cl ON cl.id=cc.cliente_id AND cc.tipo_entidad='cliente' LEFT JOIN clientes_potenciales cp ON cp.id=cc.cliente_id AND cc.tipo_entidad='prospecto'";$params=[];if($scope!==null){$sql.=" WHERE (cc.tipo_entidad='cliente' AND cl.gerente_id=?) OR (cc.tipo_entidad='prospecto' AND cp.responsable_id=?)";$params=[$scope,$scope];}$stmt=$this->pdo->prepare($sql);$stmt->execute($params);$row=$stmt->fetch(PDO::FETCH_ASSOC)?:[];
        return array_map('intval', $row);
    }

    public function catalogos(?int $scope = null): array
    {
        return [
            'clientes' => $this->pdo->query("SELECT id,nombre FROM clientes WHERE estado='Activo'".($scope!==null?' AND gerente_id='.(int)$scope:'').' ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC),
            'prospectos' => $this->pdo->query('SELECT id,nombre FROM clientes_potenciales'.($scope!==null?' WHERE responsable_id='.(int)$scope:'').' ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC),
        ];
    }

    public function buscar(int $id, ?int $scope = null): ?array
    {
        $sql="SELECT c.*,CASE WHEN c.tipo_entidad='prospecto' THEN 'potencial' WHEN c.tipo_entidad='cliente' THEN 'cliente' ELSE 'desconocido' END tipo_cliente FROM contactos_cliente c LEFT JOIN clientes cl ON cl.id=c.cliente_id AND c.tipo_entidad='cliente' LEFT JOIN clientes_potenciales cp ON cp.id=c.cliente_id AND c.tipo_entidad='prospecto' WHERE c.id=?";$params=[$id];if($scope!==null){$sql.=" AND ((c.tipo_entidad='cliente' AND cl.gerente_id=?) OR (c.tipo_entidad='prospecto' AND cp.responsable_id=?))";$params[]=$scope;$params[]=$scope;}$stmt=$this->pdo->prepare($sql);$stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function entidadExiste(string $tipo, int $id): bool
    {
        $tabla = $tipo === 'cliente' ? 'clientes' : 'clientes_potenciales';
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$tabla} WHERE id=?");
        $stmt->execute([$id]);
        return (bool) $stmt->fetchColumn();
    }

    public function crear(array $d): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO contactos_cliente(cliente_id,tipo_entidad,nombre,cargo,email,telefono,canal_preferido,notas) VALUES(?,?,?,?,?,?,?,?)');
        $stmt->execute([$d['cliente_id'],$d['tipo_entidad'],$d['nombre'],$d['cargo'],$d['email'],$d['telefono'],$d['canal_preferido'],$d['notas']]);
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $d): void
    {
        $stmt = $this->pdo->prepare('UPDATE contactos_cliente SET cliente_id=?,tipo_entidad=?,nombre=?,cargo=?,email=?,telefono=?,canal_preferido=?,notas=? WHERE id=?');
        $stmt->execute([$d['cliente_id'],$d['tipo_entidad'],$d['nombre'],$d['cargo'],$d['email'],$d['telefono'],$d['canal_preferido'],$d['notas'],$id]);
    }

    public function eliminar(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM contactos_cliente WHERE id=?');
        $stmt->execute([$id]);
    }
}
