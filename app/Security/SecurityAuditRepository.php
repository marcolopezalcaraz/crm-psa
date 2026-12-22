<?php

final class SecurityAuditRepository
{
    public function __construct(private PDO $pdo) {}

    public function record(
        ?int $actorUserId,
        string $eventType,
        ?int $targetUserId = null,
        array $details = [],
        ?string $ipAddress = null
    ): void {
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO security_audit_logs (actor_user_id, event_type, target_user_id, details, ip_address)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $actorUserId,
                $eventType,
                $targetUserId,
                $details === [] ? null : json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                $ipAddress,
            ]);
        } catch (Throwable $error) {
            if (function_exists('app_log')) {
                app_log('error', 'No se pudo registrar auditoría de seguridad', [
                    'event_type' => $eventType,
                    'actor_user_id' => $actorUserId,
                    'target_user_id' => $targetUserId,
                    'exception' => $error->getMessage(),
                ]);
            }
        }
    }
}
