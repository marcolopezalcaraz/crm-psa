<?php

final class ProspectoRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function buscarPorId(int $id, ?int $responsibleScope = null): ?array
    {
        $sql='SELECT * FROM clientes_potenciales WHERE id = ?';$params=[$id];
        if($responsibleScope!==null){$sql.=' AND responsable_id=?';$params[]=$responsibleScope;}
        $stmt = $this->pdo->prepare($sql);$stmt->execute($params);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ?: null;
    }

    public function detallePorId(int $id, ?int $responsibleScope = null): ?array
    {
        $stmt = $this->pdo->prepare('SELECT cp.*, e.nombre AS ente_nombre, r.nombre AS rubro_nombre,
            u.name AS responsable_nombre
            FROM clientes_potenciales cp
            LEFT JOIN ente e ON e.id = cp.ente_id
            LEFT JOIN rubro r ON r.id = cp.rubro_id
            LEFT JOIN users u ON u.id = cp.responsable_id
            WHERE cp.id = ?'.($responsibleScope!==null?' AND cp.responsable_id=?':''));
        $params=[$id];if($responsibleScope!==null)$params[]=$responsibleScope;$stmt->execute($params);
        $fila = $stmt->fetch(PDO::FETCH_ASSOC);
        return $fila ?: null;
    }

    public function existeRuc(string $ruc, ?int $exceptoId = null): bool
    {
        $sql = 'SELECT 1 FROM clientes_potenciales WHERE ruc = ?';
        $params = [$ruc];
        if ($exceptoId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $exceptoId;
        }
        $stmt = $this->pdo->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);
        return (bool) $stmt->fetchColumn();
    }

    public function crear(array $datos): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO clientes_potenciales
            (ruc, nombre, empresa, ente_id, rubro_id, email, telefono, direccion, ciudad,
             fuente_contacto, empresa_referida, fecha_contacto, estado, probabilidad_conversion,
             valor_estimado, notas, resumen, recomendacion, fecha_proximo_contacto, prioridad,
             responsable_id, etapa_venta)
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute($this->parametros($datos));
        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(int $id, array $datos): void
    {
        $stmt = $this->pdo->prepare('UPDATE clientes_potenciales SET
            ruc=?, nombre=?, empresa=?, ente_id=?, rubro_id=?, email=?, telefono=?, direccion=?,
            ciudad=?, fuente_contacto=?, empresa_referida=?, fecha_contacto=?, estado=?,
            probabilidad_conversion=?, valor_estimado=?, notas=?, resumen=?, recomendacion=?,
            fecha_proximo_contacto=?, prioridad=?, responsable_id=?, etapa_venta=? WHERE id=?');
        $params = $this->parametros($datos);
        $params[] = $id;
        $stmt->execute($params);
    }

    public function reemplazarServicios(int $prospectoId, array $servicios): void
    {
        $this->pdo->prepare('DELETE FROM prospectos_servicios WHERE prospecto_id = ?')->execute([$prospectoId]);
        if (!$servicios) {
            return;
        }
        $stmt = $this->pdo->prepare('INSERT INTO prospectos_servicios (prospecto_id, servicio_id) VALUES (?, ?)');
        foreach ($servicios as $servicioId) {
            $stmt->execute([$prospectoId, (int) $servicioId]);
        }
    }

    public function serviciosSeleccionados(int $prospectoId): array
    {
        $stmt = $this->pdo->prepare('SELECT ps.servicio_id, s.nombre AS servicio_nombre,
            s.categoria_id, c.nombre AS categoria_nombre
            FROM prospectos_servicios ps
            INNER JOIN servicios s ON s.id = ps.servicio_id
            INNER JOIN categoria c ON c.id = s.categoria_id
            WHERE ps.prospecto_id = ? ORDER BY c.nombre, s.nombre');
        $stmt->execute([$prospectoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cantidadOportunidades(int $prospectoId): int
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM oportunidades WHERE cliente_potencial_id = ?');
        $stmt->execute([$prospectoId]);
        return (int) $stmt->fetchColumn();
    }

    public function eliminar(int $prospectoId): void
    {
        $this->pdo->prepare('DELETE FROM clientes_potenciales WHERE id = ?')->execute([$prospectoId]);
    }

    public function datosDashboard(?int $responsibleScope = null): array
    {
        $conteos = ['total'=>0, 'Nuevo'=>0, 'Contactado'=>0, 'Calificado'=>0, 'Convertido'=>0];
        $where=$responsibleScope!==null?' WHERE responsable_id='.(int)$responsibleScope:'';
        foreach ($this->consultar('SELECT estado, COUNT(*) AS total FROM clientes_potenciales'.$where.' GROUP BY estado') as $fila) {
            $conteos['total'] += (int) $fila['total'];
            $conteos[$fila['estado']] = (int) $fila['total'];
        }
        return [
            'conteos' => $conteos,
            'prospectos' => $this->consultar('SELECT * FROM clientes_potenciales'.$where.' ORDER BY created_at DESC'),
        ];
    }

    public function catalogosFormulario(): array
    {
        return [
            'servicios' => $this->consultar('SELECT id, nombre, categoria FROM servicios WHERE activo = 1 ORDER BY categoria, nombre'),
            'responsables' => $this->consultar("SELECT id, name FROM users WHERE rol IN ('admin','agente') ORDER BY name"),
            'ciudades' => $this->consultar('SELECT id, nombre FROM ciudades ORDER BY nombre'),
            'entes' => $this->consultar('SELECT id, nombre FROM ente WHERE activo = 1 ORDER BY nombre'),
            'rubros' => $this->consultar('SELECT id, nombre FROM rubro WHERE activo = 1 ORDER BY nombre'),
            'clientes_referencia' => $this->consultar("SELECT id, nombre FROM clientes WHERE estado = 'Activo' ORDER BY nombre"),
            'usuarios_referidos' => $this->consultar('SELECT id, name, rol, activo FROM users ORDER BY name'),
        ];
    }

    private function consultar(string $sql): array
    {
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    private function parametros(array $d): array
    {
        return [
            $d['ruc'], $d['empresa'], $d['empresa'], $d['ente_id'], $d['rubro_id'],
            $d['email'], $d['telefono'], $d['direccion'], $d['ciudad'], $d['fuente_contacto'],
            $d['empresa_referida'], $d['fecha_contacto'], $d['estado'], $d['probabilidad_conversion'],
            $d['valor_estimado'], $d['notas'], $d['resumen'], $d['recomendacion'],
            $d['fecha_proximo_contacto'], $d['prioridad'], $d['responsable_id'], $d['etapa_venta'],
        ];
    }
}
