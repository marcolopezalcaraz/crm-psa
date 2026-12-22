<?php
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
                        <h1 class="h3 mb-0 text-gray-800">Detalles del Cliente Potencial</h1>
                        <div>
                            <a href="<?= ProspectoRoutes::editar((int)$prospecto['id']) ?>" class="d-none d-sm-inline-block btn btn-sm btn-warning shadow-sm mr-2">
                                <i class="fas fa-edit fa-sm text-white-50"></i> Editar Prospecto
                            </a>
                            <a href="<?= ProspectoRoutes::dashboard() ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver a Prospectos
                            </a>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Información Básica -->
                        <div class="col-xl-8 col-lg-8">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-building"></i> Información Básica
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">RUC</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['ruc']) ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Empresa</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['empresa']) ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Email</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['email'] ?? 'No especificado') ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Teléfono</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['telefono'] ?? 'No especificado') ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Ciudad</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['ciudad'] ?? 'No especificada') ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Dirección</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['direccion'] ?? 'No especificada') ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Ente</label>
                                                <p class="form-control-plaintext">
                                                    <?= htmlentities($prospecto['ente_nombre'] ?? 'No especificado') ?>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Rubro</label>
                                                <p class="form-control-plaintext">
                                                    <?= htmlentities($prospecto['rubro_nombre'] ?? 'No especificado') ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Información de Contacto -->
                                    <hr class="my-4">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Fuente de Contacto</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['fuente_contacto'] ?? 'No especificada') ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Empresa que Refirió</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['empresa_referida'] ?? 'No aplica') ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Fecha de Contacto</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['fecha_contacto'] ?? 'No especificada') ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Estado y Probabilidad -->
                                    <hr class="my-4">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Estado</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge badge-<?= $prospecto['estado'] === 'Convertido' ? 'success' : ($prospecto['estado'] === 'Descartado' ? 'danger' : 'info') ?>">
                                                        <?= htmlentities($prospecto['estado']) ?>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Probabilidad de Conversión</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge badge-<?= $prospecto['probabilidad_conversion'] >= 75 ? 'success' : ($prospecto['probabilidad_conversion'] >= 50 ? 'warning' : 'info') ?>">
                                                        <?= htmlentities($prospecto['probabilidad_conversion']) ?>%
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Valor Estimado</label>
                                                <p class="form-control-plaintext"><?= number_format($prospecto['valor_estimado'] ?? 0, 0, '', '.') ?> ₲</p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notas -->
                                    <?php if (!empty($prospecto['notas'])): ?>
                                    <hr class="my-4">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Notas</label>
                                                <p class="form-control-plaintext"><?= nl2br(htmlentities($prospecto['notas'])) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                    <!-- Información de Seguimiento -->
                                    <?php if (!empty($prospecto['resumen'])): ?>
                                    <hr class="my-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Resumen</label>
                                                <p class="form-control-plaintext"><?= nl2br(htmlentities($prospecto['resumen'])) ?></p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Recomendación</label>
                                                <p class="form-control-plaintext"><?= nl2br(htmlentities($prospecto['recomendacion'] ?? '')) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>

                        <!-- Información Adicional -->
                        <div class="col-xl-4 col-lg-4">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-info-circle"></i> Información Adicional
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Próximo Contacto</label>
                                                <p class="form-control-plaintext"><?= htmlentities($prospecto['fecha_proximo_contacto'] ?? 'No programado') ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Prioridad</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge badge-<?= $prospecto['prioridad'] === 'Crítica' ? 'danger' : ($prospecto['prioridad'] === 'Alta' ? 'warning' : ($prospecto['prioridad'] === 'Media' ? 'info' : 'secondary')) ?>">
                                                        <?= htmlentities($prospecto['prioridad']) ?>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Responsable</label>
                                                <p class="form-control-plaintext"><?= htmlentities($responsable_nombre ?: 'No asignado') ?></p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="font-weight-bold text-primary">Etapa de Venta</label>
                                                <p class="form-control-plaintext">
                                                    <span class="badge badge-<?= $prospecto['etapa_venta'] === 'Cierre' ? 'success' : ($prospecto['etapa_venta'] === 'Perdida' ? 'danger' : 'info') ?>">
                                                        <?= htmlentities($prospecto['etapa_venta']) ?>
                                                    </span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Segunda Fila -->
                    <div class="row">

                        <!-- Servicios de Interés -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-layer-group"></i> Servicios de Interés
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    
                                    <?php if (!empty($servicios_prospecto)): ?>
                                        <?php
                                        // Agrupar servicios por categoría
                                        $servicios_por_categoria = [];
                                        foreach ($servicios_prospecto as $servicio) {
                                            $categoria = $servicio['categoria_nombre'];
                                            if (!isset($servicios_por_categoria[$categoria])) {
                                                $servicios_por_categoria[$categoria] = [];
                                            }
                                            $servicios_por_categoria[$categoria][] = $servicio;
                                        }
                                        ?>

                                        <?php foreach ($servicios_por_categoria as $categoria => $servicios): ?>
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <div class="card border-left-primary shadow-sm">
                                                    <div class="card-body py-2">
                                                        <h6 class="text-primary mb-2">
                                                            <i class="fas fa-tag"></i> <?= htmlentities($categoria) ?>
                                                        </h6>
                                                        <div class="row">
                                                            <?php foreach ($servicios as $servicio): ?>
                                                            <div class="col-md-4 col-lg-3 mb-2">
                                                                <div class="border rounded p-2 bg-light">
                                                                    <i class="fas fa-cog text-info"></i>
                                                                    <?= htmlentities($servicio['servicio_nombre']) ?>
                                                                </div>
                                                            </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <div class="alert alert-info">
                                                    <i class="fas fa-info-circle"></i> No hay servicios de interés especificados.
                                                </div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tercera Fila -->
                    <div class="row">

                        <!-- Contactos del Prospecto -->
                        <?php if (!empty($contactos)): ?>
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-users"></i> Contactos del Prospecto
                                    </h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Cargo</th>
                                                    <th>Email</th>
                                                    <th>Teléfono</th>
                                                    <th>Canal Preferido</th>
                                                    <th>Notas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($contactos as $contacto): ?>
                                                <tr>
                                                    <td><?= htmlentities($contacto['nombre']) ?></td>
                                                    <td><?= htmlentities($contacto['cargo'] ?? 'No especificado') ?></td>
                                                    <td><?= htmlentities($contacto['email'] ?? 'No especificado') ?></td>
                                                    <td><?= htmlentities($contacto['telefono'] ?? 'No especificado') ?></td>
                                                    <td>
                                                        <span class="badge badge-info">
                                                            <?= htmlentities(ucfirst($contacto['canal_preferido'] ?? 'email')) ?>
                                                        </span>
                                                    </td>
                                                    <td><?= htmlentities($contacto['notas'] ?? 'Sin notas') ?></td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <a href="<?= ProspectoRoutes::editar((int)$prospecto['id']) ?>" class="btn btn-warning btn-lg">
                                <i class="fas fa-edit"></i> Editar Prospecto
                            </a>
                            <a href="<?= ProspectoRoutes::dashboard() ?>" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-arrow-left"></i> Volver a Prospectos
                            </a>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <?php include 'components/footer.php'; ?>

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'components/modals.php'; ?>

    <?php include 'components/scripts.php'; ?>

</body>

</html>
