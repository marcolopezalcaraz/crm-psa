<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Iniciar Sesión'; ?></title>
    <link rel="icon" type="image/x-icon" href="img/logo1.png">
    <link href="/assets/lib/bootstrap5/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/lib/fontawesome6/css/all.min.css" rel="stylesheet">
    <!-- Russell Bedford Brand Colors -->
    <link href="css/russell-bedford-colors.css" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="img/favicon.ico">

    <link href="/assets/css/login.css?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/css/login.css') ?: 1) ?>" rel="stylesheet">
</head>
