<?php
require_once __DIR__ . '/config.php';

// Configurar zona horaria para Paraguay
date_default_timezone_set('America/Asuncion');

// Configuración de la base de datos
$host = DB_HOST;
$port = DB_PORT;
$dbname = DB_NAME;
$username = DB_USER;
$password = DB_PASS;

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Configurar zona horaria en MySQL también
    $pdo->exec("SET time_zone = '-03:00'"); // Paraguay UTC-3 (horario estándar)

} catch (PDOException $e) {
    app_log('critical','No se pudo conectar a la base de datos',['exception'=>$e->getMessage()]);
    if (PHP_SAPI !== 'cli') http_response_code(503);
    die(APP_DEBUG ? 'Error de conexión: '.$e->getMessage() : 'Servicio temporalmente no disponible.');
}

require_once __DIR__ . '/modulos_opcionales.php';
require_once __DIR__ . '/contactos_cliente_helper.php';
require_once __DIR__ . '/oportunidades_campos_propuesta_helper.php';
