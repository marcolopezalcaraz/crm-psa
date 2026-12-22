<?php

final class RegistroContextoRepository
{
    public function __construct(private PDO $pdo) {}

    public function obtener(int $usuarioId): array
    {
        return [
            'fecha' => date('Y-m-d'),
            'departamento_usuario_id' => $this->departamentoUsuario($usuarioId),
            'ejecuciones' => $this->ejecucionesHabilitadas($usuarioId),
            'clientes' => $this->clientesActivos(),
            'departamentos' => $this->departamentos(),
        ] + $this->resumenDia($usuarioId);
    }

    private function departamentoUsuario(int $usuarioId): int
    {
        $stmt = $this->pdo->prepare('SELECT departamento_id FROM users WHERE id=?');
        $stmt->execute([$usuarioId]);
        return (int)($stmt->fetchColumn() ?: 0);
    }

    private function ejecucionesHabilitadas(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare("SELECT ca.id asignacion_id,ca.contrato_id,e.titulo,e.descripcion ejecucion_descripcion,e.estado ejecucion_estado,e.periodo_desde,e.periodo_hasta,c.numero_contrato,c.ejercicio,c.cliente_id,cli.nombre cliente_nombre,
                (SELECT COUNT(*) FROM contratos_ejecuciones e2 WHERE e2.contrato_id=e.contrato_id AND (e2.created_at<e.created_at OR (e2.created_at=e.created_at AND e2.id<=e.id))) orden_ejecucion
            FROM contratos_asignaciones ca
            JOIN contratos_ejecuciones e ON e.id=ca.ejecucion_id
            JOIN contratos c ON c.id=ca.contrato_id
            JOIN clientes cli ON cli.id=c.cliente_id
            WHERE ca.usuario_id=? AND ca.tipo='acceso' AND ca.estado IN('pendiente','en_progreso') AND e.estado NOT IN('completada','cancelada')
              AND e.periodo_desde<=CURDATE() AND e.periodo_hasta>=CURDATE()
            ORDER BY e.created_at DESC");
        $stmt->execute([$usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function clientesActivos(): array
    {
        return $this->pdo->query("SELECT id,nombre FROM clientes WHERE estado='Activo' ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
    }

    private function departamentos(): array
    {
        return $this->pdo->query('SELECT id,nombre FROM departamentos ORDER BY nombre')->fetchAll(PDO::FETCH_ASSOC);
    }

    private function resumenDia(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare('SELECT COUNT(*) cantidad,COALESCE(SUM(TIMESTAMPDIFF(MINUTE,hora_inicio,hora_fin))/60,0) horas FROM registros WHERE user_id=? AND fecha_actividad=CURDATE() AND hora_inicio IS NOT NULL AND hora_fin IS NOT NULL');
        $stmt->execute([$usuarioId]);
        $resumen = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['cantidad'=>0,'horas'=>0];
        return ['actividades_hoy'=>(int)$resumen['cantidad'],'horas_hoy'=>(float)$resumen['horas']];
    }
}
