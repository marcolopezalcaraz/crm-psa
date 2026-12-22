<?php

$root = dirname(__DIR__, 2);
$footer = file_get_contents($root.'/components/footer.php');
$head = file_get_contents($root.'/components/head.php');
$css = file_get_contents($root.'/assets/css/footer.css');

assert($footer !== false);
assert($head !== false);
assert($css !== false);

assert(!str_contains($footer, 'Copyright &copy;'), 'El footer todavía muestra la palabra Copyright');
assert(str_contains($footer, '<span>&copy; 2026 Russell Bedford Paraguay</span>'));
assert(str_contains($footer, 'class="footer-legal-details" hidden'), 'Los detalles legales deben permanecer ocultos');
assert(str_contains($footer, '<span>Marco Lopez</span>'), 'La autoría debe conservarse para poder restaurarla');
assert(str_contains($footer, 'class="footer-separator"'));
assert(str_contains($footer, 'class="footer-license-link"'));
assert(str_contains($css, 'margin: 0 0.35rem;'), 'El separador no conserva aire simétrico');
assert(str_contains($css, 'color: #002884 !important;'), 'El enlace no usa el azul de marca');
assert(str_contains($css, 'color: #00afd3 !important;'), 'Falta el estado interactivo cian');
assert(str_contains($head, "assets/css/footer.css?v="), 'El estilo del footer no está cargado con control de caché');

echo "FooterPresentationTest OK\n";
