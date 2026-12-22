<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Administración de Permisos | Russell Bedford Paraguay</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="css/russell-bedford-colors.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/administracion-permisos.css">
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Administración de Permisos</h1>
                    </div>

                    <!-- Mensajes -->
                    <?php if ($mensaje_exito): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <?php if ($mensaje_error): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Estadísticas -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Roles</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($roles) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Permisos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= count($permissions) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-key fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Gestión de Permisos por Rol -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Gestión de Permisos por Rol</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" id="rbacForm">
                                <input type="hidden" name="action" id="formAction" value="">
                                <input type="hidden" name="role_id" id="formRoleId" value="">
                                <input type="hidden" name="permission_id" id="formPermissionId" value="">
                                
                                <?php foreach ($roles as $role): ?>
                                <div class="role-section">
                                    <h5 class="text-primary">
                                        <i class="fas fa-user-tag"></i> 
                                        Rol: <strong><?= htmlentities($role['name']) ?></strong>
                                        <small class="text-muted">(<?= htmlentities($role['description']) ?>)</small>
                                    </h5>
                                    
                                    <?php foreach ($permissions_by_module as $module => $module_permissions): ?>
                                    <div class="permission-group">
                                        <h6 class="text-info">
                                            <i class="fas fa-folder"></i> 
                                            <?= ucfirst($module) ?>
                                        </h6>
                                        
                                        <?php foreach ($module_permissions as $permission): ?>
                                        <div class="permission-item">
                                            <label class="form-check-label">
                                                <input type="checkbox" 
                                                       class="permission-checkbox" 
                                                       data-role-id="<?= $role['id'] ?>" 
                                                       data-permission-id="<?= $permission['id'] ?>"
                                                       <?= in_array($permission['id'], $role_permissions[$role['id']] ?? []) ? 'checked' : '' ?>>
                                                <code><?= htmlentities($permission['name']) ?></code>
                                                <small class="text-muted">- <?= htmlentities($permission['description']) ?></small>
                                            </label>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <hr>
                                </div>
                                <?php endforeach; ?>
                            </form>
                        </div>
                    </div>

                    <!-- Información del Sistema -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Información del Sistema RBAC</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Roles Disponibles:</h6>
                                    <ul>
                                        <?php foreach ($roles as $role): ?>
                                        <li><strong><?= htmlentities($role['name']) ?></strong>: <?= htmlentities($role['description']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Módulos del Sistema:</h6>
                                    <ul>
                                        <?php foreach (array_keys($permissions_by_module) as $module): ?>
                                        <li><strong><?= ucfirst($module) ?></strong></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include 'components/footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="js/sb-admin-2.min.js"></script>

    <script src="assets/js/administracion-permisos.js"></script>
</body>
</html>
