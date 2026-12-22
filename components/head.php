<?php
require_once __DIR__ . '/../app/Ui/HeadViewModel.php';
$head = new HeadViewModel(get_defined_vars(), $_SERVER);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <?php if (defined('CRM_FRONT_CONTROLLER') && CRM_FRONT_CONTROLLER): ?>
    <base href="/">
    <?php endif; ?>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?= $head->escape($head->description) ?>">
    <meta name="author" content="<?= $head->escape($head->author) ?>">

    <title><?= $head->escape($head->title) ?></title>

    <!-- Custom fonts for this template-->
    <link href="/assets/lib/fontawesome6/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="assets/lib/fonts/local-fonts.css" rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    
    <!-- Russell Bedford Brand Colors -->
    <link href="css/russell-bedford-colors.css" rel="stylesheet">
    <link href="assets/css/footer.css?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/css/footer.css') ?: 1) ?>" rel="stylesheet">
    <link href="assets/css/user-profile-modal.css?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/css/user-profile-modal.css') ?: 1) ?>" rel="stylesheet">
    <link href="assets/css/page-hero.css" rel="stylesheet">
    <link href="assets/css/actividad-modal-unificado.css" rel="stylesheet">
    <script src="assets/js/scroll-to-top.js?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/js/scroll-to-top.js') ?: 1) ?>" defer></script>
    <script src="assets/js/sidebar-menu-dismiss.js?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/js/sidebar-menu-dismiss.js') ?: 1) ?>" defer></script>
    <script src="assets/js/sidebar-integrations.js?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/js/sidebar-integrations.js') ?: 1) ?>" defer></script>
    <script src="assets/js/user-profile-modal.js?v=<?= (int) (@filemtime(dirname(__DIR__) . '/assets/js/user-profile-modal.js') ?: 1) ?>" defer></script>
    
    <?php if ($head->dataTables): ?>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="assets/lib/datatables/css/dataTables.bootstrap4.min.css">
    <!-- Buttons CSS -->
    <link rel="stylesheet" href="assets/lib/datatables/css/buttons.bootstrap4.min.css">
    <?php endif; ?>
    <?php if ($head->fullCalendar): ?>
    <!-- FullCalendar 6 incorpora sus estilos en el bundle global local. -->
    <?php endif; ?>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="img/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="img/favicon-16x16.png">
    <link rel="shortcut icon" href="img/favicon.ico">

    <!-- Meta tags adicionales para SEO -->
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#002884">
    
    <!-- Open Graph tags -->
    <meta property="og:title" content="<?= $head->escape($head->title) ?>">
    <meta property="og:description" content="<?= $head->escape($head->description) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= $head->escape($head->requestUri) ?>">
    
    <!-- Twitter Card tags -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= $head->escape($head->title) ?>">
    <meta name="twitter:description" content="<?= $head->escape($head->description) ?>">

</head>
