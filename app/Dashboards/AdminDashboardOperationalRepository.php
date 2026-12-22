<?php

final class AdminDashboardOperationalRepository
{
    private const MARGEN_MINIMO = 25.0;

    public function __construct(private PDO $pdo) {}

    public static function vacio(): array
    {
        return [
            'operacion_disponible' => false,
            'economia_disponible' => false,
            'cotizador_disponible' => false,
            'ejecuciones' => [
                'en_progreso' => 0,
                'pausadas' => 0,
                'por_vencer' => 0,
            ],
            'tareas' => [
                'activas' => 0,
                'vencidas' => 0,
                'completadas_mes' => 0,
                'sin_responsable' => 0,
            ],
            'horas' => [
                'presupuestadas' => 0.0,
                'reales' => 0.0,
                'contratos_excedidos' => 0,
            ],
            'economia' => [
                'ingreso_comparable_pyg' => 0.0,
                'costo_conocido_pyg' => 0.0,
                'margen_estimado_pyg' => 0.0,
                'margen_porcentaje' => null,
                'contratos_bajo_margen' => 0,
                'contratos_sin_costo' => 0,
                'horas_sin_costo' => 0.0,
            ],
            'cotizador' => [
                'cantidad_mes' => 0,
                'total_mes_pyg' => 0.0,
                'margen_promedio' => null,
                'margen_bajo' => 0,
            ],
            'detalles' => [],
        ];
    }

    public function resumen(): array
    {
        $resumen = self::vacio();
        $tablasOperativas = ['contratos_ejecuciones', 'contratos_asignaciones', 'contratos_asignacion_responsables', 'registros'];
        if ($this->tablasDisponibles($tablasOperativas)) {
            $resumen['operacion_disponible'] = true;
            $resumen['ejecuciones'] = $this->resumenEjecuciones();
            $resumen['tareas'] = $this->resumenTareas();

            $contratos = $this->contratosVigentes();
            $economiaDisponible = $this->tablasDisponibles(['usuarios_costos_hora', 'contrato_horas_cargo']);
            $horasPorContrato = $this->horasPorContrato($economiaDisponible);
            $resumen['horas'] = $this->resumenHoras($contratos, $horasPorContrato);
            $resumen['detalles'] = $this->detallesOperativos($contratos, $horasPorContrato, $resumen);

            if ($economiaDisponible) {
                $resumen['economia_disponible'] = true;
                $resumen['economia'] = $this->resumenEconomico($contratos, $horasPorContrato);
            }
        }

        if ($this->tablasDisponibles(['cotizaciones'])) {
            $resumen['cotizador_disponible'] = true;
            $resumen['cotizador'] = $this->resumenCotizador();
        }

        return $resumen;
    }

    private function resumenEjecuciones(): array
    {
        $fila = $this->pdo->query("SELECT
                COALESCE(SUM(estado = 'en_progreso'), 0) en_progreso,
                COALESCE(SUM(estado = 'pausada'), 0) pausadas,
                COALESCE(SUM(
                    estado IN ('planificada', 'en_progreso')
                    AND periodo_hasta BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                ), 0) por_vencer
            FROM contratos_ejecuciones")->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'en_progreso' => (int) ($fila['en_progreso'] ?? 0),
            'pausadas' => (int) ($fila['pausadas'] ?? 0),
            'por_vencer' => (int) ($fila['por_vencer'] ?? 0),
        ];
    }

    private function resumenTareas(): array
    {
        $fila = $this->pdo->query("SELECT
                COALESCE(SUM(ca.estado IN ('pendiente', 'en_progreso')), 0) activas,
                COALESCE(SUM(
                    ca.estado IN ('pendiente', 'en_progreso')
                    AND ca.fecha_limite IS NOT NULL
                    AND ca.fecha_limite < CURDATE()
                ), 0) vencidas,
                COALESCE(SUM(
                    ca.estado = 'completada'
                    AND ca.completada_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                    AND ca.completada_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
                ), 0) completadas_mes,
                COALESCE(SUM(NOT EXISTS (
                    SELECT 1 FROM contratos_asignacion_responsables car
                    WHERE car.asignacion_id = ca.id
                )), 0) sin_responsable
            FROM contratos_asignaciones ca
            WHERE ca.tipo = 'tarea'")->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'activas' => (int) ($fila['activas'] ?? 0),
            'vencidas' => (int) ($fila['vencidas'] ?? 0),
            'completadas_mes' => (int) ($fila['completadas_mes'] ?? 0),
            'sin_responsable' => (int) ($fila['sin_responsable'] ?? 0),
        ];
    }

    private function contratosVigentes(): array
    {
        return $this->pdo->query("SELECT c.id, c.numero_contrato, c.moneda, c.valor_contratado,
                    c.tipo_cambio, c.horas_estimadas, cli.nombre cliente_nombre
                FROM contratos c
                JOIN clientes cli ON cli.id = c.cliente_id
                WHERE LOWER(c.estado) = 'vigente'")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    private function horasPorContrato(bool $incluirCostos): array
    {
        $condicion = contratos_asignaciones_condicion_horas_cuentan_contrato('r');
        if (!$incluirCostos) {
            $sql = "SELECT r.contrato_id,
                        COALESCE(SUM(TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60), 0) horas_reales,
                        0 horas_sin_costo,
                        0 costo_conocido_pyg
                    FROM registros r
                    JOIN contratos c ON c.id = r.contrato_id
                    WHERE r.contrato_id IS NOT NULL
                      AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
                      AND LOWER(c.estado) = 'vigente'
                      AND {$condicion}
                    GROUP BY r.contrato_id";
        } else {
            $sql = "SELECT costos.contrato_id,
                        COALESCE(SUM(costos.horas), 0) horas_reales,
                        COALESCE(SUM(CASE
                            WHEN costos.costo_hora IS NULL
                              OR (costos.costo_moneda = 'USD' AND COALESCE(costos.tipo_cambio, 0) <= 0)
                            THEN costos.horas ELSE 0 END), 0) horas_sin_costo,
                        COALESCE(SUM(CASE
                            WHEN costos.costo_hora IS NULL
                              OR (costos.costo_moneda = 'USD' AND COALESCE(costos.tipo_cambio, 0) <= 0)
                            THEN 0
                            ELSE costos.horas * costos.costo_hora *
                                CASE WHEN costos.costo_moneda = 'USD' THEN COALESCE(NULLIF(costos.tipo_cambio, 0), 0) ELSE 1 END
                        END), 0) costo_conocido_pyg
                    FROM (
                        SELECT r.contrato_id, c.tipo_cambio,
                            TIMESTAMPDIFF(MINUTE, r.hora_inicio, r.hora_fin) / 60 horas,
                            uch.costo_hora,
                            uch.moneda costo_moneda
                        FROM registros r
                        JOIN contratos c ON c.id = r.contrato_id
                        LEFT JOIN usuarios_costos_hora uch ON uch.id = (
                            SELECT uch2.id FROM usuarios_costos_hora uch2
                            WHERE uch2.usuario_id = r.user_id AND uch2.activo = 1
                              AND uch2.vigente_desde <= r.fecha_actividad
                              AND (uch2.vigente_hasta IS NULL OR uch2.vigente_hasta >= r.fecha_actividad)
                            ORDER BY uch2.vigente_desde DESC, uch2.id DESC LIMIT 1
                        )
                        WHERE r.contrato_id IS NOT NULL
                          AND r.hora_inicio IS NOT NULL AND r.hora_fin IS NOT NULL
                          AND LOWER(c.estado) = 'vigente'
                          AND {$condicion}
                    ) costos
                    GROUP BY costos.contrato_id";
        }

        $resultado = [];
        foreach ($this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $resultado[(int) $fila['contrato_id']] = [
                'horas_reales' => (float) $fila['horas_reales'],
                'horas_sin_costo' => (float) $fila['horas_sin_costo'],
                'costo_conocido_pyg' => (float) $fila['costo_conocido_pyg'],
            ];
        }
        return $resultado;
    }

    private function resumenHoras(array $contratos, array $horasPorContrato): array
    {
        $presupuestadas = 0.0;
        $reales = 0.0;
        $excedidos = 0;
        foreach ($contratos as $contrato) {
            $id = (int) $contrato['id'];
            $presupuesto = (float) ($contrato['horas_estimadas'] ?? 0);
            $real = (float) ($horasPorContrato[$id]['horas_reales'] ?? 0);
            $presupuestadas += $presupuesto;
            $reales += $real;
            if ($presupuesto > 0 && $real > $presupuesto) {
                $excedidos++;
            }
        }
        return [
            'presupuestadas' => round($presupuestadas, 2),
            'reales' => round($reales, 2),
            'contratos_excedidos' => $excedidos,
        ];
    }

    private function resumenEconomico(array $contratos, array $horasPorContrato): array
    {
        $ingreso = 0.0;
        $costo = 0.0;
        $horasSinCosto = 0.0;
        $contratosSinCosto = 0;
        $contratosBajoMargen = 0;

        foreach ($contratos as $contrato) {
            $id = (int) $contrato['id'];
            $tipoCambio = (float) ($contrato['tipo_cambio'] ?? 0);
            $ingresoContrato = (float) ($contrato['valor_contratado'] ?? 0);
            if (strtoupper((string) $contrato['moneda']) === 'USD') {
                if ($tipoCambio <= 0) {
                    continue;
                }
                $ingresoContrato *= $tipoCambio;
            }

            $horas = $horasPorContrato[$id] ?? ['horas_reales' => 0, 'horas_sin_costo' => 0, 'costo_conocido_pyg' => 0];
            $costoContrato = (float) $horas['costo_conocido_pyg'];
            $sinCostoContrato = (float) $horas['horas_sin_costo'];
            $ingreso += $ingresoContrato;
            $costo += $costoContrato;
            $horasSinCosto += $sinCostoContrato;
            if ($sinCostoContrato > 0) {
                $contratosSinCosto++;
            }
            if ((float) $horas['horas_reales'] > 0 && $sinCostoContrato <= 0 && $ingresoContrato > 0) {
                $margenContrato = (($ingresoContrato - $costoContrato) / $ingresoContrato) * 100;
                if ($margenContrato < self::MARGEN_MINIMO) {
                    $contratosBajoMargen++;
                }
            }
        }

        $margen = $ingreso - $costo;
        return [
            'ingreso_comparable_pyg' => round($ingreso, 2),
            'costo_conocido_pyg' => round($costo, 2),
            'margen_estimado_pyg' => round($margen, 2),
            'margen_porcentaje' => $ingreso > 0 ? round(($margen / $ingreso) * 100, 1) : null,
            'contratos_bajo_margen' => $contratosBajoMargen,
            'contratos_sin_costo' => $contratosSinCosto,
            'horas_sin_costo' => round($horasSinCosto, 2),
        ];
    }

    private function detallesOperativos(array $contratos, array $horasPorContrato, array $resumen): array
    {
        $horas = [];
        foreach ($contratos as $contrato) {
            $id = (int) $contrato['id'];
            $presupuesto = (float) ($contrato['horas_estimadas'] ?? 0);
            $reales = (float) ($horasPorContrato[$id]['horas_reales'] ?? 0);
            $horas[] = [
                'contrato_id' => $id,
                'titulo' => (string) ($contrato['numero_contrato'] ?: 'Contrato #'.$id),
                'subtitulo' => (string) ($contrato['cliente_nombre'] ?? ''),
                'meta' => number_format($presupuesto, 1, ',', '.').' h presupuestadas · '.number_format($reales, 1, ',', '.').' h reales',
                'presupuestadas' => $presupuesto,
                'reales' => $reales,
                'uso' => $presupuesto > 0 ? ($reales / $presupuesto) * 100 : 0,
            ];
        }

        $porPresupuesto = $horas;
        usort($porPresupuesto, static fn(array $a, array $b): int => $b['presupuestadas'] <=> $a['presupuestadas']);
        $porReales = $horas;
        usort($porReales, static fn(array $a, array $b): int => $b['reales'] <=> $a['reales']);
        $excedidos = array_values(array_filter($horas, static fn(array $fila): bool => $fila['presupuestadas'] > 0 && $fila['reales'] > $fila['presupuestadas']));
        usort($excedidos, static fn(array $a, array $b): int => $b['uso'] <=> $a['uso']);
        foreach ($excedidos as &$excedido) {
            $excedido['url'] = ContratoRoutes::detalle((int) $excedido['contrato_id']);
            $excedido['accion'] = 'Ver contrato';
        }
        unset($excedido);

        return [
            'ejecuciones_en_progreso' => $this->grupoDetalle('Ejecuciones en progreso', (int) $resumen['ejecuciones']['en_progreso'], $this->detalleEjecuciones('en_progreso')),
            'ejecuciones_pausadas' => $this->grupoDetalle('Ejecuciones pausadas', (int) $resumen['ejecuciones']['pausadas'], $this->detalleEjecuciones('pausada')),
            'tareas_activas' => $this->grupoDetalle('Tareas contractuales activas', (int) $resumen['tareas']['activas'], $this->detalleTareas('activas')),
            'tareas_vencidas' => $this->grupoDetalle('Tareas contractuales vencidas', (int) $resumen['tareas']['vencidas'], $this->detalleTareas('vencidas')),
            'horas_presupuestadas' => $this->grupoDetalle('Horas presupuestadas por contrato', count($porPresupuesto), $porPresupuesto),
            'horas_reales' => $this->grupoDetalle('Horas reales por contrato', count($porReales), $porReales),
            'contratos_excedidos' => $this->grupoDetalle('Contratos con horas excedidas', (int) $resumen['horas']['contratos_excedidos'], $excedidos),
            'tareas_completadas_mes' => $this->grupoDetalle('Tareas completadas este mes', (int) $resumen['tareas']['completadas_mes'], $this->detalleTareas('completadas_mes')),
        ];
    }

    private function detalleEjecuciones(string $estado): array
    {
        $stmt = $this->pdo->prepare("SELECT e.id, e.titulo, e.periodo_desde, e.periodo_hasta,
                    c.numero_contrato, cli.nombre cliente_nombre
                FROM contratos_ejecuciones e
                JOIN contratos c ON c.id = e.contrato_id
                JOIN clientes cli ON cli.id = c.cliente_id
                WHERE e.estado = ?
                ORDER BY COALESCE(e.periodo_hasta, '9999-12-31'), e.id DESC");
        $stmt->execute([$estado]);
        return array_map(static function (array $fila): array {
            $desde = $fila['periodo_desde'] ? date('d/m/Y', strtotime($fila['periodo_desde'])) : 'Sin fecha';
            $hasta = $fila['periodo_hasta'] ? date('d/m/Y', strtotime($fila['periodo_hasta'])) : 'Sin fecha';
            return [
                'titulo' => (string) $fila['titulo'],
                'subtitulo' => trim((string) $fila['numero_contrato'].' — '.(string) $fila['cliente_nombre']),
                'meta' => $desde.' — '.$hasta,
                'accion' => 'Ver ejecución',
                'url' => ContratoRoutes::ejecucion((int) $fila['id']),
            ];
        }, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    private function detalleTareas(string $grupo): array
    {
        $condicion = match ($grupo) {
            'vencidas' => "ca.estado IN ('pendiente', 'en_progreso') AND ca.fecha_limite IS NOT NULL AND ca.fecha_limite < CURDATE()",
            'completadas_mes' => "ca.estado = 'completada' AND ca.completada_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01') AND ca.completada_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)",
            default => "ca.estado IN ('pendiente', 'en_progreso')",
        };
        $sql = "SELECT ca.id, ca.ejecucion_id, COALESCE(tc.nombre, ca.titulo) titulo, ca.estado, ca.fecha_limite,
                    c.numero_contrato, cli.nombre cliente_nombre
                FROM contratos_asignaciones ca
                JOIN contratos c ON c.id = ca.contrato_id
                JOIN clientes cli ON cli.id = c.cliente_id
                LEFT JOIN contratos_tareas_catalogo tc ON tc.id = ca.tarea_catalogo_id
                WHERE ca.tipo = 'tarea' AND {$condicion}
                ORDER BY COALESCE(ca.fecha_limite, '9999-12-31'), ca.id DESC";
        return array_map(static function (array $fila): array {
            $estado = ucfirst(str_replace('_', ' ', (string) $fila['estado']));
            $fecha = $fila['fecha_limite'] ? 'Vence: '.date('d/m/Y', strtotime($fila['fecha_limite'])) : 'Sin vencimiento';
            return [
                'titulo' => (string) $fila['titulo'],
                'subtitulo' => trim((string) $fila['numero_contrato'].' — '.(string) $fila['cliente_nombre']),
                'meta' => $estado.' · '.$fecha,
                'accion' => 'Ver tarea',
                'url' => !empty($fila['ejecucion_id'])
                    ? ContratoRoutes::ejecucion((int) $fila['ejecucion_id'], ['tarea_id' => (int) $fila['id']])
                    : ContratoRoutes::asignacion((int) $fila['id']),
            ];
        }, $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC));
    }

    private function grupoDetalle(string $titulo, int $total, array $items): array
    {
        return ['titulo' => $titulo, 'total' => $total, 'items' => $items];
    }

    private function resumenCotizador(): array
    {
        $fila = $this->pdo->query("SELECT COUNT(*) cantidad_mes,
                    COALESCE(SUM(precio_final_con_iva), 0) total_mes_pyg,
                    AVG(margen_porcentaje) margen_promedio,
                    COALESCE(SUM(margen_porcentaje < " . self::MARGEN_MINIMO . "), 0) margen_bajo
                FROM cotizaciones
                WHERE created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
                  AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)")
            ->fetch(PDO::FETCH_ASSOC) ?: [];

        return [
            'cantidad_mes' => (int) ($fila['cantidad_mes'] ?? 0),
            'total_mes_pyg' => (float) ($fila['total_mes_pyg'] ?? 0),
            'margen_promedio' => $fila['margen_promedio'] !== null ? round((float) $fila['margen_promedio'], 1) : null,
            'margen_bajo' => (int) ($fila['margen_bajo'] ?? 0),
        ];
    }

    private function tablasDisponibles(array $tablas): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
        foreach ($tablas as $tabla) {
            $stmt->execute([$tabla]);
            if (!$stmt->fetchColumn()) {
                return false;
            }
        }
        return true;
    }
}
