<?php
final class ClienteServiciosService
{
    public function __construct(private PDO $pdo) {}
    public function sincronizarDesdeContratos(?int $clienteId=null): array
    {
        return cliente_servicios_sincronizar_desde_contratos($this->pdo,$clienteId);
    }
}
