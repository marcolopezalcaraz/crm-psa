<?php

require_once dirname(__DIR__, 2).'/includes/db.php';
require_once dirname(__DIR__, 2).'/includes/AuthMiddleware.php';

$auth = new AuthMiddleware();
$user_id = (int) $auth->getUserId();
$user_name = $auth->getUserName();
$user_role = $auth->getUserRole();
$source_url = trim((string) app_env('APP_SOURCE_URL', ''));
$source_access_url = trim((string) app_env('APP_SOURCE_ACCESS_URL', 'https://github.com/marcolopezalcaraz/crm-psa'));
$page_title = 'Licencia del software';

require dirname(__DIR__, 2).'/views/legal/licencia.php';
