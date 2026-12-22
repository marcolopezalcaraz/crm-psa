<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/../app/Conversiones/ConversionRoutes.php';
require_once __DIR__.'/../app/Conversiones/ConversionRepository.php';
function conversiones_repository(PDO$pdo):ConversionRepository{return new ConversionRepository($pdo);}
