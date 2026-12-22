<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/../app/Prospectos/ProspectoRoutes.php';

require_once __DIR__ . '/../app/Prospectos/ProspectoConfig.php';
require_once __DIR__ . '/../app/Prospectos/ProspectoRepository.php';
require_once __DIR__ . '/../app/Prospectos/ProspectoValidator.php';
require_once __DIR__ . '/../app/Prospectos/ProspectoContactosService.php';
require_once __DIR__ . '/../app/Prospectos/ProspectoService.php';
require_once __DIR__ . '/../app/Prospectos/ProspectoController.php';

function prospectos_service(PDO $pdo): ProspectoService
{
    return new ProspectoService($pdo, new ProspectoRepository($pdo), new ProspectoValidator(), new ProspectoContactosService($pdo));
}

function prospectos_controller(PDO $pdo): ProspectoController
{
    $repository = new ProspectoRepository($pdo);
    $contactos = new ProspectoContactosService($pdo);
    $service = new ProspectoService($pdo, $repository, new ProspectoValidator(), $contactos);
    return new ProspectoController($service, $repository, $contactos);
}
