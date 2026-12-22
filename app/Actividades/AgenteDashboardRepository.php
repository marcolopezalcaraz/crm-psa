<?php

final class AgenteDashboardRepository
{
    public function __construct(private PDO $pdo) {}

    public function clientesActivos(): int
    {
        return (int)$this->pdo->query("SELECT COUNT(*) FROM clientes WHERE estado='Activo'")->fetchColumn();
    }

    public function metricaGlobal(string $mes): ?array
    {
        $s=$this->pdo->prepare('SELECT * FROM historial_metricas_globales WHERE mes=?');
        $s->execute([$mes]); return $s->fetch(PDO::FETCH_ASSOC)?:null;
    }

    public function tendenciasGlobales(): array
    {
        return $this->pdo->query("SELECT mes,total_horas_mes,total_actividades_mes,total_clientes_mes FROM historial_metricas_globales WHERE mes>=DATE_FORMAT(DATE_SUB(CURRENT_DATE,INTERVAL 6 MONTH),'%Y-%m') ORDER BY mes")->fetchAll(PDO::FETCH_ASSOC);
    }
}
