<?php

final class ProspectoContactosService
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function sincronizar(int $prospectoId, array $post): void
    {
        contactos_cliente_sync_desde_post($this->pdo, $prospectoId, CONTACTOS_ENTIDAD_PROSPECTO, $post);
    }

    public function listar(int $prospectoId): array
    {
        return contactos_cliente_listar_con_fallback($this->pdo, $prospectoId, CONTACTOS_ENTIDAD_PROSPECTO);
    }
}
