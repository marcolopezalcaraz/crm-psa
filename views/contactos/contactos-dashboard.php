<?php include 'components/head.php';
$puedeCrearContacto = $rbac->hasPermission('contactos.create');
$puedeEditarContacto = $rbac->hasPermission('contactos.edit');
$puedeEliminarContacto = $rbac->hasPermission('contactos.delete');
$mostrarAccionesContacto = $puedeEditarContacto || $puedeEliminarContacto;
?>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <div class="container-fluid">
                    <h1 class="h3 mb-2 text-gray-800">Gestión de Contactos</h1>
                    <p class="mb-4">Administra todos los contactos de clientes y clientes potenciales del sistema.</p>
                    
                    <!-- Estadísticas rápidas -->
                    <div class="row mb-4">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Contactos</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($total_contactos) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-address-book fa-2x text-gray-300"></i>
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
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Contactos Clientes</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($contactos_clientes) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Contactos Potenciales</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($contactos_potenciales) ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-friends fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Promedio por Cliente</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?= ($contactos_clientes + $contactos_potenciales) > 0
                                                    ? number_format($total_contactos / ($contactos_clientes + $contactos_potenciales), 1)
                                                    : '0'
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?php 
                            $success = $_GET['success'];
                            if ($success == '1') {
                                echo '<i class="fas fa-check-circle"></i> Contacto agregado exitosamente.';
                            } elseif ($success == '2') {
                                echo '<i class="fas fa-check-circle"></i> Contacto actualizado exitosamente.';
                            } elseif ($success == '3') {
                                $deleted = $_GET['deleted'] ?? 'Contacto';
                                echo '<i class="fas fa-check-circle"></i> "' . htmlspecialchars($deleted) . '" eliminado exitosamente.';
                            }
                            ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> Error: <?php echo htmlspecialchars($_GET['error']); ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Filtros -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Filtros</h6>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="<?=ContactoRoutes::dashboard()?>">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="canal">Canal Preferido</label>
                                            <select class="form-control" id="canal" name="canal">
                                                <option value="">Todos los canales</option>
                                                <option value="Email" <?= $filtro_canal === 'Email' ? 'selected' : '' ?>>Email</option>
                                                <option value="Teléfono" <?= $filtro_canal === 'Teléfono' ? 'selected' : '' ?>>Teléfono</option>
                                                <option value="WhatsApp" <?= $filtro_canal === 'WhatsApp' ? 'selected' : '' ?>>WhatsApp</option>
                                                <option value="LinkedIn" <?= $filtro_canal === 'LinkedIn' ? 'selected' : '' ?>>LinkedIn</option>
                                                <option value="Reunión" <?= $filtro_canal === 'Reunión' ? 'selected' : '' ?>>Reunión</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="tipo">Tipo de Cliente</label>
                                            <select class="form-control" id="tipo" name="tipo">
                                                <option value="">Todos los tipos</option>
                                                <option value="Cliente" <?= $filtro_tipo === 'Cliente' ? 'selected' : '' ?>>Cliente</option>
                                                <option value="Cliente Potencial" <?= $filtro_tipo === 'Cliente Potencial' ? 'selected' : '' ?>>Cliente Potencial</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>&nbsp;</label>
                                            <div>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-filter"></i> Filtrar
                                                </button>
                                                <a href="<?=ContactoRoutes::dashboard()?>" class="btn btn-secondary">
                                                    <i class="fas fa-times"></i> Limpiar
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <!-- Tabla de contactos -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Lista de Contactos</h6>
                            <?php if ($puedeCrearContacto): ?>
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#contactoCrearModal">
                                <i class="fas fa-plus"></i> Agregar Contacto
                            </button>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Email</th>
                                            <th>Teléfono</th>
                                            <th>Cargo</th>
                                            <th>Cliente</th>
                                            <th>Canal Preferido</th>
                                            <th>Tipo Cliente</th>
                                            <th>Notas</th>
                                            <?php if ($mostrarAccionesContacto): ?><th>Acciones</th><?php endif; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($contactos as $contacto): ?>
                                        <tr>
                                            <td><?php echo $contacto['id']; ?></td>
                                            <td><?php echo htmlspecialchars((string)($contacto['nombre'] ?? '')); ?></td>
                                            <td>
                                                <?php if ($contacto['email']): ?>
                                                    <a href="mailto:<?php echo htmlspecialchars((string)($contacto['email'] ?? '')); ?>">
                                                        <?php echo htmlspecialchars((string)($contacto['email'] ?? '')); ?>
                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($contacto['telefono']): ?>
                                                    <a href="tel:<?php echo htmlspecialchars((string)($contacto['telefono'] ?? '')); ?>">
                                                        <?php echo htmlspecialchars((string)($contacto['telefono'] ?? '')); ?>
                                                    </a>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($contacto['cargo'] ?? '-'); ?></td>
                                            <td><?php echo htmlspecialchars((string)($contacto['cliente_nombre'] ?? '')); ?></td>
                                            <td>
                                                <?php if ($contacto['canal_preferido']): ?>
                                                    <span class="badge badge-info">
                                                        <?php echo htmlspecialchars((string)($contacto['canal_preferido'] ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge badge-<?php 
                                                    echo $contacto['tipo_cliente'] === 'Cliente' ? 'success' : 
                                                        ($contacto['tipo_cliente'] === 'Cliente Potencial' ? 'warning' : 'secondary'); 
                                                ?>">
                                                    <?php echo htmlspecialchars((string)($contacto['tipo_cliente'] ?? '')); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($contacto['notas']): ?>
                                                    <span title="<?php echo htmlspecialchars((string)($contacto['notas'] ?? '')); ?>">
                                                        <?php echo strlen($contacto['notas']) > 30 ? 
                                                            htmlspecialchars(substr((string)($contacto['notas'] ?? ''), 0, 30)) . '...' :
                                                            htmlspecialchars((string)($contacto['notas'] ?? '')); ?>
                                                    </span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <?php if ($mostrarAccionesContacto): ?>
                                            <td>
                                                <?php if ($puedeEditarContacto): ?>
                                                <button type="button" class="btn btn-warning btn-sm js-editar-contacto"
                                                   data-toggle="modal" data-target="#contactoEditarModal"
                                                   data-contacto="<?= htmlspecialchars(json_encode([
                                                       'id'=>(int)$contacto['id'],
                                                       'tipo_cliente'=>($contacto['tipo_entidad']??'')==='cliente'?'cliente':'potencial',
                                                       'cliente_id'=>(int)($contacto['cliente_id']??0),
                                                       'nombre'=>(string)($contacto['nombre']??''),
                                                       'cargo'=>(string)($contacto['cargo']??''),
                                                       'email'=>(string)($contacto['email']??''),
                                                       'telefono'=>(string)($contacto['telefono']??''),
                                                       'canal_preferido'=>(string)($contacto['canal_preferido']??'email'),
                                                       'notas'=>(string)($contacto['notas']??''),
                                                   ], JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT), ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8') ?>"
                                                   title="Editar contacto" aria-label="Editar contacto">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <?php endif; ?>
                                                <?php if ($puedeEliminarContacto): ?>
                                                <a href="<?=ContactoRoutes::eliminar((int)$contacto['id'])?>"
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('¿Estás seguro de que quieres eliminar este contacto?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                            <?php endif; ?>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>

    <?php if ($puedeCrearContacto): ?>
    <div class="modal fade" id="contactoCrearModal" tabindex="-1" role="dialog" aria-labelledby="contactoCrearModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title text-primary" id="contactoCrearModalLabel"><i class="fas fa-user-plus mr-2"></i>Agregar contacto</h5>
                        <small class="text-muted">Registra un contacto de un cliente o cliente potencial.</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <?php
                    $form=$formCrear;$contactoFormId='contactoCrearForm';$contactoFieldPrefix='crear-';
                    $contactoDataId='contactos-crear-data';$contactoModal=true;
                    require __DIR__.'/_formulario.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($puedeEditarContacto): ?>
    <div class="modal fade" id="contactoEditarModal" tabindex="-1" role="dialog" aria-labelledby="contactoEditarModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title text-primary" id="contactoEditarModalLabel"><i class="fas fa-user-edit mr-2"></i>Editar contacto</h5>
                        <small class="text-muted">Actualiza la información del contacto seleccionado.</small>
                    </div>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <?php
                    $form=$formEditar;$contactoFormId='contactoEditarForm';$contactoFieldPrefix='editar-';
                    $contactoDataId='contactos-editar-data';$contactoModal=true;
                    require __DIR__.'/_formulario.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php include 'components/scripts.php'; ?>
    
    <script src="assets/js/contactos-formulario.js"></script>
    <script src="assets/js/contactos-dashboard.js"></script>
</body>
</html>
