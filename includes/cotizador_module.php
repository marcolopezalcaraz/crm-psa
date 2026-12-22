<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';

require_once __DIR__ . '/../app/Cotizador/CotizadorCatalog.php';
require_once __DIR__ . '/../app/Cotizador/CotizadorRoutes.php';
require_once __DIR__ . '/../app/Cotizador/CotizadorRepository.php';
require_once __DIR__ . '/../app/Cotizador/CotizadorService.php';

function cotizador_repository(PDO $pdo): CotizadorRepository { return new CotizadorRepository($pdo); }
function cotizador_service(PDO $pdo): CotizadorService { $repo = cotizador_repository($pdo); return new CotizadorService($pdo, $repo); }
