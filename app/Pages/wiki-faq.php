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

$videos = VideoCatalog::all(dirname(__DIR__, 2));
$disponibles = count(array_filter($videos, static fn(array $video): bool => $video['disponible']));
$page_title = 'Tutoriales en video | Russell Bedford Paraguay';
$page_description = 'Videos de capacitación para el uso del CRM';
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
                        <h1 class="h3 mb-1 text-gray-800">Tutoriales en video</h1>
                        <p class="text-muted mb-0">Aprendé a utilizar las funciones principales del sistema.</p>
                    </div>
                    <span class="badge badge-primary p-2"><?= $disponibles ?> disponibles</span>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-search"></i></span></div>
                            <input type="search" id="wikiVideoSearch" class="form-control" placeholder="Buscar tutorial por nombre, categoría o descripción...">
                        </div>
                    </div>
                </div>

                <div class="row" id="wikiVideoGrid">
                    <?php foreach ($videos as $video): ?>
                    <div class="col-md-6 col-xl-4 mb-4 wiki-video-item" data-search="<?= htmlspecialchars(mb_strtolower($video['titulo'].' '.$video['categoria'].' '.$video['descripcion'])) ?>">
                        <div class="card shadow h-100 wiki-video-card <?= $video['disponible'] ? '' : 'wiki-video-pending' ?>">
                            <div class="wiki-video-cover">
                                <span class="badge badge-light wiki-video-category"><?= htmlspecialchars($video['categoria']) ?></span>
                                <i class="fas <?= $video['disponible'] ? 'fa-play-circle' : 'fa-video-slash' ?>"></i>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="font-weight-bold text-primary"><?= htmlspecialchars($video['titulo']) ?></h5>
                                <p class="text-muted flex-grow-1"><?= htmlspecialchars($video['descripcion']) ?></p>
                                <?php if ($video['disponible']): ?>
                                    <a class="btn btn-primary btn-block" href="<?= htmlspecialchars(WikiRoutes::view($video['id'])) ?>"><i class="fas fa-play mr-1"></i> Ver tutorial</a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-block" disabled><i class="fas fa-clock mr-1"></i> Video pendiente</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div id="wikiVideoEmpty" class="wiki-empty mb-4 d-none"><i class="fas fa-search fa-2x text-muted mb-3"></i><p class="mb-0">No se encontraron tutoriales.</p></div>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>
<script src="assets/js/wiki-videos.js"></script>
</body>
</html>
