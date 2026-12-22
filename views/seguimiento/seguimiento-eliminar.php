<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-trash mr-2"></i>Eliminar Seguimiento</h1>
                    <a href="<?=SeguimientoRoutes::dashboard()?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-2"></i>Volver</a>
                </div>
                <div class="card shadow mb-4">
                    <div class="card-header py-3 bg-danger text-white"><h6 class="m-0 font-weight-bold">Confirmar eliminaci&oacute;n</h6></div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <p>Se eliminar&aacute; permanentemente el seguimiento de <strong><?= htmlspecialchars($seguimiento['cliente_nombre'] ?? '') ?></strong>:</p>
                            <p><strong><?= htmlspecialchars($seguimiento['asunto'] ?? '') ?></strong></p>
                        </div>
                        <form method="post" class="text-center">
                            <button type="submit" class="btn btn-danger"><i class="fas fa-trash mr-1"></i>S&iacute;, eliminar</button>
                            <a href="<?=SeguimientoRoutes::dashboard()?>" class="btn btn-secondary ml-2">Cancelar</a>
                        </form>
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
