<?php

final class NotificationRepository
{
    public function __construct(private PDO $pdo) {}

    public function unreadForUser(int $userId, int $limit = 10): array
    {
        try {
            $limit = max(1, min($limit, 50));
            $stmt = $this->pdo->prepare(
                'SELECT n.id,n.tipo,n.titulo,n.mensaje,n.url_destino,n.fecha_creacion,n.prioridad
                 FROM notificaciones n
                 JOIN notificaciones_usuarios nu ON n.id=nu.notificacion_id
                 WHERE nu.user_id=? AND nu.leida=FALSE
                 ORDER BY n.fecha_creacion DESC LIMIT '.$limit
            );
            $stmt->execute([$userId]);
            return $stmt->fetchAll() ?: [];
        } catch (Throwable $error) {
            return [];
        }
    }

    public function unreadCountForUser(int $userId): int
    {
        try {
            $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM notificaciones_usuarios WHERE user_id=? AND leida=FALSE');
            $stmt->execute([$userId]);
            return (int)$stmt->fetchColumn();
        } catch (Throwable $error) {
            return 0;
        }
    }
}
