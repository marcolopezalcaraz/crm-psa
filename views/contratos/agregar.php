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
                        <?php if ($oportunidad): ?>
                            Crear Contrato desde Oportunidad
                        <?php else: ?>
                            Nuevo Contrato
                        <?php endif; ?>
                    </h1>
                    <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver a Contratos
                    </a>
                </div>

                <?php if ($mensaje_error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($oportunidad): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Creando contrato desde oportunidad:</strong> Cliente: <?= htmlentities($oportunidad['cliente_nombre']) ?> | 
                        Valor: ₲<?= number_format($oportunidad['valor_propuesto'], 0, ',', '.') ?>
                    </div>
                <?php endif; ?>

                <form id="contratoForm" method="post" enctype="multipart/form-data" class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Información del Contrato</h6>
                    </div>
                    <div class="card-body">
                        
                        <!-- Origen del contrato -->
                        <input type="hidden" name="oportunidad_id" value="<?= $datos_prellenados['oportunidad_id'] ?? '' ?>">
                        
                        <div class="row">
                            <!-- Número Único del Contrato -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Número del Contrato</label>
                                    <input type="text" name="numero_contrato" id="numero_contrato" class="form-control bg-light"
                                           value="<?= htmlentities($_POST['numero_contrato'] ?? '') ?>" readonly
                                           placeholder="Seleccione ejercicio y área de negocio…">
                                    <small class="form-text text-muted" id="numero_contrato_ayuda">
                                        Se genera automáticamente: <strong>{año}-CONT-{correlativo}-{código}</strong> (ej. 2025-CONT-001-OUT).
                                        El año sale del ejercicio; el código, del <strong>área de negocio</strong> (AUD, OUT, IMP, LEG).
                                    </small>
                                </div>
                            </div>

                            <!-- Cliente -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Cliente *</label>
                                    <select name="cliente_id" class="form-control" required <?= $oportunidad ? 'disabled' : '' ?>>
                                        <option value="">Selecciona un cliente...</option>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <option value="<?= $cliente['id'] ?>" 
                                                <?= ($datos_prellenados['cliente_id'] ?? '') == $cliente['id'] ? 'selected' : '' ?>>
                                                <?= htmlentities($cliente['nombre']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if ($oportunidad): ?>
                                        <input type="hidden" name="cliente_id" value="<?= $datos_prellenados['cliente_id'] ?>">
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Ejercicio/Año -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Ejercicio/Año *</label>
                                    <input type="number" name="ejercicio" id="ejercicio_contrato" class="form-control" 
                                           value="<?= $_POST['ejercicio'] ?? ($datos_prellenados['ejercicio'] ?? date('Y')) ?>" 
                                           min="2000" max="2100" required>
                                    <small class="form-text text-muted">Ingresa el año del ejercicio (ej: 2025)</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary" for="area_negocio">Área de negocio *</label>
                                    <select name="area_negocio" id="area_negocio" class="form-control" required>
                                        <option value="">Seleccione un área...</option>
                                        <?php
                                        $area_negocio_post = $_POST['area_negocio'] ?? '';
                                        foreach (contratos_areas_negocio_opciones() as $opcion_area):
                                        ?>
                                            <option value="<?= htmlentities($opcion_area) ?>"
                                                <?= $area_negocio_post === $opcion_area ? 'selected' : '' ?>>
                                                <?= htmlentities($opcion_area) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">Define el sufijo del número de contrato.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Servicios por Categoría -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Servicios por Categoría *</label>
                            <div class="row">
                                <!-- Selección de Servicios -->
                                <div class="col-md-8">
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

                                <!-- Servicios Seleccionados -->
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
                        </div>

                        <!-- Descripción -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" 
                                      placeholder="Descripción detallada del contrato..."><?= htmlentities($_POST['descripcion'] ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <!-- Valor Contratado -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Valor Contratado *</label>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <select name="moneda" id="moneda" class="form-control" required>
                                                <option value="PYG" <?= ($_POST['moneda'] ?? 'PYG') == 'PYG' ? 'selected' : '' ?>>Guaraníes (₲)</option>
                                                <option value="USD" <?= ($_POST['moneda'] ?? 'PYG') == 'USD' ? 'selected' : '' ?>>Dólares ($)</option>
                                            </select>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <input type="text" id="valor_contratado_display" class="form-control" 
                                                       value="<?= $datos_prellenados['valor_contratado'] ?? '' ?>" 
                                                       placeholder="0" required>
                                                <input type="hidden" name="valor_contratado" id="valor_contratado">
                                                <div class="input-group-append">
                                                    <span class="input-group-text" id="simbolo_moneda">₲</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tipo de Cambio (solo visible si es USD) -->
                            <div class="col-md-3">
                                <div class="form-group" id="tipo_cambio_group" style="display: none;">
                                    <label class="font-weight-bold text-primary">Tipo de Cambio ₲/$</label>
                                    <input type="number" name="tipo_cambio" id="tipo_cambio" class="form-control" 
                                           value="<?= $_POST['tipo_cambio'] ?? '7000' ?>" 
                                           step="0.01" min="0" placeholder="7000">
                                    <small class="form-text text-muted">Cotización actual</small>
                                </div>
                            </div>

                            <!-- Valor Equivalente en Guaraníes -->
                            <div class="col-md-3">
                                <div class="form-group" id="valor_equivalente_group" style="display: none;">
                                    <label class="font-weight-bold text-primary">Equivalente en ₲</label>
                                    <div class="input-group">
                                        <input type="text" id="valor_equivalente" class="form-control" readonly>
                                        <div class="input-group-append">
                                            <span class="input-group-text">₲</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Horas Estimadas -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Horas Estimadas</label>
                                    <div class="input-group">
                                        <input type="number" name="horas_estimadas" class="form-control" 
                                               value="<?= htmlspecialchars((string)($_POST['horas_estimadas'] ?? $datos_prellenados['horas_estimadas'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                                               step="0.5" min="0">
                                        <div class="input-group-append">
                                            <span class="input-group-text">h</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Estado -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Estado</label>
                                    <select name="estado" class="form-control">
                                        <option value="borrador" <?= ($_POST['estado'] ?? '') == 'borrador' ? 'selected' : '' ?>>Borrador</option>
                                        <option value="vigente" <?= ($_POST['estado'] ?? '') == 'vigente' ? 'selected' : '' ?>>Vigente</option>
                                        <option value="finalizado" <?= ($_POST['estado'] ?? '') == 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                                        <option value="vencido" <?= ($_POST['estado'] ?? '') == 'vencido' ? 'selected' : '' ?>>Vencido</option>
                                        <option value="cancelado" <?= ($_POST['estado'] ?? '') == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Prioridad -->
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Prioridad</label>
                                    <select name="prioridad" class="form-control">
                                        <option value="Baja" <?= ($_POST['prioridad'] ?? '') == 'Baja' ? 'selected' : '' ?>>Baja</option>
                                        <option value="Media" <?= ($_POST['prioridad'] ?? '') == 'Media' ? 'selected' : '' ?>>Media</option>
                                        <option value="Alta" <?= ($_POST['prioridad'] ?? '') == 'Alta' ? 'selected' : '' ?>>Alta</option>
                                        <option value="Crítica" <?= ($_POST['prioridad'] ?? '') == 'Crítica' ? 'selected' : '' ?>>Crítica</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Fecha Inicio -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Fecha de Inicio *</label>
                                    <input type="date" name="fecha_inicio" class="form-control" 
                                           value="<?= $_POST['fecha_inicio'] ?? date('Y-m-d') ?>" required>
                                </div>
                            </div>

                            <!-- Fecha Fin Estimada -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Fecha de Fin Estimada *</label>
                                    <input type="date" name="fecha_fin_estimada" class="form-control" 
                                           value="<?= $_POST['fecha_fin_estimada'] ?? '' ?>" required>
                                </div>
                            </div>

                            <!-- Renovación Automática -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Renovación Automática</label>
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="renovacion_automatica" name="renovacion_automatica">
                                        <label class="custom-control-label" for="renovacion_automatica">
                                            Activar renovación automática
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Fecha Renovación -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="font-weight-bold text-primary">Fecha de Renovación</label>
                                    <input type="date" name="fecha_renovacion" class="form-control" 
                                           value="<?= $_POST['fecha_renovacion'] ?? '' ?>">
                                    <small class="form-text text-muted">Con renovación automática activa, el CRM avisa por correo a contacto2@example.invalid a 30 días y el día de la fecha.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Archivo PDF -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Documento del Contrato (PDF)</label>
                            <input type="file" name="archivo_pdf" class="form-control-file" accept=".pdf">
                            <small class="form-text text-muted">Sube el documento PDF del contrato firmado</small>
                        </div>

                        <!-- Notas -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Notas Adicionales</label>
                            <textarea name="notas" class="form-control" rows="3" 
                                      placeholder="Notas adicionales sobre el contrato..."><?= htmlentities($_POST['notas'] ?? '') ?></textarea>
                        </div>

                        <!-- Responsable y Equipo -->
                        <div class="form-group">
                            <div class="row">
                                <!-- Responsable Principal -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Responsable Principal *</label>
                                        <select name="responsable_id" class="form-control" required>
                                            <option value="">Selecciona un responsable...</option>
                                            <?php
                                            $resp_pre = (int) ($datos_prellenados['responsable_id'] ?? 0);
                                            $ids_resp_admin = array_column($responsables, 'id');
                                            foreach ($responsables as $resp):
                                                $sel = ($resp_pre > 0 && (int) $resp['id'] === $resp_pre && in_array($resp['id'], $ids_resp_admin, true));
                                            ?>
                                                <option value="<?= $resp['id'] ?>" <?= $sel ? 'selected' : '' ?>>
                                                    <?= htmlentities($resp['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Equipo Asignado -->
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Equipo Asignado</label>
                                        <select name="equipo_asignado[]" id="equipo_asignado" class="form-control" multiple size="6">
                                            <?php foreach ($equipo_usuarios as $resp): ?>
                                                <option value="<?= $resp['id'] ?>" 
                                                    <?= ($datos_prellenados['responsable_id'] ?? '') == $resp['id'] ? 'selected' : '' ?>>
                                                    <?= htmlentities($resp['name']) ?> (<?= ucfirst($resp['rol']) ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            Mantén presionado Ctrl (Cmd en Mac) para seleccionar múltiples usuarios
                                        </small>
                                    </div>
                                </div>

                                <!-- Usuarios Seleccionados -->
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header py-2">
                                            <h6 class="mb-0"><i class="fas fa-users"></i> Usuarios Seleccionados</h6>
                                        </div>
                                        <div class="card-body p-2">
                                            <div id="usuarios_seleccionados" class="small">
                                                <span class="text-muted">Ningún usuario seleccionado</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save"></i> Crear Contrato
                            </button>
                            <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-secondary btn-lg ml-2">
                                <i class="fas fa-times"></i> Cancelar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <?php include 'components/footer.php'; ?>
    </div>
</div>

<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>

<script id="contratoAgregarDatos" type="application/json"><?= json_encode(['serviciosOportunidad'=>$datos_prellenados['servicios_oportunidad']??[]],JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP) ?></script>
<script src="assets/js/contratos-agregar.js"></script>

</body>
</html> 

