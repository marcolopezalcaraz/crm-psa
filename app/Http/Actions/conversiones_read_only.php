<?php

require_once dirname(__DIR__, 3).'/includes/bootstrap.php';
require_once dirname(__DIR__, 3).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__, 3).'/includes/conversiones_module.php';
require_once dirname(__DIR__, 3).'/app/Auth/AuthRoutes.php';

$auth = new AuthMiddleware();
if (!$auth->getRBAC()->hasPermission('conversiones.view')) {
    header('Location: '.AuthRoutes::accesoDenegado());
    exit;
}

header('Location: '.ConversionRoutes::dashboard(['info' => 'historial_inmutable']));
exit;
