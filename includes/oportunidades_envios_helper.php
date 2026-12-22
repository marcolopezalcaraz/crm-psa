<?php
/**
 * Tabla de trazabilidad: envíos de documentos de oportunidades por correo desde el CRM.
 */

/**
 * Valor por defecto del campo "Para" al enviar un documento de oportunidad desde el CRM.
 */
function oportunidades_envio_documento_email_para_por_defecto(): string {
    return 'contacto2@example.invalid';
}

/**
 * Emails de contactos del cliente o prospecto vinculado a la oportunidad (CC sugerido, separados por coma).
 */
function oportunidades_envio_cc_contactos_sugerido(PDO $pdo, $cliente_id, $cliente_potencial_id): string {
    require_once __DIR__ . '/contactos_cliente_helper.php';
    contactos_cliente_ensure_schema($pdo);

    $entidad_id = null;
    $tipo_entidad = null;

    if (!empty($cliente_id)) {
        $entidad_id = (int) $cliente_id;
        $tipo_entidad = CONTACTOS_ENTIDAD_CLIENTE;
    } elseif (!empty($cliente_potencial_id)) {
        $entidad_id = (int) $cliente_potencial_id;
        $tipo_entidad = CONTACTOS_ENTIDAD_PROSPECTO;
    } else {
        return '';
    }

    $stmt = $pdo->prepare("
        SELECT TRIM(email) AS email
        FROM contactos_cliente
        WHERE cliente_id = ? AND tipo_entidad = ?
          AND email IS NOT NULL AND TRIM(email) <> ''
        ORDER BY nombre ASC, id ASC
    ");
    $stmt->execute([$entidad_id, $tipo_entidad]);

    $vistos = [];
    $lista = [];
    $excluir = strtolower(oportunidades_envio_documento_email_para_por_defecto());

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fila) {
        $email = trim((string) ($fila['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            continue;
        }
        $clave = strtolower($email);
        if (isset($vistos[$clave]) || $clave === $excluir) {
            continue;
        }
        $vistos[$clave] = true;
        $lista[] = $email;
    }

    return implode(', ', $lista);
}

function oportunidades_envios_ensure_table(PDO $pdo) {
    static $done = false;
    if ($done) {
        return;
    }
    $existe = $pdo->query("SHOW TABLES LIKE 'oportunidades_envios_email'")->fetchColumn();
    if (!$existe) $pdo->exec("
        CREATE TABLE IF NOT EXISTS oportunidades_envios_email (
            id INT AUTO_INCREMENT PRIMARY KEY,
            oportunidad_id INT NOT NULL,
            oportunidad_titulo VARCHAR(255) NULL,
            numero_propuesta INT UNSIGNED NULL,
            documento_id INT NULL,
            enviado_por INT NOT NULL,
            enviado_en DATETIME NOT NULL,
            para_email VARCHAR(255) NOT NULL,
            cc_emails TEXT NULL,
            asunto VARCHAR(500) NOT NULL,
            cuerpo_html MEDIUMTEXT NULL,
            adjunto_nombre VARCHAR(512) NULL,
            estado VARCHAR(20) NOT NULL DEFAULT 'enviado',
            mensaje_error VARCHAR(500) NULL,
            KEY idx_oportunidad (oportunidad_id),
            KEY idx_documento (documento_id),
            KEY idx_enviado_en (enviado_en)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
    $columnas = $pdo->query('SHOW COLUMNS FROM oportunidades_envios_email')->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('oportunidad_titulo', $columnas, true)) {
        $pdo->exec('ALTER TABLE oportunidades_envios_email ADD COLUMN oportunidad_titulo VARCHAR(255) NULL AFTER oportunidad_id');
    }
    if (!in_array('numero_propuesta', $columnas, true)) {
        $pdo->exec('ALTER TABLE oportunidades_envios_email ADD COLUMN numero_propuesta INT UNSIGNED NULL AFTER oportunidad_titulo');
    }
    $done = true;
}
