<?php
$escapeCliente = static fn($value): string => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
include 'components/head.php';
?>

<body id="page-top">
   

    <!-- Page Wrapper -->
    <div id="wrapper">

        <?php include 'components/sidebar-dynamic.php'; ?>

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <?php include 'components/topbar-dynamic.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Editar Cliente</h1>
                        <a href="<?= ClienteRoutes::dashboard() ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Listado
                        </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Información del Cliente</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <form id="clienteForm" action="<?= ClienteRoutes::actualizar() ?>" method="POST">
                                        <input type="hidden" name="id" value="<?= $escapeCliente($cliente['id'] ?? '') ?>">

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ruc" class="font-weight-bold text-primary">RUC *</label>
                                                    <input type="text" name="ruc" id="ruc" class="form-control" value="<?= $escapeCliente($cliente['ruc'] ?? '') ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="nombre" class="font-weight-bold text-primary">Nombre del Cliente *</label>
                                                    <input type="text" name="nombre" id="nombre" class="form-control" value="<?= $escapeCliente($cliente['nombre'] ?? '') ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="telefono" class="font-weight-bold text-primary">Teléfono</label>
                                                    <input type="text" name="telefono" id="telefono" class="form-control" value="<?= $escapeCliente($cliente['telefono'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="email" class="font-weight-bold text-primary">Email</label>
                                                    <input type="email" name="email" id="email" class="form-control" value="<?= $escapeCliente($cliente['email'] ?? '') ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="categoria" class="font-weight-bold text-primary">Ramas</label>
                                                    <select name="categoria" id="categoria" class="form-control">
                                                        <option value="">Seleccione una rama</option>
                                                        <?php foreach($categorias as $row): ?>
                                                        <option value="<?= (int)$row['id'] ?>" <?= $categoriaCliente&&(int)$categoriaCliente['id']===(int)$row['id']?'selected':'' ?>><?= $escapeCliente($row['nombre'] ?? '') ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small class="form-text text-muted">Seleccione una rama para ver sus servicios</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios por Categoría</label>
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <h6 class="mb-0"><i class="fas fa-layer-group"></i> Selección de Servicios</h6>
                                                                <button type="button" class="btn btn-sm btn-primary" id="agregarCategoria">
                                                                    <i class="fas fa-plus"></i> Agregar Categoría
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <!-- Pestañas de categorías -->
                                                            <ul class="nav nav-tabs" id="categoriasTabs" role="tablist">
                                                                <li class="nav-item">
                                                                    <a class="nav-link active" id="instrucciones-tab" data-toggle="tab" href="#instrucciones" role="tab">
                                                                        <i class="fas fa-info-circle"></i> Instrucciones
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            
                                                            <!-- Contenido de las pestañas -->
                                                            <div class="tab-content" id="categoriasTabContent">
                                                                <div class="tab-pane fade show active" id="instrucciones" role="tabpanel">
                                                                    <div class="alert alert-info mt-3">
                                                                        <h6><i class="fas fa-lightbulb"></i> Cómo seleccionar servicios:</h6>
                                                                        <ol class="mb-0">
                                                                            <li>Haz clic en "Agregar Categoría" para seleccionar una rama de servicios</li>
                                                                            <li>Selecciona los servicios que necesites de esa categoría</li>
                                                                            <li>Repite el proceso para agregar más categorías</li>
                                                                            <li>Todos los servicios seleccionados aparecerán en el panel de la derecha</li>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-8">
                                                <!-- Aquí se cargarán las pestañas de categorías dinámicamente -->
                                            </div>
                                            <div class="col-md-4">
                                                <div class="card">
                                                    <div class="card-header py-2">
                                                        <h6 class="mb-0"><i class="fas fa-clipboard-list"></i> Servicios Seleccionados</h6>
                                                    </div>
                                                    <div class="card-body p-2">
                                                        <div id="servicios_seleccionados" class="small">
                                                            <span class="text-muted">Ningún servicio seleccionado</span>
                                                        </div>
                                                        <div class="mt-2">
                                                            <small class="text-muted">
                                                                <i class="fas fa-info-circle"></i> 
                                                                Total: <span id="total_servicios">0</span> servicios
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="gerente" class="font-weight-bold text-primary">Responsable</label>
                                                    <select name="gerente" id="gerente" class="form-control">
                                                        <option value="">Seleccione un responsable</option>
                                                        <?php foreach($gerentes as $row): ?>
                                                        <option value="<?= (int)$row['id'] ?>" <?= (int)$cliente['gerente_id']===(int)$row['id']?'selected':'' ?>><?= $escapeCliente(($row['name'] ?? '').' ('.($row['email'] ?? '').')') ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small class="form-text text-muted">Usuario responsable del cliente</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ciudad" class="font-weight-bold text-primary">Ciudad</label>
                                                    <select name="ciudad" id="ciudad" class="form-control">
                                                        <option value="">Seleccione una ciudad</option>
                                                        <?php foreach($ciudades as $row): ?>
                                                        <option value="<?= (int)$row['id'] ?>" <?= (int)$cliente['ciudad_id']===(int)$row['id']?'selected':'' ?>><?= $escapeCliente($row['nombre'] ?? '') ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ente" class="font-weight-bold text-primary">Ente</label>
                                                    <select name="ente" id="ente" class="form-control">
                                                        <option value="">Seleccione un ente</option>
                                                        <?php foreach($entes as $row): ?>
                                                        <option value="<?= (int)$row['id'] ?>" <?= (int)$cliente['ente_id']===(int)$row['id']?'selected':'' ?>><?= $escapeCliente($row['nombre'] ?? '') ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small class="form-text text-muted">Tipo de entidad o institución</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="rubro" class="font-weight-bold text-primary">Rubro</label>
                                                    <select name="rubro" id="rubro" class="form-control">
                                                        <option value="">Seleccione un rubro</option>
                                                        <?php foreach($rubros as $row): ?>
                                                        <option value="<?= (int)$row['id'] ?>" <?= (int)$cliente['rubro_id']===(int)$row['id']?'selected':'' ?>><?= $escapeCliente($row['nombre'] ?? '') ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                    <small class="form-text text-muted">Sector o actividad económica</small>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="direccion" class="font-weight-bold text-primary">Dirección</label>
                                                    <textarea name="direccion" id="direccion" class="form-control" rows="3" placeholder="Dirección completa del cliente"><?= $escapeCliente($cliente['direccion'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Contactos</label>
                                                    <div id="contactos-container">
                                                        <?php if (!empty($contactos)): ?>
                                                            <?php foreach ($contactos as $i => $c): ?>
                                                                <div class="contacto-block border rounded p-3 mb-3 bg-light">
                                                                    <h6 class="text-primary mb-2">Contacto <?= ($i+1) ?></h6>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-2">
                                                                            <input type="text" name="contactos_nombre[]" class="form-control" placeholder="Nombre" value="<?= $escapeCliente($c['nombre'] ?? '') ?>">
                                                                        </div>
                                                                        <div class="col-md-6 mb-2">
                                                                            <input type="text" name="contactos_cargo[]" class="form-control" placeholder="Cargo" value="<?= $escapeCliente($c['cargo'] ?? '') ?>">
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-4 mb-2">
                                                                            <input type="email" name="contactos_email[]" class="form-control" placeholder="Email" value="<?= $escapeCliente($c['email'] ?? '') ?>">
                                                                        </div>
                                                                        <div class="col-md-4 mb-2">
                                                                            <input type="text" name="contactos_telefono[]" class="form-control" placeholder="Teléfono" value="<?= $escapeCliente($c['telefono'] ?? '') ?>">
                                                                        </div>
                                                                        <div class="col-md-4 mb-2">
                                                                            <select name="contactos_canal_preferido[]" class="form-control">
                                                                                <option value="email" <?= ($c['canal_preferido'] == 'email') ? 'selected' : '' ?>>Email</option>
                                                                                <option value="telefono" <?= ($c['canal_preferido'] == 'telefono') ? 'selected' : '' ?>>Teléfono</option>
                                                                                <option value="whatsapp" <?= ($c['canal_preferido'] == 'whatsapp') ? 'selected' : '' ?>>WhatsApp</option>
                                                                                <option value="reunion" <?= ($c['canal_preferido'] == 'reunion') ? 'selected' : '' ?>>Reunión</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 mb-2">
                                                                            <input type="text" name="contactos_notas[]" class="form-control" placeholder="Notas" value="<?= $escapeCliente($c['notas'] ?? '') ?>">
                                                                        </div>
                                                                    </div>
                                                                    <button type="button" class="btn btn-danger btn-sm eliminar-contacto" style="display:none;">
                                                                        <i class="fas fa-trash"></i> Eliminar contacto
                                                                    </button>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        <?php else: ?>
                                                            <div class="contacto-block border rounded p-3 mb-3 bg-light">
                                                                <h6 class="text-primary mb-2">Contacto 1</h6>
                                                                <div class="row">
                                                                    <div class="col-md-6 mb-2">
                                                                        <input type="text" name="contactos_nombre[]" class="form-control" placeholder="Nombre">
                                                                    </div>
                                                                    <div class="col-md-6 mb-2">
                                                                        <input type="text" name="contactos_cargo[]" class="form-control" placeholder="Cargo">
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4 mb-2">
                                                                        <input type="email" name="contactos_email[]" class="form-control" placeholder="Email">
                                                                    </div>
                                                                    <div class="col-md-4 mb-2">
                                                                        <input type="text" name="contactos_telefono[]" class="form-control" placeholder="Teléfono">
                                                                    </div>
                                                                    <div class="col-md-4 mb-2">
                                                                        <select name="contactos_canal_preferido[]" class="form-control">
                                                                            <option value="email">Email</option>
                                                                            <option value="telefono">Teléfono</option>
                                                                            <option value="whatsapp">WhatsApp</option>
                                                                            <option value="reunion">Reunión</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-12 mb-2">
                                                                        <input type="text" name="contactos_notas[]" class="form-control" placeholder="Notas">
                                                                    </div>
                                                                </div>
                                                                <button type="button" class="btn btn-danger btn-sm eliminar-contacto" style="display:none;">
                                                                    <i class="fas fa-trash"></i> Eliminar contacto
                                                                </button>
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                    <button type="button" class="btn btn-success btn-sm" id="agregarContacto">
                                                        <i class="fas fa-plus"></i> Agregar otro contacto
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="estado" class="font-weight-bold text-primary">Estado</label>
                                                    <select name="estado" id="estado" class="form-control">
                                                        <option value="">Seleccione estado</option>
                                                        <option value="Activo" <?= ($cliente['estado'] == 'Activo') ? 'selected' : '' ?>>Activo</option>
                                                        <option value="Inactivo" <?= ($cliente['estado'] == 'Inactivo') ? 'selected' : '' ?>>Inactivo</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-save"></i> Actualizar Cliente
                                                </button>
                                                <a href="<?= ClienteRoutes::dashboard() ?>" class="btn btn-secondary btn-lg ml-2">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </a>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'components/footer.php'; ?>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>

    <!-- Script para contactos dinámicos -->
    <script type="application/json" id="clientes-editar-config"><?= json_encode(['servicios' => $configServicios], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
    <script src="assets/js/clientes-editar.js"></script>

</body>

</html> 
