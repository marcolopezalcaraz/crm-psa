<?php
/**
 * Validaciones compartidas para registro de actividades / horas.
 */

function validarHorasExtrasRegistro($hora_inicio, $hora_fin, $fecha): array
{
    if (empty($hora_inicio) || empty($hora_fin)) {
        return ['valido' => true, 'mensaje' => ''];
    }

    $inicio_ts = strtotime($hora_inicio);
    $fin_ts = strtotime($hora_fin);

    if ($inicio_ts === false || $fin_ts === false) {
        return ['valido' => false, 'mensaje' => 'Formato de hora inválido'];
    }

    if ($fin_ts <= $inicio_ts) {
        return ['valido' => false, 'mensaje' => 'La hora de fin debe ser posterior a la hora de inicio'];
    }

    $dia_semana = (int) date('N', strtotime($fecha));

    if ($dia_semana >= 6) {
        if ($inicio_ts < strtotime('08:00:00')) {
            return [
                'valido' => false,
                'mensaje' => 'Los fines de semana no se pueden registrar horas antes de las 08:00',
            ];
        }
        return ['valido' => true, 'mensaje' => ''];
    }

    $limite_inicio = strtotime('17:31:00');
    $inicio_es_extra = ($inicio_ts >= $limite_inicio);
    $fin_es_extra = ($fin_ts >= $limite_inicio);

    if ($inicio_es_extra || $fin_es_extra) {
        if (!$inicio_es_extra || !$fin_es_extra) {
            return [
                'valido' => false,
                'mensaje' => 'Las horas extras solo se pueden registrar entre las 17:31 y 00:00. Ambas horas (inicio y fin) deben estar en este rango.',
            ];
        }
    }

    return ['valido' => true, 'mensaje' => ''];
}

/**
 * Serializa las altas y ediciones de horas de un mismo usuario.
 * Debe llamarse dentro de una transacción antes de consultar solapamientos.
 */
function bloquearUsuarioParaRegistro(PDO $pdo, int $usuarioId): void
{
    $stmt = $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');
    $stmt->execute([$usuarioId]);
    if (!$stmt->fetchColumn()) {
        throw new InvalidArgumentException('El usuario no está disponible.');
    }
}

function existeSolapamientoRegistro(
    PDO $pdo,
    int $usuarioId,
    string $fecha,
    string $horaInicio,
    string $horaFin,
    ?int $excluirId = null
): bool {
    $sql = 'SELECT id FROM registros
        WHERE user_id=? AND fecha_actividad=?
          AND hora_inicio IS NOT NULL AND hora_fin IS NOT NULL
          AND hora_inicio < ? AND hora_fin > ?';
    $params = [$usuarioId, $fecha, $horaFin, $horaInicio];
    if ($excluirId !== null) {
        $sql .= ' AND id<>?';
        $params[] = $excluirId;
    }
    $stmt = $pdo->prepare($sql.' LIMIT 1');
    $stmt->execute($params);
    return (bool) $stmt->fetchColumn();
}

function validarHorarioDisponibleRegistro(
    PDO $pdo,
    int $usuarioId,
    string $fecha,
    string $horaInicio,
    string $horaFin,
    ?int $excluirId = null
): void {
    if (existeSolapamientoRegistro($pdo, $usuarioId, $fecha, $horaInicio, $horaFin, $excluirId)) {
        throw new InvalidArgumentException('El horario ya fue registrado o se superpone con otra actividad del usuario.');
    }
}

/**
 * @return array{horas_normales: float, horas_extras: float}
 */
function calcularHorasNormalesYExtrasRegistro($hora_inicio, $hora_fin, $fecha): array
{
    $horas_normales = 0.0;
    $horas_extras = 0.0;

    if (empty($hora_inicio) || empty($hora_fin)) {
        return ['horas_normales' => 0.0, 'horas_extras' => 0.0];
    }

    $inicio_ts = strtotime($hora_inicio);
    $fin_ts = strtotime($hora_fin);

    if ($inicio_ts === false || $fin_ts === false || $fin_ts <= $inicio_ts) {
        return ['horas_normales' => 0.0, 'horas_extras' => 0.0];
    }

    $dia_semana = (int) date('N', strtotime($fecha));

    if ($dia_semana >= 6) {
        $limite_inicio = strtotime('08:00:00');
        if ($inicio_ts < $limite_inicio) {
            $inicio_ts = $limite_inicio;
        }
        $horas_extras = ($fin_ts - $inicio_ts) / 3600;
    } else {
        $limite_ts = strtotime('17:31:00');
        if ($fin_ts <= $limite_ts) {
            $horas_normales = ($fin_ts - $inicio_ts) / 3600;
        } elseif ($inicio_ts >= $limite_ts) {
            $horas_extras = ($fin_ts - $inicio_ts) / 3600;
        } else {
            $horas_normales = ($limite_ts - $inicio_ts) / 3600;
            $horas_extras = ($fin_ts - $limite_ts) / 3600;
        }
    }

    return [
        'horas_normales' => max(0, round($horas_normales, 2)),
        'horas_extras' => max(0, round($horas_extras, 2)),
    ];
}

function formatearHorasMinutosRegistro(float $horasDecimal): string
{
    if ($horasDecimal <= 0) {
        return '—';
    }
    $totalMin = (int) round($horasDecimal * 60);
    $h = intdiv($totalMin, 60);
    $m = $totalMin % 60;
    return $h . 'h ' . $m . 'm';
}
