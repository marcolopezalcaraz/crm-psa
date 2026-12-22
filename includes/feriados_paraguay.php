<?php
/**
 * Calendario laboral y feriados — Paraguay (lista usada por el sistema).
 * Una sola fuente para dashboards, historial y reportes.
 */

/**
 * Calcular fechas de Semana Santa (Jueves y Viernes Santo).
 */
function calcularSemanaSanta($anio) {
    $a = $anio % 19;
    $b = (int) floor($anio / 100);
    $c = $anio % 100;
    $d = (int) floor($b / 4);
    $e = $b % 4;
    $f = (int) floor(($b + 8) / 25);
    $g = (int) floor(($b - $f + 1) / 3);
    $h = (19 * $a + $b - $d - $g + 15) % 30;
    $i = (int) floor($c / 4);
    $k = $c % 4;
    $l = (32 + 2 * $e + 2 * $i - $h - $k) % 7;
    $m = (int) floor(($a + 11 * $h + 22 * $l) / 451);
    $mes = (int) floor(($h + $l - 7 * $m + 114) / 31);
    $dia = (($h + $l - 7 * $m + 114) % 31) + 1;

    $pascua = strtotime("$anio-$mes-$dia");
    $jueves_santo = date('Y-m-d', strtotime('-3 days', $pascua));
    $viernes_santo = date('Y-m-d', strtotime('-2 days', $pascua));

    return [
        'jueves_santo' => $jueves_santo,
        'viernes_santo' => $viernes_santo,
    ];
}

/**
 * @return string[] Fechas Y-m-d (sin duplicados si Semana Santa coincide con fijos)
 */
function getDiasFeriados($anio) {
    $dias_feriados = [];

    $dias_feriados[] = "$anio-01-01";
    $dias_feriados[] = "$anio-01-02";
    $dias_feriados[] = "$anio-03-02";
    $dias_feriados[] = "$anio-04-02";
    $dias_feriados[] = "$anio-04-03";
    $dias_feriados[] = "$anio-05-01";
    $dias_feriados[] = "$anio-05-14";
    $dias_feriados[] = "$anio-05-15";
    $dias_feriados[] = "$anio-06-12";
    $dias_feriados[] = "$anio-06-22";
    $dias_feriados[] = "$anio-08-15";
    $dias_feriados[] = "$anio-09-05";
    $dias_feriados[] = "$anio-09-29";
    $dias_feriados[] = "$anio-12-08";
    $dias_feriados[] = "$anio-12-24";
    $dias_feriados[] = "$anio-12-25";
    $dias_feriados[] = "$anio-12-26";
    $dias_feriados[] = "$anio-12-31";

    $semana_santa = calcularSemanaSanta($anio);
    $dias_feriados[] = $semana_santa['jueves_santo'];
    $dias_feriados[] = $semana_santa['viernes_santo'];

    return array_values(array_unique($dias_feriados));
}

/**
 * Días laborales del mes (lun–vie, sin feriados).
 */
function getDiasLaborales($mes, $anio) {
    $dias_feriados = getDiasFeriados($anio);
    $primer_dia = "$anio-" . str_pad((string) $mes, 2, '0', STR_PAD_LEFT) . "-01";
    $ultimo_dia = date('Y-m-t', strtotime($primer_dia));

    $dias_laborales = 0;
    for ($fecha = $primer_dia; $fecha <= $ultimo_dia; $fecha = date('Y-m-d', strtotime($fecha . ' +1 day'))) {
        $dia_semana = (int) date('N', strtotime($fecha));
        if ($dia_semana >= 1 && $dia_semana <= 5 && !in_array($fecha, $dias_feriados, true)) {
            $dias_laborales++;
        }
    }

    return $dias_laborales;
}

function esDiaFeriado($fecha) {
    $anio = (int) date('Y', strtotime($fecha));
    return in_array($fecha, getDiasFeriados($anio), true);
}

function esDiaLaboral($fecha) {
    $dia_semana = (int) date('N', strtotime($fecha));
    return ($dia_semana <= 5) && !esDiaFeriado($fecha);
}

/**
 * Días distintos con registro en el mes que son laborables (cohere con X/Y frente a días hábiles).
 *
 * @param string $ymPrefijo Ej. date('Y-m') => '2026-04'
 */
function contarDiasLaboralesConRegistro(PDO $pdo, $userId, $ymPrefijo) {
    $stmt = $pdo->prepare("
        SELECT DISTINCT fecha_actividad
        FROM registros
        WHERE user_id = ?
        AND fecha_actividad LIKE ?
    ");
    $stmt->execute([(int) $userId, $ymPrefijo . '%']);
    $fechas = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $n = 0;
    foreach ($fechas as $f) {
        if ($f && esDiaLaboral($f)) {
            $n++;
        }
    }

    return $n;
}
