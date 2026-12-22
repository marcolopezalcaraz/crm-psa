<?php
require_once __DIR__ . '/../app/Prospectos/ProspectoConfig.php';

function crm_etapa_prospecto_desde_estado(string $estado): string {
    return ProspectoConfig::etapa($estado);
}

function crm_validar_estado_prospecto_editable(string $estado): void {
    if (!in_array($estado, ['Nuevo', 'Contactado', 'Calificado', 'Descartado'], true)) {
        throw new InvalidArgumentException('El estado Convertido solo se asigna mediante la conversión de una oportunidad ganada.');
    }
}

/** Normaliza y valida las reglas comerciales de cierre. */
function crm_normalizar_cierre_oportunidad(string $etapa, $probabilidad, ?string $fechaReal, ?string $motivo): array {
    $etapas = ['Prospección','Calificación','Propuesta','Negociación','Cerrado Ganado','Cerrado Perdido'];
    if (!in_array($etapa, $etapas, true)) throw new InvalidArgumentException('Etapa de oportunidad no válida.');
    $probabilidad = max(0, min(100, (int) $probabilidad));
    $motivo = trim((string) $motivo) ?: null;
    $fechaReal = $fechaReal ?: null;

    if ($etapa === 'Cerrado Ganado') {
        if (!$fechaReal) throw new InvalidArgumentException('La fecha real de cierre es obligatoria al ganar una oportunidad.');
        return [100, $fechaReal, null];
    }
    if ($etapa === 'Cerrado Perdido') {
        if (!$fechaReal || !$motivo) throw new InvalidArgumentException('La fecha real y el motivo son obligatorios al perder una oportunidad.');
        return [0, $fechaReal, $motivo];
    }
    return [$probabilidad, null, null];
}

function crm_registrar_historial_oportunidad(PDO $pdo, int $oportunidadId, ?string $etapaAnterior, string $etapaNueva, int $usuarioId, ?string $nota = null): void {
    if ($etapaAnterior === $etapaNueva && !$nota) return;
    $stmt = $pdo->prepare('INSERT INTO oportunidades_historial (oportunidad_id, etapa_anterior, etapa_nueva, cambiado_por, nota) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$oportunidadId, $etapaAnterior, $etapaNueva, $usuarioId ?: null, $nota]);
}
