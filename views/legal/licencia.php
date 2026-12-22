<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid pb-4">
                <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-balance-scale text-primary mr-2"></i>Licencia del software</h1>
                <p class="text-muted mb-4">Información de titularidad, licencia y acceso al código fuente correspondiente.</p>

                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Titularidad</h6></div>
                    <div class="card-body">
                        <p><strong>Autor:</strong> Marco Lopez.</p>
                        <p><strong>Cotitular:</strong> Russell Bedford Paraguay, RUC 80055013-7.</p>
                        <p class="mb-0"><strong>Copyright:</strong> &copy; 2026 Marco Lopez y Russell Bedford Paraguay.</p>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">GNU Affero General Public License v3.0</h6></div>
                    <div class="card-body">
                        <p>Este programa se distribuye bajo la GNU Affero General Public License, versión 3 únicamente (<code>AGPL-3.0-only</code>).</p>
                        <p>Puede utilizarse, estudiarse, modificarse y redistribuirse bajo los términos de esa licencia. El programa se proporciona sin garantía.</p>
                        <a class="btn btn-outline-primary" href="/licencia/texto" target="_blank" rel="noopener"><i class="fas fa-file-alt mr-1"></i> Leer licencia completa</a>
                    </div>
                </div>

                <div class="card shadow">
                    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Código fuente correspondiente</h6></div>
                    <div class="card-body">
                        <p>Los usuarios de esta instancia pueden solicitar y recibir el código fuente correspondiente a la versión que están utilizando.</p>
                        <?php if ($source_url !== ''): ?>
                        <a class="btn btn-primary" href="<?= htmlspecialchars($source_url) ?>" target="_blank" rel="noopener noreferrer"><i class="fas fa-code-branch mr-1"></i> Acceder al código fuente</a>
                        <?php else: ?>
                        <div class="alert alert-warning">El administrador debe configurar <code>APP_SOURCE_URL</code> con el repositorio o archivo fuente de esta versión.</div>
                        <?php endif; ?>
                        <?php if ($source_access_url !== ''): ?>
                        <a class="btn btn-outline-secondary ml-2" href="<?= htmlspecialchars($source_access_url, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer"><i class="fas fa-external-link-alt mr-1"></i> Solicitar acceso</a>
                        <?php endif; ?>
                        <p class="small text-muted mt-3 mb-0">La licencia del software no incluye marcas, datos de producción, documentos, credenciales ni información de clientes.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>
<?php include 'components/scripts.php'; ?>
</body>
</html>
