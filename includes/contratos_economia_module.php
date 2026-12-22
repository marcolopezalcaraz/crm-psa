<?php

require_once __DIR__ . '/../app/Contratos/ContratoEconomicoRoutes.php';
require_once __DIR__ . '/../app/Contratos/ContratoEconomicoRepository.php';
require_once __DIR__ . '/../app/Contratos/ContratoEconomicoService.php';

function contratos_economia_repository(PDO $pdo): ContratoEconomicoRepository
{
    return new ContratoEconomicoRepository($pdo);
}
function contratos_economia_service(PDO $pdo): ContratoEconomicoService
{
    $repo = contratos_economia_repository($pdo);
    return new ContratoEconomicoService($pdo, $repo);
}
