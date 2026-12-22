<?php

final class SasyfReadRepository
{
    public function __construct(private PDO $pdo) {}

    public function resumen(): array
    {
        return $this->row($this->read(
            "SELECT
                DB_PROPERTY('Name') AS database_name,
                @@version AS server_version,
                CURRENT TIMESTAMP AS checked_at,
                (SELECT COUNT(*) FROM yml.personas_por_tipo WHERE tipo_de_persona = 2 AND estado = 'A') AS clientes,
                (SELECT COUNT(*) FROM yml.pedidos WHERE estado = 'A') AS contratos_activos,
                (SELECT COUNT(*) FROM yml.pedidos_plan_pago WHERE estado = 'A') AS cuotas_activas,
                (SELECT COUNT(*) FROM yml.ventas WHERE estado = 'A') AS ventas_activas"
        )->fetch());
    }

    public function buscarClientes(string $termino, int $limite = 25): array
    {
        $termino = trim($termino);
        if (mb_strlen($termino) < 2) {
            return [];
        }

        $limite = max(1, min($limite, 50));
        $texto = '%' . mb_strtoupper($termino) . '%';
        $rucLimpio = preg_replace('/[^0-9]/', '', $termino);
        $ruc = '%' . ($rucLimpio !== '' ? $rucLimpio : '__sin_coincidencia__') . '%';
        $stmt = $this->read(
            "SELECT TOP {$limite}
                p.persona,
                TRIM(ISNULL(p.razon_social, '')) AS nombre,
                TRIM(ISNULL(p.ruc, '')) AS ruc,
                ISNULL(p.estado, 'A') AS estado,
                (SELECT COUNT(*) FROM yml.pedidos pe WHERE pe.persona = p.persona AND pe.estado = 'A') AS contratos_activos
             FROM yml.personas p
             JOIN yml.personas_por_tipo pt
               ON pt.persona = p.persona
              AND pt.tipo_de_persona = 2
              AND pt.estado = 'A'
             WHERE UPPER(ISNULL(p.razon_social, '')) LIKE ?
                OR REPLACE(REPLACE(TRIM(ISNULL(p.ruc, '')), '-', ''), ' ', '') LIKE ?
             ORDER BY p.razon_social",
            [$texto, $ruc]
        );

        return $this->rows($stmt->fetchAll());
    }

    public function cliente(int $personaId): ?array
    {
        $stmt = $this->read(
            "SELECT TOP 1
                p.persona,
                TRIM(ISNULL(p.razon_social, '')) AS nombre,
                TRIM(ISNULL(p.ruc, '')) AS ruc,
                TRIM(ISNULL(p.direccion, '')) AS direccion,
                TRIM(ISNULL(p.mail_factura, '')) AS mail_factura,
                ISNULL(p.estado, 'A') AS estado
             FROM yml.personas p
             JOIN yml.personas_por_tipo pt
               ON pt.persona = p.persona
              AND pt.tipo_de_persona = 2
             WHERE p.persona = ?",
            [$personaId]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $this->row($row);
    }

    public function contratosCliente(int $personaId): array
    {
        $stmt = $this->read(
            "SELECT TOP 100
                p.pedido,
                p.nro_contrato,
                p.fecha,
                p.periodo_inicial,
                p.periodo_final,
                p.moneda,
                p.factor_de_cambio,
                p.tipo_factura,
                p.informe_para_factura,
                p.estado,
                TRIM(ISNULL(p.concepto_factura, '')) AS concepto_factura,
                TRIM(ISNULL(c.descripcion, '')) AS categoria,
                TRIM(ISNULL(g.razon_social, '')) AS gerente,
                ROUND(ISNULL(p.total_gravado_10, 0) + ISNULL(p.total_iva_10, 0)
                    + ISNULL(p.total_gravado_5, 0) + ISNULL(p.total_impuesto_5, 0)
                    + ISNULL(p.total_exento, 0), 2) AS total,
                p.saldo,
                (SELECT COUNT(*) FROM yml.pedidos_plan_pago pp WHERE pp.pedido = p.pedido) AS cuotas,
                (SELECT COUNT(*) FROM yml.ventas v WHERE v.pedido = p.pedido AND v.estado = 'A') AS ventas_activas
             FROM yml.pedidos p
             LEFT JOIN yml.categorias_contratos c ON c.item = p.categoria
             LEFT JOIN yml.personas g ON g.persona = p.gerente
             WHERE p.persona = ?
             ORDER BY p.periodo_final DESC, p.pedido DESC",
            [$personaId]
        );
        return $this->rows($stmt->fetchAll());
    }

    public function contrato(int $personaId, int $pedidoId): ?array
    {
        $stmt = $this->read(
            "SELECT TOP 1
                p.pedido,
                p.persona,
                p.nro_contrato,
                p.fecha,
                p.periodo_inicial,
                p.periodo_final,
                p.moneda,
                p.estado,
                TRIM(ISNULL(p.concepto_factura, '')) AS concepto_factura,
                TRIM(ISNULL(c.descripcion, '')) AS categoria
             FROM yml.pedidos p
             LEFT JOIN yml.categorias_contratos c ON c.item = p.categoria
             WHERE p.persona = ? AND p.pedido = ?",
            [$personaId, $pedidoId]
        );
        $row = $stmt->fetch();
        return $row === false ? null : $this->row($row);
    }

    public function cuotasContrato(int $pedidoId): array
    {
        $stmt = $this->read(
            "SELECT
                pp.item,
                pp.cuota,
                pp.vencimiento,
                pp.monto,
                pp.saldo,
                pp.fecha_informe,
                pp.estimacion_cobro,
                pp.estado,
                (SELECT TOP 1 v.venta
                   FROM yml.ventas v
                  WHERE v.pedido = pp.pedido AND v.item = pp.item AND v.estado = 'A'
                  ORDER BY v.venta DESC) AS venta_activa
             FROM yml.pedidos_plan_pago pp
             WHERE pp.pedido = ?
             ORDER BY pp.item",
            [$pedidoId]
        );
        return $this->rows($stmt->fetchAll());
    }

    public function cuotasCliente(int $personaId): array
    {
        $stmt = $this->read(
            "SELECT
                pp.pedido,
                pp.item,
                pp.cuota,
                pp.vencimiento,
                pp.monto,
                pp.saldo,
                pp.estado,
                p.moneda
             FROM yml.pedidos_plan_pago pp
             JOIN yml.pedidos p ON p.pedido = pp.pedido
             WHERE p.persona = ?
             ORDER BY pp.vencimiento, pp.pedido, pp.item",
            [$personaId]
        );
        return $this->rows($stmt->fetchAll());
    }

    public function ventasContrato(int $pedidoId): array
    {
        $stmt = $this->read(
            "SELECT
                v.venta,
                v.item,
                v.fecha,
                v.tipo_factura,
                v.docto_fisico,
                v.moneda,
                v.factor_de_cambio,
                ROUND(ISNULL(v.total_gravado_10, 0) + ISNULL(v.total_iva_10, 0)
                    + ISNULL(v.total_gravado_5, 0) + ISNULL(v.total_impuesto_5, 0)
                    + ISNULL(v.total_exento, 0), 2) AS total,
                v.saldo,
                v.estado,
                v.subir_factura_electronica,
                TRIM(ISNULL(v.estado_de, '')) AS estado_electronico,
                TRIM(ISNULL(v.cdc, '')) AS cdc
             FROM yml.ventas v
             WHERE v.pedido = ?
             ORDER BY v.fecha DESC, v.venta DESC",
            [$pedidoId]
        );
        return $this->rows($stmt->fetchAll());
    }

    public function ventasCliente(int $personaId): array
    {
        $stmt = $this->read(
            "SELECT
                v.pedido,
                v.venta,
                v.item,
                v.fecha,
                v.tipo_factura,
                v.docto_fisico,
                v.moneda,
                ROUND(ISNULL(v.total_gravado_10, 0) + ISNULL(v.total_iva_10, 0)
                    + ISNULL(v.total_gravado_5, 0) + ISNULL(v.total_impuesto_5, 0)
                    + ISNULL(v.total_exento, 0), 2) AS total,
                v.saldo,
                v.estado,
                TRIM(ISNULL(v.estado_de, '')) AS estado_electronico
             FROM yml.ventas v
             JOIN yml.pedidos p ON p.pedido = v.pedido
             WHERE p.persona = ?
             ORDER BY v.fecha, v.pedido, v.venta",
            [$personaId]
        );
        return $this->rows($stmt->fetchAll());
    }

    private function read(string $sql, array $params = []): PDOStatement
    {
        $normalized = ltrim($sql);
        if (!preg_match('/^SELECT\b/i', $normalized) || str_contains($normalized, ';')) {
            throw new LogicException('El repositorio SASYF admite únicamente consultas de lectura simples.');
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    private function row(array $row): array
    {
        return array_change_key_case($row, CASE_LOWER);
    }

    private function rows(array $rows): array
    {
        return array_map(fn (array $row): array => $this->row($row), $rows);
    }
}
