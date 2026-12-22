<?php
/**
 * Recordatorios de renovación de contratos (renovacion_automatica = 1).
 */

const CONTRATOS_RENOVACION_EMAIL_EQUIPO = 'contacto2@example.invalid';

function contratos_renovacion_avisos_ensure_table(PDO $pdo): void {
    static $done = false;
    if ($done) {
        return;
    }
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contratos_renovacion_avisos (
            contrato_id INT NOT NULL,
            tipo_aviso VARCHAR(20) NOT NULL,
            fecha_renovacion DATE NOT NULL,
            enviado_en DATETIME NOT NULL,
            PRIMARY KEY (contrato_id, tipo_aviso, fecha_renovacion),
            KEY idx_enviado_en (enviado_en)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $done = true;
}

/**
 * Contratos que requieren aviso hoy (30 días antes o el día de la renovación).
 *
 * @return array{en_30_dias: array, hoy: array}
 */
function contratos_renovacion_pendientes_aviso(PDO $pdo): array {
    contratos_renovacion_avisos_ensure_table($pdo);

    $sqlBase = "
        SELECT c.id, c.numero_contrato, c.ejercicio, c.area_negocio, c.fecha_renovacion,
               c.fecha_fin_estimada, c.estado, c.valor_contratado, c.moneda,
               cl.nombre AS cliente_nombre,
               u.name AS responsable_nombre,
               u.email AS responsable_email
        FROM contratos c
        INNER JOIN clientes cl ON c.cliente_id = cl.id
        LEFT JOIN users u ON c.responsable_id = u.id
        WHERE c.renovacion_automatica = 1
          AND c.fecha_renovacion IS NOT NULL
          AND c.estado NOT IN ('cancelado')
    ";

    $pendiente = function (string $tipoAviso, string $condicionFecha) use ($pdo, $sqlBase) {
        $stmt = $pdo->prepare($sqlBase . "
          AND ($condicionFecha)
          AND NOT EXISTS (
              SELECT 1 FROM contratos_renovacion_avisos a
              WHERE a.contrato_id = c.id
                AND a.tipo_aviso = ?
                AND a.fecha_renovacion = c.fecha_renovacion
          )
        ");
        $stmt->execute([$tipoAviso]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    };

    return [
        'en_30_dias' => $pendiente('30_dias', 'c.fecha_renovacion = DATE_ADD(CURDATE(), INTERVAL 30 DAY)'),
        'hoy' => $pendiente('dia_vencimiento', 'c.fecha_renovacion = CURDATE()'),
    ];
}

function contratos_renovacion_registrar_avisos(PDO $pdo, array $contratos, string $tipoAviso): void {
    if ($contratos === []) {
        return;
    }
    $stmt = $pdo->prepare("
        INSERT INTO contratos_renovacion_avisos (contrato_id, tipo_aviso, fecha_renovacion, enviado_en)
        VALUES (?, ?, ?, NOW())
    ");
    foreach ($contratos as $c) {
        $stmt->execute([
            (int) $c['id'],
            $tipoAviso,
            $c['fecha_renovacion'],
        ]);
    }
}

function contratos_renovacion_formatear_fecha(?string $fecha): string {
    if ($fecha === null || $fecha === '') {
        return '-';
    }
    $ts = strtotime($fecha);
    return $ts ? date('d/m/Y', $ts) : $fecha;
}

function contratos_renovacion_formatear_valor(array $c): string {
    $v = (float) ($c['valor_contratado'] ?? 0);
    if (($c['moneda'] ?? '') === 'USD') {
        return '$' . number_format($v, 0, ',', '.');
    }
    return '₲' . number_format($v, 0, ',', '.');
}

/**
 * Arma y envía un correo al equipo con los contratos pendientes de aviso.
 *
 * @return array{enviado: bool, error: ?string, total: int}
 */
function contratos_renovacion_enviar_correo_equipo(array $en30, array $hoy): array {
    $total = count($en30) + count($hoy);
    if ($total === 0) {
        return ['enviado' => false, 'error' => null, 'total' => 0];
    }

    if (!class_exists('EmailService')) {
        return ['enviado' => false, 'error' => 'EmailService no disponible', 'total' => $total];
    }

    $fechaHoy = date('d/m/Y');
    $asunto = '[Russell Bedford CRM] Recordatorio renovación de contratos — ' . $fechaHoy;

    $normalizar = static function (array $contratos): array {
        return array_map(static fn (array $contrato): array => [
            'numero' => (string) ($contrato['numero_contrato'] ?? ''),
            'cliente' => (string) ($contrato['cliente_nombre'] ?? ''),
            'responsable' => (string) ($contrato['responsable_nombre'] ?? 'Sin asignar'),
        ], $contratos);
    };
    $variables = [
        'total' => $total,
        'secciones' => [
            [
                'titulo' => 'Renovación en 30 días (' . contratos_renovacion_formatear_fecha(date('Y-m-d', strtotime('+30 days'))) . ')',
                'contratos' => $normalizar($en30),
            ],
            [
                'titulo' => 'Renovación hoy (' . $fechaHoy . ')',
                'contratos' => $normalizar($hoy),
            ],
        ],
    ];

    try {
        $email = new EmailService();
        $email->enviarEmailCorporativo(
            CONTRATOS_RENOVACION_EMAIL_EQUIPO,
            'Equipo Propuestas',
            $asunto,
            'contratos/renovacion',
            $variables
        );
        return ['enviado' => true, 'error' => null, 'total' => $total];
    } catch (Exception $e) {
        return ['enviado' => false, 'error' => $e->getMessage(), 'total' => $total];
    }
}

/**
 * Ejecuta el proceso diario de avisos (consulta, correo, registro).
 *
 * @return array<string, mixed>
 */
function contratos_renovacion_procesar_diario(PDO $pdo): array {
    $pendientes = contratos_renovacion_pendientes_aviso($pdo);
    $en30 = $pendientes['en_30_dias'];
    $hoy = $pendientes['hoy'];

    $resultado = [
        'en_30_dias' => count($en30),
        'hoy' => count($hoy),
        'email_enviado' => false,
        'email_error' => null,
    ];

    if ($en30 === [] && $hoy === []) {
        return $resultado;
    }

    $envio = contratos_renovacion_enviar_correo_equipo($en30, $hoy);
    $resultado['email_enviado'] = $envio['enviado'];
    $resultado['email_error'] = $envio['error'];

    if ($envio['enviado']) {
        contratos_renovacion_registrar_avisos($pdo, $en30, '30_dias');
        contratos_renovacion_registrar_avisos($pdo, $hoy, 'dia_vencimiento');
    }

    return $resultado;
}
