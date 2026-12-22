<?php

$root = dirname(__DIR__, 2);
$view = file_get_contents($root.'/views/auth/login.php');
$css = file_get_contents($root.'/assets/css/login.css');
$head = file_get_contents($root.'/components/login-head.php');

assert(str_contains($view, 'class="login-page"'));
assert(str_contains($view, 'class="card login-card"'));
assert(!str_contains($view, 'style="height:100vh"'), 'El login no debe fijar la altura mediante estilos inline');
assert(!str_contains($view, 'style="width:400px'), 'La tarjeta no debe tener un ancho fijo inline');
assert(str_contains($view, 'inputmode="email"'), 'El correo debe abrir el teclado apropiado en móviles');
assert(!str_contains($view, 'fa-user me-2') && !str_contains($view, 'fa-lock me-2'), 'Las etiquetas no deben duplicar los iconos de los campos');
assert(str_contains($css, 'min-height: 100dvh'), 'El login debe respetar el viewport móvil dinámico');
assert(str_contains($css, 'max-width: 400px') && str_contains($css, 'width: 100%'), 'La tarjeta debe adaptarse a pantallas angostas');
assert(str_contains($css, '@media (max-width: 480px)'), 'Falta el ajuste para teléfonos');
assert(str_contains($css, '@media (max-height: 620px)'), 'Falta el ajuste para pantallas bajas y teclado móvil');
assert(str_contains($css, '.login-page .input-group:focus-within') && str_contains($css, 'border-color: #00afd3'), 'El foco debe utilizar el cian corporativo');
assert(preg_match('/\.login-submit\s*\{[^}]*width:\s*100%/s', $css) === 1, 'El botón principal debe ocupar todo el ancho');
assert(str_contains($css, 'background-color: #252951 !important'), 'La cabecera debe prevalecer sobre el estilo global de las tarjetas');
assert(str_contains($head, 'login.css?v='), 'El CSS responsive debe invalidar la caché al cambiar');

echo "LoginResponsiveTest OK\n";
