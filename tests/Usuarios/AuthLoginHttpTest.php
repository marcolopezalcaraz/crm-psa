<?php

require dirname(__DIR__, 2).'/includes/db.php';

$base = rtrim(getenv('CRM_TEST_BASE_URL') ?: 'http://127.0.0.1:8081', '/');
$suffix = bin2hex(random_bytes(5));
$email = "codex-login-{$suffix}@example.test";
$password = "Prueba-{$suffix}";

try {
    $pdo->prepare("INSERT INTO users(name,email,password,debe_cambiar_password,activo,rol) VALUES(?,?,?,0,1,'admin')")
        ->execute(['Prueba login limpio', $email, password_hash($password, PASSWORD_DEFAULT)]);

    $curl = curl_init($base.'/acceso');
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['email' => $email, 'password' => $password]),
        CURLOPT_HEADER => true,
        CURLOPT_TIMEOUT => 20,
    ]);
    $response = (string)curl_exec($curl);
    $status = (int)curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    $error = curl_error($curl);
    curl_close($curl);

    if ($error !== '' || !in_array($status, [302, 303], true)) {
        throw new RuntimeException("El login no redirigió correctamente: HTTP {$status} {$error}");
    }
    if (!preg_match('/^Location:\s*\/inicio\s*$/mi', $response)) {
        throw new RuntimeException('El administrador no fue enviado a la ruta limpia /inicio.');
    }

    echo "AuthLoginHTTP: OK\n";
} finally {
    $pdo->prepare('DELETE FROM users WHERE email=?')->execute([$email]);
}
