<?php
require_once dirname(__DIR__).'/app/Ui/AlertMessages.php';
$alertMessages = AlertMessages::fromVariables(get_defined_vars());
require dirname(__DIR__).'/views/components/alerts.php';