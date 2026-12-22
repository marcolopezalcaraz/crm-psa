<?php
require_once dirname(__DIR__, 2).'/includes/bootstrap.php';
require_once dirname(__DIR__, 2).'/includes/db.php';
require_once dirname(__DIR__, 2).'/includes/AuthMiddleware.php';
require_once dirname(__DIR__).'/Wiki/VideoCatalog.php';
require_once dirname(__DIR__).'/Wiki/WikiRoutes.php';

$auth = new AuthMiddleware();
if (!$auth->getUserId()) {
    header('Location: /acceso');
    exit;
}

$video = VideoCatalog::find(dirname(__DIR__, 2), (string)($_GET['id'] ?? ''));
if (!$video) {
    header('Location: '.WikiRoutes::index().'?error=video_no_encontrado');
    exit;
}

$page_title = $video['titulo'].' | Tutoriales';
$page_description = $video['descripcion'];
include 'components/head.php';
?>
<link rel="stylesheet" href="assets/css/wiki-videos.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <div>
                        <span class="badge badge-primary mb-2"><?= htmlspecialchars($video['categoria']) ?></span>
                        <h1 class="h3 mb-1 text-gray-800"><?= htmlspecialchars($video['titulo']) ?></h1>
                        <p class="text-muted mb-0"><?= htmlspecialchars($video['descripcion']) ?></p>
                    </div>
                    <a href="<?= htmlspecialchars(WikiRoutes::index()) ?>" class="btn btn-secondary mt-3 mt-sm-0"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <?php if ($video['disponible']): ?>
                            <video class="wiki-player" controls preload="metadata" controlsList="nodownload">
                                <source src="<?= htmlspecialchars(WikiRoutes::stream($video['id'])) ?>" type="video/mp4">
                                Tu navegador no puede reproducir este video.
                            </video>
                        <?php else: ?>
                            <div class="wiki-empty"><i class="fas fa-video-slash fa-3x text-muted mb-3"></i><h5>Video pendiente de carga</h5><p class="text-muted mb-0">Archivo esperado: <code><?= htmlspecialchars($video['archivo']) ?></code></p></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>
</body>
</html>
