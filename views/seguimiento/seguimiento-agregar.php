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
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-plus mr-2"></i>Agregar Nuevo Seguimiento
                        </h1>
                        <a href="<?=SeguimientoRoutes::dashboard()?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-2"></i>Volver a Seguimiento
                        </a>
                    </div>
                    <?php include __DIR__.'/_mensajes.php'; ?>

                    <!-- Formulario -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Información del Seguimiento</h6>
                        </div>
                        <div class="card-body">
                            <form action="<?=SeguimientoRoutes::guardar()?>" method="POST">
                                <!-- Información Básica -->
                                <div class="card mb-3">
                                    <div class="card-header" id="headingBasic" data-toggle="collapse" data-target="#collapseBasic" aria-expanded="true" aria-controls="collapseBasic" style="cursor: pointer;">
                                        <h6 class="mb-0">
                                            <i class="fas fa-info-circle mr-2"></i>
                                            Información Básica
                                            <i class="fas fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="collapseBasic" class="collapse show" aria-labelledby="headingBasic">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cliente_id">Cliente *</label>
                                                        <select class="form-control" id="cliente_id" name="cliente_id" required>
                                                            <option value="">Seleccionar cliente...</option>
                                                            <?php foreach ($clientes as $cliente): ?>
                                                                <option value="<?php echo $cliente['id']; ?>">
                                                                    <?php echo htmlspecialchars($cliente['nombre']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="responsable_id">Responsable *</label>
                                                        <select class="form-control" id="responsable_id" name="responsable_id" required>
                                                            <option value="">Seleccionar responsable...</option>
                                                            <?php foreach ($usuarios as $usuario): ?>
                                                                <option value="<?php echo $usuario['id']; ?>">
                                                                    <?php echo htmlspecialchars($usuario['name']); ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="fecha_seguimiento">Fecha de Seguimiento *</label>
                                                        <input type="date" class="form-control" id="fecha_seguimiento" name="fecha_seguimiento" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="fecha_proximo_seguimiento">Próximo Seguimiento</label>
                                                        <input type="date" class="form-control" id="fecha_proximo_seguimiento" name="fecha_proximo_seguimiento">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="tipo_seguimiento">Tipo de Seguimiento *</label>
                                                        <select class="form-control" id="tipo_seguimiento" name="tipo_seguimiento" required>
                                                            <option value="">Seleccionar tipo...</option>
                                                            <option value="Llamada">Llamada</option>
                                                            <option value="Email">Email</option>
                                                            <option value="Reunión">Reunión</option>
                                                            <option value="Propuesta">Propuesta</option>
                                                            <option value="Seguimiento">Seguimiento</option>
                                                            <option value="Otro">Otro</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Estado inicial</label>
                                                        <input type="text" class="form-control" value="Pendiente" disabled>
                                                        <input type="hidden" name="estado" value="Pendiente">
                                                        <small class="form-text text-muted">El cierre y su resultado se registran posteriormente desde Editar.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Detalles del Seguimiento -->
                                <div class="card mb-3">
                                    <div class="card-header" id="headingDetails" data-toggle="collapse" data-target="#collapseDetails" aria-expanded="false" aria-controls="collapseDetails" style="cursor: pointer;">
                                        <h6 class="mb-0">
                                            <i class="fas fa-file-alt mr-2"></i>
                                            Detalles del Seguimiento
                                            <i class="fas fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="collapseDetails" class="collapse" aria-labelledby="headingDetails">
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="asunto">Asunto *</label>
                                                <input type="text" class="form-control" id="asunto" name="asunto" required>
                                            </div>

                                            <div class="form-group">
                                                <label for="descripcion">Descripción *</label>
                                                <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required></textarea>
                                            </div>

                                            <input type="hidden" name="resultado" value="Pendiente">
                                        </div>
                                    </div>
                                </div>

                                <!-- Acciones y Observaciones -->
                                <div class="card mb-3">
                                    <div class="card-header" id="headingActions" data-toggle="collapse" data-target="#collapseActions" aria-expanded="false" aria-controls="collapseActions" style="cursor: pointer;">
                                        <h6 class="mb-0">
                                            <i class="fas fa-tasks mr-2"></i>
                                            Acciones y Observaciones
                                            <i class="fas fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="collapseActions" class="collapse" aria-labelledby="headingActions">
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="acciones_realizadas">Acciones Realizadas</label>
                                                <textarea class="form-control" id="acciones_realizadas" name="acciones_realizadas" rows="3"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="acciones_pendientes">Acciones Pendientes</label>
                                                <textarea class="form-control" id="acciones_pendientes" name="acciones_pendientes" rows="3"></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="observaciones">Observaciones</label>
                                                <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>Guardar Seguimiento
                                    </button>
                                    <a href="<?=SeguimientoRoutes::dashboard()?>" class="btn btn-secondary ml-2">
                                        <i class="fas fa-times mr-1"></i>Cancelar
                                    </a>
                                </div>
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

    <script src="assets/js/seguimiento-agregar.js"></script>
</body>
</html> 
