<?php

declare(strict_types=1);

$root = dirname(__DIR__, 2);

foreach ([
    'assets/lib/fullcalendar/index.global.min.js',
    'assets/lib/bootstrap5/css/bootstrap.min.css',
    'assets/lib/bootstrap5/js/bootstrap.min.js',
    'assets/lib/bootstrap5/js/bootstrap.bundle.min.js',
    'assets/lib/popper/popper.min.js',
    'assets/lib/fontawesome6/css/all.min.css',
    'assets/lib/fontawesome6/webfonts/fa-solid-900.woff2',
    'assets/lib/fonts/local-fonts.css',
    'assets/lib/fonts/nunito/nunito-latin-400-normal.woff2',
    'assets/lib/fonts/lato/lato-latin-400-normal.woff2',
] as $localAsset) {
    assert(
        is_file($root.'/'.$localAsset) && filesize($root.'/'.$localAsset) > 0,
        'Falta dependencia local: '.$localAsset
    );
}

foreach ([
    $root.'/assets/lib/fontawesome6/css/all.min.css',
    $root.'/assets/lib/fonts/local-fonts.css',
] as $cssPath) {
    $css = file_get_contents($cssPath);
    assert(is_string($css));
    preg_match_all('/url\([\'\"]?([^\'\")]+)[\'\"]?\)/', $css, $matches);
    foreach ($matches[1] as $relativeAsset) {
        if (str_starts_with($relativeAsset, 'data:')) {
            continue;
        }
        $relativeAsset = preg_replace('/[?#].*$/', '', $relativeAsset);
        assert(
            is_string($relativeAsset) && is_file(dirname($cssPath).'/'.$relativeAsset),
            'La hoja '.$cssPath.' referencia un recurso local inexistente: '.$relativeAsset
        );
    }
}

$forbiddenHosts = [
    'cdn.jsdelivr.net',
    'cdnjs.cloudflare.com',
    'cdn.datatables.net',
    'unpkg.com',
    'maxcdn.bootstrapcdn.com',
    'stackpath.bootstrapcdn.com',
    'use.fontawesome.com',
    'fonts.googleapis.com',
    'fonts.gstatic.com',
];
$externalAssets = [];

foreach (['app', 'assets/css', 'assets/js', 'components', 'includes', 'public', 'views'] as $sourceDirectory) {
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root.'/'.$sourceDirectory, FilesystemIterator::SKIP_DOTS)
    );
    foreach ($iterator as $file) {
        if (!$file->isFile() || !in_array(strtolower($file->getExtension()), ['php', 'html', 'js', 'css'], true)) {
            continue;
        }
        $contents = file_get_contents($file->getPathname());
        if (!is_string($contents)) {
            continue;
        }
        foreach ($forbiddenHosts as $host) {
            if (stripos($contents, $host) !== false) {
                $externalAssets[] = substr($file->getPathname(), strlen($root) + 1).' -> '.$host;
            }
        }
    }
}

assert($externalAssets === [], 'Quedan recursos de interfaz externos: '.implode(', ', $externalAssets));

$head = file_get_contents($root.'/components/head.php');
$scripts = file_get_contents($root.'/components/scripts.php');
$loginHead = file_get_contents($root.'/components/login-head.php');
$loginScripts = file_get_contents($root.'/components/login-scripts.php');

assert(is_string($head) && str_contains($head, 'assets/lib/fonts/local-fonts.css'));
assert(is_string($scripts) && str_contains($scripts, 'assets/lib/fullcalendar/index.global.min.js'));
assert(is_string($loginHead) && str_contains($loginHead, '/assets/lib/bootstrap5/css/bootstrap.min.css'));
assert(is_string($loginHead) && str_contains($loginHead, '/assets/lib/fontawesome6/css/all.min.css'));
assert(is_string($loginScripts) && str_contains($loginScripts, '/assets/lib/popper/popper.min.js'));

echo "LocalFrontendDependencies: OK\n";
