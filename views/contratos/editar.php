<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Editar Contrato - Sistema de Gestión</title>
    <?php include 'components/head.php'; ?>
</head>

<body id="page-top">
    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas fa-edit"></i> Editar Contrato
                        </h1>
                        <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Volver al Dashboard
                        </a>
                    </div>
                    
                    <?php if ($mensaje_error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($mensaje_exito): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form id="contratoForm" method="post" enctype="multipart/form-data" class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Información del Contrato</h6>
                        </div>
                        <div class="card-body">
                            
                            <div class="row">
                                <!-- Número del Contrato -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Número del Contrato *</label>
                                        <input type="text" name="numero_contrato" id="numero_contrato" class="form-control" 
                                               value="<?= htmlentities($contrato['numero_contrato']) ?>" required>
                                    </div>
                                </div>

                                <!-- Cliente -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Cliente *</label>
                                        <select name="cliente_id" class="form-control" required>
                                            <option value="">Selecciona un cliente...</option>
                                            <?php foreach ($clientes as $cliente): ?>
                                                <option value="<?= $cliente['id'] ?>" 
                                                    <?= $contrato['cliente_id'] == $cliente['id'] ? 'selected' : '' ?>>
                                                    <?= htmlentities($cliente['nombre']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                                        <!-- Ejercicio/Año -->
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Ejercicio/Año *</label>
                                <input type="number" name="ejercicio" class="form-control" 
                                       value="<?= $contrato['ejercicio'] ?? date('Y') ?>" 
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
                                            $area_actual = $contrato['area_negocio'] ?? '';
                                            foreach (contratos_areas_negocio_opciones() as $opcion_area):
                                            ?>
                                                <option value="<?= htmlentities($opcion_area) ?>"
                                                    <?= $area_actual === $opcion_area ? 'selected' : '' ?>>
                                                    <?= htmlentities($opcion_area) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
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
                                            <div class="card-header">
                                                <h6 class="mb-0"><i class="fas fa-check-circle"></i> Servicios Seleccionados</h6>
                                            </div>
                                            <div class="card-body">
                                                <div id="servicios_seleccionados_panel">
                                                    <span class="text-muted">Ningún servicio seleccionado</span>
                                                </div>
                                                <hr>
                                                <div class="text-center">
                                                    <span class="badge badge-info">Total: <span id="total_servicios">0</span></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Descripción -->
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Descripción del Contrato</label>
                                <textarea name="descripcion" class="form-control" rows="4" 
                                          placeholder="Describe los detalles del contrato..."><?= htmlentities($contrato['descripcion'] ?? '') ?></textarea>
                            </div>

                            <!-- Moneda y Valor Contratado -->
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Moneda *</label>
                                        <select name="moneda" id="moneda" class="form-control" required>
                                            <option value="PYG" <?= ($contrato['moneda'] ?? 'PYG') == 'PYG' ? 'selected' : '' ?>>Guaraníes (₲)</option>
                                            <option value="USD" <?= ($contrato['moneda'] ?? 'PYG') == 'USD' ? 'selected' : '' ?>>Dólares ($)</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Valor Contratado *</label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="simbolo_moneda">₲</span>
                                            </div>
                                            <input type="text" id="valor_contratado_display" class="form-control" 
                                                   placeholder="0" value="<?= number_format($contrato['valor_contratado'] ?? 0, 0, '.', '.') ?>" required>
                                            <input type="hidden" name="valor_contratado" id="valor_contratado" 
                                                   value="<?= $contrato['valor_contratado'] ?? '' ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4" id="tipo_cambio_group" style="display: <?= ($contrato['moneda'] ?? 'PYG') == 'USD' ? 'block' : 'none' ?>;">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Tipo de Cambio (₲/$)</label>
                                        <input type="number" name="tipo_cambio" id="tipo_cambio" class="form-control" 
                                               step="0.01" min="0" value="<?= $contrato['tipo_cambio'] ?? 7000 ?>">
                                    </div>
                                </div>
                            </div>

                            <!-- Valor Equivalente -->
                            <div class="row">
                                <div class="col-md-4" id="valor_equivalente_group" style="display: <?= ($contrato['moneda'] ?? 'PYG') == 'USD' ? 'block' : 'none' ?>;">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Valor Equivalente (₲)</label>
                                        <input type="text" id="valor_equivalente" class="form-control" readonly 
                                               value="<?= ($contrato['moneda'] ?? 'PYG') == 'USD' ? number_format(($contrato['valor_contratado'] ?? 0) * ($contrato['tipo_cambio'] ?? 7000), 0, '.', '.') : '' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Horas Estimadas -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Horas Estimadas</label>
                                        <input type="number" name="horas_estimadas" class="form-control" 
                                               value="<?= $contrato['horas_estimadas'] ?? '' ?>" min="0" step="0.5">
                                    </div>
                                </div>

                                <!-- Estado -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Estado</label>
                                        <select name="estado" class="form-control">
                                            <option value="borrador" <?= ($contrato['estado'] ?? '') == 'borrador' ? 'selected' : '' ?>>Borrador</option>
                                            <option value="vigente" <?= ($contrato['estado'] ?? '') == 'vigente' ? 'selected' : '' ?>>Vigente</option>
                                            <option value="finalizado" <?= ($contrato['estado'] ?? '') == 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
                                            <option value="vencido" <?= ($contrato['estado'] ?? '') == 'vencido' ? 'selected' : '' ?>>Vencido</option>
                                            <option value="cancelado" <?= ($contrato['estado'] ?? '') == 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Prioridad -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Prioridad</label>
                                        <select name="prioridad" class="form-control">
                                            <option value="Baja" <?= ($contrato['prioridad'] ?? '') == 'Baja' ? 'selected' : '' ?>>Baja</option>
                                            <option value="Media" <?= ($contrato['prioridad'] ?? '') == 'Media' ? 'selected' : '' ?>>Media</option>
                                            <option value="Alta" <?= ($contrato['prioridad'] ?? '') == 'Alta' ? 'selected' : '' ?>>Alta</option>
                                            <option value="Crítica" <?= ($contrato['prioridad'] ?? '') == 'Crítica' ? 'selected' : '' ?>>Crítica</option>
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
                                               value="<?= $contrato['fecha_inicio'] ?? date('Y-m-d') ?>" required>
                                    </div>
                                </div>

                                <!-- Fecha Fin Estimada -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Fecha de Fin Estimada *</label>
                                        <input type="date" name="fecha_fin_estimada" class="form-control" 
                                               value="<?= $contrato['fecha_fin_estimada'] ?? '' ?>" required>
                                    </div>
                                </div>

                                <!-- Renovación Automática -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="font-weight-bold text-primary">Renovación Automática</label>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="renovacion_automatica" name="renovacion_automatica" 
                                                   <?= ($contrato['renovacion_automatica'] ?? 0) ? 'checked' : '' ?>>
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
                                               value="<?= $contrato['fecha_renovacion'] ?? '' ?>">
                                        <small class="form-text text-muted">Con renovación automática activa, el CRM avisa por correo a contacto2@example.invalid a 30 días y el día de la fecha.</small>
                                    </div>
                                </div>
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
                                                $resp_actual = (int) ($contrato['responsable_id'] ?? 0);
                                                $en_lista = false;
                                                foreach ($responsables as $resp):
                                                    $sel = ($resp_actual > 0 && (int) $resp['id'] === $resp_actual);
                                                    if ($sel) {
                                                        $en_lista = true;
                                                    }
                                                ?>
                                                    <option value="<?= $resp['id'] ?>" <?= $sel ? 'selected' : '' ?>>
                                                        <?= htmlentities($resp['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                                <?php if ($resp_actual > 0 && !$en_lista): ?>
                                                    <option value="<?= $resp_actual ?>" selected>
                                                        <?= htmlentities($contrato['responsable_nombre'] ?? 'Responsable actual') ?> (inactivo o no admin)
                                                    </option>
                                                <?php endif; ?>
                                            </select>
                                            <small class="form-text text-muted">Solo administradores activos. Si el actual está inactivo, elegí otro al guardar.</small>
                                        </div>
                                    </div>

                                    <!-- Equipo Asignado -->
                                    <div class="col-md-5">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Equipo Asignado</label>
                                            <select name="equipo_asignado[]" id="equipo_asignado" class="form-control" multiple size="4">
                                                <?php foreach ($equipo_usuarios as $usuario): ?>
                                                    <option value="<?= $usuario['id'] ?>" 
                                                        <?= in_array($usuario['id'], json_decode($contrato['equipo_asignado'] ?? '[]', true) ?: []) ? 'selected' : '' ?>>
                                                        <?= htmlentities($usuario['name']) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="form-text text-muted">Solo usuarios activos. Mantén Ctrl (Cmd en Mac) para seleccionar varios.</small>
                                        </div>
                                    </div>

                                    <!-- Usuarios Seleccionados -->
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="font-weight-bold text-primary">Usuarios Seleccionados</label>
                                            <div id="usuarios_seleccionados" class="border rounded p-2" style="min-height: 100px;">
                                                <span class="text-muted">Ningún usuario seleccionado</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                                                    <!-- Archivo PDF -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Documento del Contrato (PDF)</label>
                            <?php if ($contrato['archivo_pdf']): ?>
                                <div class="mb-2">
                                    <strong>Archivo actual:</strong> 
                                    <a href="<?= ContratoRoutes::documento((int)$contrato['id']) ?>" target="_blank" rel="noopener" class="text-primary">
                                        <i class="fas fa-file-pdf"></i> Ver PDF actual
                                    </a>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="archivo_pdf" class="form-control-file" accept=".pdf">
                            <small class="form-text text-muted">
                                <?php if ($contrato['archivo_pdf']): ?>
                                    Sube un nuevo PDF para reemplazar el actual, o deja vacío para mantener el existente
                                <?php else: ?>
                                    Sube el documento PDF del contrato firmado
                                <?php endif; ?>
                            </small>
                        </div>

                        <!-- Notas -->
                        <div class="form-group">
                            <label class="font-weight-bold text-primary">Notas Adicionales</label>
                            <textarea name="notas" class="form-control" rows="3" 
                                      placeholder="Notas adicionales sobre el contrato..."><?= htmlentities($contrato['notas'] ?? '') ?></textarea>
                        </div>

                            <!-- Botones de acción -->
                            <div class="form-group text-center">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save"></i> Actualizar Contrato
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

    <!-- Input hidden para servicios existentes -->
    <input type="hidden" id="servicios_existentes" value="<?= htmlentities(json_encode($servicios_contrato)) ?>">

    <?php include 'components/scripts.php'; ?>

    <script src="assets/js/contratos-editar.js"></script>
</body>
</html>



