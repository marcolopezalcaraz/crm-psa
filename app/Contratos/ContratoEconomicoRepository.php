<?php

final class ContratoEconomicoRepository
{
    public function __construct(private PDO $pdo) {}

    public function schemaDisponible(): bool
    {
        foreach (['cargos_profesionales', 'cargos_tarifas_hora', 'usuarios_costos_hora', 'contrato_horas_cargo', 'contrato_equipo_cargos'] as $tabla) {
            $stmt = $this->pdo->prepare('SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
            $stmt->execute([$tabla]);
            if (!$stmt->fetchColumn()) {
                return false;
            }
        }
        return $this->columnaCargoDisponible();
    }

    public function cargos(bool $soloActivos = false): array
    {
        $sql = 'SELECT cp.*,
                       (SELECT cth.tarifa_hora FROM cargos_tarifas_hora cth
                        WHERE cth.cargo_id = cp.id AND cth.activo = 1
                          AND cth.vigente_desde <= CURDATE()
                          AND (cth.vigente_hasta IS NULL OR cth.vigente_hasta >= CURDATE())
                        ORDER BY cth.vigente_desde DESC, cth.id DESC LIMIT 1) tarifa_vigente,
                       (SELECT cth.moneda FROM cargos_tarifas_hora cth
                        WHERE cth.cargo_id = cp.id AND cth.activo = 1
                          AND cth.vigente_desde <= CURDATE()
                          AND (cth.vigente_hasta IS NULL OR cth.vigente_hasta >= CURDATE())
                        ORDER BY cth.vigente_desde DESC, cth.id DESC LIMIT 1) tarifa_moneda
                FROM cargos_profesionales cp';
        if ($soloActivos) {
            $sql .= ' WHERE cp.activo = 1';
        }
        return $this->pdo->query($sql . ' ORDER BY cp.nombre')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function usuarios(): array
    {
        return $this->pdo->query("SELECT u.id, u.name, u.email,
                    (SELECT uch.costo_hora FROM usuarios_costos_hora uch
                     WHERE uch.usuario_id = u.id AND uch.activo = 1
                       AND uch.vigente_desde <= CURDATE()
                       AND (uch.vigente_hasta IS NULL OR uch.vigente_hasta >= CURDATE())
                     ORDER BY uch.vigente_desde DESC, uch.id DESC LIMIT 1) costo_vigente,
                    (SELECT uch.moneda FROM usuarios_costos_hora uch
                     WHERE uch.usuario_id = u.id AND uch.activo = 1
                       AND uch.vigente_desde <= CURDATE()
                       AND (uch.vigente_hasta IS NULL OR uch.vigente_hasta >= CURDATE())
                     ORDER BY uch.vigente_desde DESC, uch.id DESC LIMIT 1) costo_moneda
                FROM users u WHERE u.activo = 1 ORDER BY u.name")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function costosHistoricos(): array
    {
        return $this->pdo->query('SELECT uch.*, u.name usuario_nombre, a.name creado_por_nombre
                FROM usuarios_costos_hora uch
                JOIN users u ON u.id = uch.usuario_id
                JOIN users a ON a.id = uch.creado_por
                WHERE uch.activo = 1
                ORDER BY uch.vigente_desde DESC, uch.id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tarifasHistoricas(): array
    {
        return $this->pdo->query('SELECT cth.*, cp.nombre cargo_nombre, u.name creado_por_nombre
                FROM cargos_tarifas_hora cth
                JOIN cargos_profesionales cp ON cp.id = cth.cargo_id
                JOIN users u ON u.id = cth.creado_por
                WHERE cth.activo = 1
                ORDER BY cth.vigente_desde DESC, cth.id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contrato(int $contratoId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT c.*, cli.nombre cliente_nombre
                FROM contratos c JOIN clientes cli ON cli.id = c.cliente_id WHERE c.id = ?');
        $stmt->execute([$contratoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function equipoContrato(array $usuarioIds): array
    {
        $usuarioIds = array_values(array_unique(array_filter(array_map('intval', $usuarioIds))));
        if (!$usuarioIds) {
            return [];
        }
        $ph = implode(',', array_fill(0, count($usuarioIds), '?'));
        $stmt = $this->pdo->prepare("SELECT u.id, u.name, u.email, u.cargo_profesional_id,
                    cp.nombre cargo_profesional_nombre
                FROM users u
                LEFT JOIN cargos_profesionales cp
                    ON cp.id = u.cargo_profesional_id AND cp.activo = 1
                WHERE u.id IN ({$ph})
                ORDER BY u.name");
        $stmt->execute($usuarioIds);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function presupuestoContrato(int $contratoId): array
    {
        $stmt = $this->pdo->prepare('SELECT chc.*, cp.nombre cargo_nombre
                FROM contrato_horas_cargo chc JOIN cargos_profesionales cp ON cp.id = chc.cargo_id
                WHERE chc.contrato_id = ? ORDER BY cp.nombre');
        $stmt->execute([$contratoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cargosEquipoContrato(int $contratoId): array
    {
        $stmt = $this->pdo->prepare('SELECT cec.*, cp.nombre cargo_nombre, u.name usuario_nombre
                FROM contrato_equipo_cargos cec
                JOIN cargos_profesionales cp ON cp.id = cec.cargo_id
                JOIN users u ON u.id = cec.usuario_id
                WHERE cec.contrato_id = ? ORDER BY u.name');
        $stmt->execute([$contratoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actividadesContrato(int $contratoId, bool $incluirCostos = true): array
    {
        $condicion = contratos_asignaciones_condicion_horas_cuentan_contrato('r');
        $camposCosto = $incluirCostos ? "
                       (SELECT uch.costo_hora FROM usuarios_costos_hora uch
                        WHERE uch.usuario_id = r.user_id AND uch.activo = 1
                          AND uch.vigente_desde <= r.fecha_actividad
                          AND (uch.vigente_hasta IS NULL OR uch.vigente_hasta >= r.fecha_actividad)
                        ORDER BY uch.vigente_desde DESC, uch.id DESC LIMIT 1) costo_hora,
                       (SELECT uch.moneda FROM usuarios_costos_hora uch
                        WHERE uch.usuario_id = r.user_id AND uch.activo = 1
                          AND uch.vigente_desde <= r.fecha_actividad
                          AND (uch.vigente_hasta IS NULL OR uch.vigente_hasta >= r.fecha_actividad)
                        ORDER BY uch.vigente_desde DESC, uch.id DESC LIMIT 1) costo_moneda" : 'NULL costo_hora, NULL costo_moneda';
        $stmt = $this->pdo->prepare("SELECT r.id, r.user_id, r.fecha_actividad, r.hora_inicio, r.hora_fin,
                       COALESCE(r.cargo_id, cec.cargo_id) cargo_id,
                       u.name usuario_nombre, cp.nombre cargo_nombre, {$camposCosto}
                FROM registros r
                JOIN users u ON u.id = r.user_id
                LEFT JOIN contrato_equipo_cargos cec ON cec.contrato_id = r.contrato_id AND cec.usuario_id = r.user_id
                LEFT JOIN cargos_profesionales cp ON cp.id = COALESCE(r.cargo_id, cec.cargo_id)
                WHERE r.contrato_id = ? AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
                  AND {$condicion}
                ORDER BY r.fecha_actividad, r.id");
        $stmt->execute([$contratoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crearCargo(string $nombre, ?string $descripcion): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO cargos_profesionales (nombre, descripcion) VALUES (?, ?)');
        $stmt->execute([$nombre, $descripcion]);
    }

    public function tarifaCargoConInicio(int $cargoId, string $desde): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM cargos_tarifas_hora
                WHERE cargo_id = ? AND activo = 1 AND vigente_desde = ? LIMIT 1');
        $stmt->execute([$cargoId, $desde]);
        return (bool) $stmt->fetchColumn();
    }

    public function crearTarifaCargo(int $cargoId, float $tarifa, string $moneda, string $desde, int $actorId): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO cargos_tarifas_hora
                (cargo_id, tarifa_hora, moneda, vigente_desde, creado_por) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$cargoId, $tarifa, $moneda, $desde, $actorId]);
    }

    public function vigenciasTarifaCargo(int $cargoId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, tarifa_hora, moneda, vigente_desde
                FROM cargos_tarifas_hora WHERE cargo_id = ? AND activo = 1
                ORDER BY vigente_desde, id');
        $stmt->execute([$cargoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarFinTarifa(int $id, ?string $hasta): void
    {
        $stmt = $this->pdo->prepare('UPDATE cargos_tarifas_hora SET vigente_hasta = ? WHERE id = ?');
        $stmt->execute([$hasta, $id]);
    }

    public function desactivarTarifa(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE cargos_tarifas_hora SET activo = 0 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function crearCostoUsuario(int $usuarioId, float $costo, string $moneda, string $desde, int $actorId): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO usuarios_costos_hora
                (usuario_id, costo_hora, moneda, vigente_desde, creado_por)
                VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$usuarioId, $costo, $moneda, $desde, $actorId]);
    }

    public function costoUsuarioConInicio(int $usuarioId, string $desde): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM usuarios_costos_hora
            WHERE usuario_id = ? AND activo = 1 AND vigente_desde = ? LIMIT 1');
        $stmt->execute([$usuarioId, $desde]);
        return (bool) $stmt->fetchColumn();
    }

    public function vigenciasCostoUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare('SELECT id, costo_hora, moneda, vigente_desde
                FROM usuarios_costos_hora WHERE usuario_id = ? AND activo = 1
                ORDER BY vigente_desde, id');
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizarFinCosto(int $id, ?string $hasta): void
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios_costos_hora SET vigente_hasta = ? WHERE id = ?');
        $stmt->execute([$hasta, $id]);
    }

    public function desactivarCosto(int $id): void
    {
        $stmt = $this->pdo->prepare('UPDATE usuarios_costos_hora SET activo = 0 WHERE id = ?');
        $stmt->execute([$id]);
    }

    public function reemplazarPresupuesto(int $contratoId, array $filas): void
    {
        $this->pdo->prepare('DELETE FROM contrato_horas_cargo WHERE contrato_id = ?')->execute([$contratoId]);
        $stmt = $this->pdo->prepare('INSERT INTO contrato_horas_cargo
                (contrato_id, cargo_id, horas_presupuestadas, tarifa_venta_hora, moneda)
                VALUES (?, ?, ?, ?, ?)');
        foreach ($filas as $fila) {
            $stmt->execute([$contratoId, $fila['cargo_id'], $fila['horas'], $fila['tarifa'], $fila['moneda']]);
        }
    }

    public function reemplazarCargosEquipo(int $contratoId, array $asignaciones, int $actorId): void
    {
        $this->pdo->prepare('DELETE FROM contrato_equipo_cargos WHERE contrato_id = ?')->execute([$contratoId]);
        $stmt = $this->pdo->prepare('INSERT INTO contrato_equipo_cargos
                (contrato_id, usuario_id, cargo_id, asignado_por) VALUES (?, ?, ?, ?)');
        foreach ($asignaciones as $usuarioId => $cargoId) {
            $stmt->execute([$contratoId, $usuarioId, $cargoId, $actorId]);
        }
    }

    public function fijarCargosEnRegistrosSinClasificar(int $contratoId, array $asignaciones): void
    {
        $stmt = $this->pdo->prepare('UPDATE registros SET cargo_id = ?
            WHERE contrato_id = ? AND user_id = ? AND cargo_id IS NULL');
        foreach ($asignaciones as $usuarioId => $cargoId) {
            $stmt->execute([$cargoId, $contratoId, $usuarioId]);
        }
    }

    public function actualizarHorasContrato(int $contratoId, float $horas): void
    {
        $this->pdo->prepare('UPDATE contratos SET horas_estimadas = ?, fecha_actualizacion = NOW() WHERE id = ?')
            ->execute([$horas, $contratoId]);
    }

    public function cargoUsuarioContrato(int $contratoId, int $usuarioId): ?int
    {
        $stmt = $this->pdo->prepare('SELECT cargo_id FROM contrato_equipo_cargos WHERE contrato_id = ? AND usuario_id = ?');
        $stmt->execute([$contratoId, $usuarioId]);
        $id = $stmt->fetchColumn();
        return $id !== false ? (int) $id : null;
    }

    public function columnaCargoDisponible(): bool
    {
        $stmt = $this->pdo->prepare("SELECT 1 FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'registros' AND column_name = 'cargo_id'");
        $stmt->execute();
        return (bool) $stmt->fetchColumn();
    }
}
