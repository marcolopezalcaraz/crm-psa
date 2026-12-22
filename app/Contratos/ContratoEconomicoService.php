<?php

final class ContratoEconomicoService
{
    private const MONEDAS = ['PYG', 'USD'];

    public function __construct(private PDO $pdo, private ContratoEconomicoRepository $repo) {}

    public function guardarCargo(array $post): void
    {
        $nombre = trim((string) ($post['nombre'] ?? ''));
        if ($nombre === '' || mb_strlen($nombre) > 100) {
            throw new InvalidArgumentException('Ingrese un nombre de cargo válido.');
        }
        $this->repo->crearCargo($nombre, trim((string) ($post['descripcion'] ?? '')) ?: null);
    }

    public function guardarTarifaCargo(array $post, int $actorId): void
    {
        $cargoId = (int) ($post['cargo_id'] ?? 0);
        $tarifa = $this->numero($post['tarifa_hora'] ?? null);
        $moneda = strtoupper(trim((string) ($post['moneda'] ?? 'PYG')));
        $desde = $this->fecha($post['vigente_desde'] ?? null);
        if ($cargoId < 1 || $tarifa <= 0 || !in_array($moneda, self::MONEDAS, true)) {
            throw new InvalidArgumentException('Complete correctamente cargo, tarifa y moneda.');
        }
        if ($this->repo->tarifaCargoConInicio($cargoId, $desde)) {
            throw new InvalidArgumentException('Ya existe una tarifa para ese cargo con la misma fecha de inicio.');
        }
        $this->tx(function () use ($cargoId, $tarifa, $moneda, $desde, $actorId): void {
            $this->repo->crearTarifaCargo($cargoId, $tarifa, $moneda, $desde, $actorId);
            $this->normalizarTarifasCargo($cargoId);
        });
    }

    public function guardarCostoUsuario(array $post, int $actorId): void
    {
        $usuarioId = (int) ($post['usuario_id'] ?? 0);
        $costo = $this->numero($post['costo_hora'] ?? null);
        $moneda = strtoupper(trim((string) ($post['moneda'] ?? 'PYG')));
        $desde = $this->fecha($post['vigente_desde'] ?? null);
        if ($usuarioId < 1 || $costo <= 0 || !in_array($moneda, self::MONEDAS, true)) {
            throw new InvalidArgumentException('Complete correctamente usuario, costo y moneda.');
        }
        if ($this->repo->costoUsuarioConInicio($usuarioId, $desde)) {
            throw new InvalidArgumentException('Ya existe un costo para ese usuario con la misma fecha de inicio.');
        }
        $this->tx(function () use ($usuarioId, $costo, $moneda, $desde, $post, $actorId): void {
            $this->repo->crearCostoUsuario($usuarioId, $costo, $moneda, $desde, $actorId);
            $this->normalizarCostosUsuario($usuarioId);
        });
    }

    public function guardarContrato(int $contratoId, array $post, int $actorId): void
    {
        $contrato = $this->repo->contrato($contratoId);
        if (!$contrato) {
            throw new InvalidArgumentException('Contrato no encontrado.');
        }
        $filas = [];
        $horasInput = (array) ($post['horas'] ?? []);
        $tarifasInput = (array) ($post['tarifas'] ?? []);
        $monedasInput = (array) ($post['monedas'] ?? []);
        $cargos = $this->repo->cargos(true);
        foreach ($cargos as $cargo) {
            $cargoId = (int) $cargo['id'];
            $horas = $this->numero($horasInput[$cargoId] ?? 0);
            $tarifaRaw = $tarifasInput[$cargoId] ?? '';
            $tarifa = $tarifaRaw === '' ? null : $this->numero($tarifaRaw);
            $moneda = strtoupper(trim((string) ($monedasInput[$cargoId] ?? $contrato['moneda'])));
            if ($horas < 0 || ($tarifa !== null && $tarifa < 0) || !in_array($moneda, self::MONEDAS, true)) {
                throw new InvalidArgumentException('Las horas y tarifas por cargo contienen valores inválidos.');
            }
            if ($horas > 0 || $tarifa !== null) {
                $filas[] = ['cargo_id' => $cargoId, 'horas' => $horas, 'tarifa' => $tarifa, 'moneda' => $moneda];
            }
        }

        $equipoIds = $this->idsEquipoContrato($contrato);
        $cargosValidos = array_map(fn(array $cargo): int => (int) $cargo['id'], $cargos);
        $equipoInput = (array) ($post['equipo_cargo'] ?? []);
        $asignaciones = [];
        foreach ($equipoIds as $usuarioId) {
            $cargoId = (int) ($equipoInput[$usuarioId] ?? 0);
            if ($cargoId > 0) {
                if (!in_array($cargoId, $cargosValidos, true)) {
                    throw new InvalidArgumentException('Se seleccionó un cargo profesional inválido.');
                }
                $asignaciones[$usuarioId] = $cargoId;
            }
        }

        $totalHoras = array_sum(array_column($filas, 'horas'));
        $actualizarHorasContrato = $totalHoras > 0;
        $this->tx(function () use ($contratoId, $filas, $asignaciones, $actorId, $totalHoras, $actualizarHorasContrato): void {
            $this->repo->reemplazarPresupuesto($contratoId, $filas);
            $this->repo->fijarCargosEnRegistrosSinClasificar($contratoId, $asignaciones);
            $this->repo->reemplazarCargosEquipo($contratoId, $asignaciones, $actorId);
            if ($actualizarHorasContrato) {
                $this->repo->actualizarHorasContrato($contratoId, $totalHoras);
            }
        });
    }

    public function resumenContrato(int $contratoId, bool $incluirCostos = true): array
    {
        $contrato = $this->repo->contrato($contratoId);
        if (!$contrato) {
            throw new InvalidArgumentException('Contrato no encontrado.');
        }
        $porCargo = [];
        foreach ($this->repo->presupuestoContrato($contratoId) as $fila) {
            $cargoId = (int) $fila['cargo_id'];
            $porCargo[$cargoId] = [
                'cargo_id' => $cargoId,
                'cargo_nombre' => $fila['cargo_nombre'],
                'horas_presupuestadas' => (float) $fila['horas_presupuestadas'],
                'tarifa_venta_hora' => $fila['tarifa_venta_hora'] !== null ? (float) $fila['tarifa_venta_hora'] : null,
                'moneda' => $fila['moneda'] ?: $contrato['moneda'],
                'horas_reales' => 0.0,
                'costo_pyg' => 0.0,
            ];
        }

        $porUsuario = [];
        $horasTotales = 0.0;
        $costoTotalPyg = 0.0;
        $horasSinCosto = 0.0;
        $horasSinCargo = 0.0;
        $tipoCambio = (float) ($contrato['tipo_cambio'] ?: 0);
        foreach ($this->repo->actividadesContrato($contratoId, $incluirCostos) as $actividad) {
            $calculo = calcularHorasNormalesYExtrasRegistro(
                $actividad['hora_inicio'],
                $actividad['hora_fin'],
                $actividad['fecha_actividad']
            );
            $horas = (float) $calculo['horas_normales'] + (float) $calculo['horas_extras'];
            $horasTotales += $horas;
            $cargoId = (int) ($actividad['cargo_id'] ?? 0);
            if ($cargoId < 1) {
                $horasSinCargo += $horas;
            } else {
                if (!isset($porCargo[$cargoId])) {
                    $porCargo[$cargoId] = [
                        'cargo_id' => $cargoId,
                        'cargo_nombre' => $actividad['cargo_nombre'] ?: 'Sin nombre',
                        'horas_presupuestadas' => 0.0,
                        'tarifa_venta_hora' => null,
                        'moneda' => $contrato['moneda'],
                        'horas_reales' => 0.0,
                        'costo_pyg' => 0.0,
                    ];
                }
                $porCargo[$cargoId]['horas_reales'] += $horas;
            }

            $usuarioId = (int) $actividad['user_id'];
            $porUsuario[$usuarioId] ??= [
                'usuario_id' => $usuarioId,
                'usuario_nombre' => $actividad['usuario_nombre'],
                'cargo_nombre' => $actividad['cargo_nombre'] ?: 'Sin cargo',
                'actividades' => 0,
                'horas' => 0.0,
                'costo_pyg' => 0.0,
                'horas_sin_costo' => 0.0,
            ];
            $porUsuario[$usuarioId]['actividades']++;
            $porUsuario[$usuarioId]['horas'] += $horas;
            if ($porUsuario[$usuarioId]['cargo_nombre'] !== ($actividad['cargo_nombre'] ?: 'Sin cargo')) {
                $porUsuario[$usuarioId]['cargo_nombre'] = 'Varios cargos';
            }
            if (!$incluirCostos) {
                continue;
            }
            if ($actividad['costo_hora'] === null) {
                $horasSinCosto += $horas;
                $porUsuario[$usuarioId]['horas_sin_costo'] += $horas;
                continue;
            }
            $costo = $horas * (float) $actividad['costo_hora'];
            if (($actividad['costo_moneda'] ?? 'PYG') === 'USD') {
                $costo *= $tipoCambio;
            }
            $costoTotalPyg += $costo;
            $porUsuario[$usuarioId]['costo_pyg'] += $costo;
            if ($cargoId > 0) {
                $porCargo[$cargoId]['costo_pyg'] += $costo;
            }
        }

        $valorTarifasPyg = 0.0;
        foreach ($porCargo as &$fila) {
            $fila['horas_reales'] = round($fila['horas_reales'], 2);
            $fila['disponibles'] = round($fila['horas_presupuestadas'] - $fila['horas_reales'], 2);
            $fila['uso'] = $fila['horas_presupuestadas'] > 0
                ? round(($fila['horas_reales'] / $fila['horas_presupuestadas']) * 100, 1)
                : null;
            $fila['costo_pyg'] = round($fila['costo_pyg'], 2);
            $factorMoneda = $fila['moneda'] === 'USD' ? $tipoCambio : 1.0;
            $fila['valor_presupuestado_pyg'] = $fila['tarifa_venta_hora'] !== null
                ? round($fila['horas_presupuestadas'] * $fila['tarifa_venta_hora'] * $factorMoneda, 2)
                : null;
            if ($fila['valor_presupuestado_pyg'] !== null) {
                $valorTarifasPyg += $fila['valor_presupuestado_pyg'];
            }
        }
        unset($fila);
        foreach ($porUsuario as &$fila) {
            $fila['horas'] = round($fila['horas'], 2);
            $fila['costo_pyg'] = round($fila['costo_pyg'], 2);
            $fila['horas_sin_costo'] = round($fila['horas_sin_costo'], 2);
        }
        unset($fila);

        $ingresoPyg = (float) $contrato['valor_contratado'];
        if ($contrato['moneda'] === 'USD') {
            $ingresoPyg *= $tipoCambio;
        }
        $margenPyg = $ingresoPyg - $costoTotalPyg;
        return [
            'contrato' => $contrato,
            'por_cargo' => array_values($porCargo),
            'por_usuario' => array_values($porUsuario),
            'horas_presupuestadas' => (float) ($contrato['horas_estimadas'] ?? 0),
            'horas_reales' => round($horasTotales, 2),
            'horas_sin_costo' => round($horasSinCosto, 2),
            'horas_sin_cargo' => round($horasSinCargo, 2),
            'ingreso_pyg' => round($ingresoPyg, 2),
            'costo_pyg' => round($costoTotalPyg, 2),
            'margen_pyg' => round($margenPyg, 2),
            'margen_porcentaje' => $ingresoPyg > 0 ? round(($margenPyg / $ingresoPyg) * 100, 1) : null,
            'valor_tarifas_pyg' => round($valorTarifasPyg, 2),
            'diferencia_valor_tarifas_pyg' => round($ingresoPyg - $valorTarifasPyg, 2),
            'valor_hora_presupuestada' => (float) ($contrato['horas_estimadas'] ?? 0) > 0
                ? round($ingresoPyg / (float) $contrato['horas_estimadas'], 2) : null,
            'valor_hora_real' => $horasTotales > 0 ? round($ingresoPyg / $horasTotales, 2) : null,
        ];
    }

    public function idsEquipoContrato(array $contrato): array
    {
        $ids = [(int) $contrato['responsable_id']];
        $equipo = json_decode((string) ($contrato['equipo_asignado'] ?? '[]'), true);
        if (is_array($equipo)) {
            $ids = array_merge($ids, array_map('intval', $equipo));
        }
        return array_values(array_unique(array_filter($ids)));
    }

    private function numero(mixed $valor): float
    {
        if ($valor === null || $valor === '') {
            return 0.0;
        }
        $normalizado = preg_replace('/\s+/', '', trim((string) $valor));
        if (str_contains($normalizado, ',') && str_contains($normalizado, '.')) {
            $normalizado = str_replace('.', '', $normalizado);
            $normalizado = str_replace(',', '.', $normalizado);
        } elseif (str_contains($normalizado, ',')) {
            $normalizado = str_replace(',', '.', $normalizado);
        } elseif (preg_match('/^\d{1,3}(\.\d{3})+$/', $normalizado)) {
            $normalizado = str_replace('.', '', $normalizado);
        }
        return is_numeric($normalizado) ? (float) $normalizado : -1.0;
    }

    private function fecha(mixed $valor): string
    {
        $fecha = trim((string) $valor);
        $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha);
        if (!$dt || $dt->format('Y-m-d') !== $fecha) {
            throw new InvalidArgumentException('Ingrese una fecha de vigencia válida.');
        }
        return $fecha;
    }

    private function normalizarTarifasCargo(int $cargoId): void
    {
        $filas = $this->consolidarVigencias(
            $this->repo->vigenciasTarifaCargo($cargoId),
            fn(array $a, array $b): bool => (float) $a['tarifa_hora'] === (float) $b['tarifa_hora']
                && $a['moneda'] === $b['moneda'],
            function (int $id): void {
                $this->repo->desactivarTarifa($id);
            }
        );
        $this->actualizarFines(
            $filas,
            function (int $id, ?string $hasta): void {
                $this->repo->actualizarFinTarifa($id, $hasta);
            }
        );
    }

    private function normalizarCostosUsuario(int $usuarioId): void
    {
        $filas = $this->consolidarVigencias(
            $this->repo->vigenciasCostoUsuario($usuarioId),
            fn(array $a, array $b): bool => (float) $a['costo_hora'] === (float) $b['costo_hora']
                && $a['moneda'] === $b['moneda'],
            function (int $id): void {
                $this->repo->desactivarCosto($id);
            }
        );
        $this->actualizarFines(
            $filas,
            function (int $id, ?string $hasta): void {
                $this->repo->actualizarFinCosto($id, $hasta);
            }
        );
    }

    private function consolidarVigencias(array $filas, callable $sonIguales, callable $desactivar): array
    {
        $normalizadas = [];
        foreach ($filas as $fila) {
            $ultima = $normalizadas ? $normalizadas[array_key_last($normalizadas)] : null;
            if ($ultima !== null && $sonIguales($ultima, $fila)) {
                $desactivar((int) $fila['id']);
                continue;
            }
            $normalizadas[] = $fila;
        }
        return $normalizadas;
    }

    private function actualizarFines(array $filas, callable $actualizar): void
    {
        $cantidad = count($filas);
        foreach ($filas as $indice => $fila) {
            $hasta = null;
            if ($indice + 1 < $cantidad) {
                $hasta = (new DateTimeImmutable($filas[$indice + 1]['vigente_desde']))
                    ->modify('-1 day')->format('Y-m-d');
            }
            $actualizar((int) $fila['id'], $hasta);
        }
    }

    private function tx(callable $accion): void
    {
        $this->pdo->beginTransaction();
        try {
            $accion();
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
