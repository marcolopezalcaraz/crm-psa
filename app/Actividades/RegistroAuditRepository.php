<?php

final class RegistroAuditRepository
{
    private const CAMPOS = [
        'fecha_actividad', 'cliente_id', 'departamento_id', 'actividad_id',
        'ejercicio_anio', 'mes', 'hora_inicio', 'hora_fin',
        'comentario_adicional', 'enlace', 'user_id', 'contrato_id',
        'contrato_asignacion_id',
    ];

    public function __construct(private PDO $pdo) {}

    public function registrar(
        int $registroId,
        int $actorUserId,
        string $accion,
        ?array $antes = null,
        ?array $despues = null
    ): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO registros_auditoria
                (registro_id, actor_user_id, accion, antes_data, despues_data, ip_address)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $registroId,
            $actorUserId,
            $accion,
            $this->serializar($antes),
            $this->serializar($despues),
            $_SERVER['REMOTE_ADDR'] ?? null,
        ]);
    }

    private function serializar(?array $datos): ?string
    {
        if ($datos === null) {
            return null;
        }
        $seleccionados = [];
        foreach (self::CAMPOS as $campo) {
            if (array_key_exists($campo, $datos)) {
                $seleccionados[$campo] = $datos[$campo];
            }
        }
        return json_encode($seleccionados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
}
