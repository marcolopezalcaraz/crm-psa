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
                            <i class="fas fa-edit mr-2"></i>Editar Seguimiento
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
                            <form action="<?=SeguimientoRoutes::actualizar()?>" method="POST">
                                <input type="hidden" name="seguimiento_id" value="<?php echo $seguimiento['id']; ?>">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Al completar debe indicar un resultado y la acci&oacute;n realizada. Al cancelar debe explicar el motivo. Despu&eacute;s del cierre quedar&aacute; como historial de solo lectura.
                                </div>
                                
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
                                                                <option value="<?php echo $cliente['id']; ?>" <?php echo ($cliente['id'] == $seguimiento['cliente_id']) ? 'selected' : ''; ?>>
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
                                                                <option value="<?php echo $usuario['id']; ?>" <?php echo ($usuario['id'] == $seguimiento['responsable_id']) ? 'selected' : ''; ?>>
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
                                                        <input type="date" class="form-control" id="fecha_seguimiento" name="fecha_seguimiento" value="<?php echo $seguimiento['fecha_seguimiento']; ?>" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="fecha_proximo_seguimiento">Próximo Seguimiento</label>
                                                        <input type="date" class="form-control" id="fecha_proximo_seguimiento" name="fecha_proximo_seguimiento" value="<?php echo $seguimiento['fecha_proximo_seguimiento']; ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="tipo_seguimiento">Tipo de Seguimiento *</label>
                                                        <select class="form-control" id="tipo_seguimiento" name="tipo_seguimiento" required>
                                                            <option value="Llamada" <?php echo ($seguimiento['tipo_seguimiento'] == 'Llamada') ? 'selected' : ''; ?>>Llamada</option>
                                                            <option value="Email" <?php echo ($seguimiento['tipo_seguimiento'] == 'Email') ? 'selected' : ''; ?>>Email</option>
                                                            <option value="Reunión" <?php echo ($seguimiento['tipo_seguimiento'] == 'Reunión') ? 'selected' : ''; ?>>Reunión</option>
                                                            <option value="Propuesta" <?php echo ($seguimiento['tipo_seguimiento'] == 'Propuesta') ? 'selected' : ''; ?>>Propuesta</option>
                                                            <option value="Seguimiento" <?php echo ($seguimiento['tipo_seguimiento'] == 'Seguimiento') ? 'selected' : ''; ?>>Seguimiento</option>
                                                            <option value="Otro" <?php echo ($seguimiento['tipo_seguimiento'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="estado">Estado *</label>
                                                        <select class="form-control" id="estado" name="estado" required>
                                                            <option value="Pendiente" <?php echo ($seguimiento['estado'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                                                            <option value="En Proceso" <?php echo ($seguimiento['estado'] == 'En Proceso') ? 'selected' : ''; ?>>En Proceso</option>
                                                            <option value="Completado" <?php echo ($seguimiento['estado'] == 'Completado') ? 'selected' : ''; ?>>Completado</option>
                                                            <option value="Cancelado" <?php echo ($seguimiento['estado'] == 'Cancelado') ? 'selected' : ''; ?>>Cancelado</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="asunto">Asunto *</label>
                                                <input type="text" class="form-control" id="asunto" name="asunto" value="<?php echo htmlspecialchars((string)($seguimiento['asunto']??'')); ?>" required>
                                            </div>
                                            
                                            <div class="form-group">
                                                <label for="descripcion">Descripción *</label>
                                                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?php echo htmlspecialchars((string)($seguimiento['descripcion']??'')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Resultados y Valor -->
                                <div class="card mb-3">
                                    <div class="card-header" id="headingResults" data-toggle="collapse" data-target="#collapseResults" aria-expanded="false" aria-controls="collapseResults" style="cursor: pointer;">
                                        <h6 class="mb-0">
                                            <i class="fas fa-chart-line mr-2"></i>
                                            Resultados y Valor
                                            <i class="fas fa-chevron-down float-right"></i>
                                        </h6>
                                    </div>
                                    <div id="collapseResults" class="collapse" aria-labelledby="headingResults">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="resultado">Resultado</label>
                                                        <select class="form-control" id="resultado" name="resultado">
                                                            <option value="Pendiente" <?php echo ($seguimiento['resultado'] == 'Pendiente') ? 'selected' : ''; ?>>Pendiente</option>
                                                            <option value="Positivo" <?php echo ($seguimiento['resultado'] == 'Positivo') ? 'selected' : ''; ?>>Positivo</option>
                                                            <option value="Neutral" <?php echo ($seguimiento['resultado'] == 'Neutral') ? 'selected' : ''; ?>>Neutral</option>
                                                            <option value="Negativo" <?php echo ($seguimiento['resultado'] == 'Negativo') ? 'selected' : ''; ?>>Negativo</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="valor_potencial">Valor Potencial (G)</label>
                                                        <input type="number" step="0.01" class="form-control" id="valor_potencial" name="valor_potencial" value="<?php echo $seguimiento['valor_potencial']; ?>">
                                                    </div>
                                                </div>
                                            </div>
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
                                                <textarea class="form-control" id="acciones_realizadas" name="acciones_realizadas" rows="3"><?php echo htmlspecialchars((string)($seguimiento['acciones_realizadas']??'')); ?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="acciones_pendientes">Acciones Pendientes</label>
                                                <textarea class="form-control" id="acciones_pendientes" name="acciones_pendientes" rows="3"><?php echo htmlspecialchars((string)($seguimiento['acciones_pendientes']??'')); ?></textarea>
                                            </div>

                                            <div class="form-group">
                                                <label for="observaciones">Observaciones</label>
                                                <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?php echo htmlspecialchars((string)($seguimiento['observaciones']??'')); ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save mr-1"></i>Actualizar Seguimiento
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

    <script src="assets/js/seguimiento-editar.js"></script>
</body>
</html>
