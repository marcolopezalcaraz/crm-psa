<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Editar Oportunidad</h1>



                    <!-- Mensaje de error -->
                    <?php if (!empty($mensaje_error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Mensaje de éxito -->
                    <?php if (!empty($mensaje_exito)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    <?php endif; ?>

                    <!-- Content Row -->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Información de la Oportunidad</h6>
                                </div>
                                <div class="card-body">
                                    <form id="oportunidadForm" method="POST" action="" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="titulo">Referencia del negocio *</label>
                                                    <input type="text" class="form-control" id="titulo" name="titulo" maxlength="120"
                                                           value="<?= htmlentities($oportunidad['titulo']) ?>" required placeholder="Ej.: Oportunidad – nombre comercial">
                                                    <small class="form-text text-muted">Texto corto para listas y tableros. Se puede sugerir al cambiar cliente o prospecto si el campo sigue vacío o coincide con la última sugerencia.</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="tipo_cliente">Tipo de Cliente *</label>
                                                    <select class="form-control" id="tipo_cliente" name="tipo_cliente" required>
                                                        <option value="">Seleccione el tipo</option>
                                                        <option value="cliente_existente" <?= $oportunidad['cliente_id'] ? 'selected' : '' ?>>Cliente Existente</option>
                                                        <option value="prospecto" <?= $oportunidad['cliente_potencial_id'] ? 'selected' : '' ?>>Prospecto</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="descripcion">Descripción</label>
                                                    <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?= htmlentities($oportunidad['descripcion']) ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Campo Etapa -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="etapa">Etapa *</label>
                                                    <select class="form-control" id="etapa" name="etapa" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Prospección" <?= $etapa_guardada === 'Prospección' ? 'selected' : '' ?>>Prospección</option>
                                                        <option value="Calificación" <?= $etapa_guardada === 'Calificación' ? 'selected' : '' ?>>Calificación</option>
                                                        <option value="Propuesta" <?= $etapa_guardada === 'Propuesta' ? 'selected' : '' ?>>Propuesta</option>
                                                        <option value="Negociación" <?= $etapa_guardada === 'Negociación' ? 'selected' : '' ?>>Negociación</option>
                                                        <option value="Cerrado Ganado" <?= $etapa_guardada === 'Cerrado Ganado' ? 'selected' : '' ?>>Cerrado Ganado</option>
                                                        <option value="Cerrado Perdido" <?= $etapa_guardada === 'Cerrado Perdido' ? 'selected' : '' ?>>Cerrado Perdido</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tipo de Cliente -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="cliente_id">Cliente Existente</label>
                                                    <select class="form-control" id="cliente_id" name="cliente_id">
                                                        <option value="">Seleccione un cliente</option>
                                                        <?php foreach ($clientes as $cliente): ?>
                                                            <option value="<?= $cliente['id'] ?>" 
                                                                    <?= $cliente['id'] == $oportunidad['cliente_id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($cliente['nombre']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="cliente_potencial_id">Prospecto</label>
                                                    <select class="form-control" id="cliente_potencial_id" name="cliente_potencial_id">
                                                        <option value="">Seleccione un prospecto</option>
                                                        <?php foreach ($prospectos as $prospecto): ?>
                                                            <option value="<?= $prospecto['id'] ?>" 
                                                                    data-estado="<?= htmlentities($prospecto['estado']) ?>"
                                                                    data-probabilidad="<?= htmlentities($prospecto['probabilidad_conversion']) ?>"
                                                                    data-prioridad="<?= htmlentities($prospecto['prioridad']) ?>"
                                                                    data-etapa-venta="<?= htmlentities($prospecto['etapa_venta']) ?>"
                                                                    <?= $prospecto['id'] == $oportunidad['cliente_potencial_id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($prospecto['nombre']) ?> - <?= htmlentities($prospecto['empresa']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Servicios de Interés -->
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios de Interés *</label>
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
                                            
                                            <!-- Servicios Seleccionados -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios Seleccionados</label>
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="mb-0"><i class="fas fa-check-circle"></i> Servicios Elegidos</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div id="serviciosSeleccionados" class="alert alert-info">
                                                                <i class="fas fa-info-circle"></i> No hay servicios seleccionados
                                                            </div>
                                                            <input type="hidden" id="servicios_existentes" value="<?= htmlentities(json_encode($servicios_existentes)) ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="fuente_oportunidad">Fuente de la Oportunidad *</label>
                                                    <select class="form-control" id="fuente_oportunidad" name="fuente_oportunidad" required>
                                                        <option value="">Seleccione la fuente</option>
                                                        <option value="Cliente Existente" <?= $oportunidad['fuente_oportunidad'] === 'Cliente Existente' ? 'selected' : '' ?>>Cliente Existente</option>
                                                        <option value="Prospecto" <?= $oportunidad['fuente_oportunidad'] === 'Prospecto' ? 'selected' : '' ?>>Prospecto</option>
                                                        <option value="Website" <?= $oportunidad['fuente_oportunidad'] === 'Website' ? 'selected' : '' ?>>Website</option>
                                                        <option value="Otro" <?= $oportunidad['fuente_oportunidad'] === 'Otro' ? 'selected' : '' ?>>Otro</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <?php if (!empty($oportunidad['numero_propuesta'])): ?>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label class="text-muted">N° propuesta</label>
                                                    <div class="form-control-plaintext font-weight-bold h5 mb-0"><?= (int) $oportunidad['numero_propuesta'] ?></div>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="moneda">Moneda</label>
                                                    <select class="form-control" id="moneda" name="moneda">
                                                        <option value="PYG" <?= $moneda_act === 'PYG' ? 'selected' : '' ?>>PYG</option>
                                                        <option value="USD" <?= $moneda_act === 'USD' ? 'selected' : '' ?>>USD</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="valor_moneda_origen">Importe presupuestado</label>
                                                    <input type="text" class="form-control" id="valor_moneda_origen" name="valor_moneda_origen"
                                                           inputmode="numeric" autocomplete="off" placeholder="Ej: 1.500.000"
                                                           value="<?= htmlentities($importe_editar_input, ENT_QUOTES, 'UTF-8') ?>">
                                                    <small class="form-text text-muted">Use punto como separador de miles (ej. 1.000.000)</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3" id="wrap_tipo_cambio_edit" style="<?= $moneda_act === 'USD' ? '' : 'display:none;' ?>">
                                                <div class="form-group">
                                                    <label for="tipo_cambio_usd_pyg">TC USD → PYG</label>
                                                    <input type="text" class="form-control" id="tipo_cambio_usd_pyg" name="tipo_cambio_usd_pyg"
                                                           inputmode="numeric" autocomplete="off"
                                                           value="<?= htmlentities(
                                                               $oportunidad['tipo_cambio_usd_pyg'] !== null && $oportunidad['tipo_cambio_usd_pyg'] !== ''
                                                                   ? number_format((float) $oportunidad['tipo_cambio_usd_pyg'], 0, ',', '.')
                                                                   : '6.350',
                                                               ENT_QUOTES,
                                                               'UTF-8'
                                                           ) ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="text-muted small">Equivalente PYG</label>
                                                    <div class="form-control-plaintext font-weight-bold" id="valor_pyg_preview">
                                                        <?= number_format($pyg_preview_editar, 0, ',', '.') ?> ₲
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_envio_propuesta">Fecha envío propuesta</label>
                                                    <input type="date" class="form-control" id="fecha_envio_propuesta" name="fecha_envio_propuesta"
                                                           value="<?= htmlentities($oportunidad['fecha_envio_propuesta'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_cierre_real">Fecha cierre real</label>
                                                    <input type="date" class="form-control" id="fecha_cierre_real" name="fecha_cierre_real"
                                                           value="<?= htmlentities($oportunidad['fecha_cierre_real'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="motivo_perdida">Motivo pérdida</label>
                                                    <input type="text" class="form-control" id="motivo_perdida" name="motivo_perdida"
                                                           value="<?= htmlentities($oportunidad['motivo_perdida'] ?? '') ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="horas_presupuestadas">Horas Presupuestadas</label>
                                                    <input type="number" step="0.01" class="form-control" id="horas_presupuestadas" name="horas_presupuestadas" 
                                                           value="<?= $oportunidad['horas_presupuestadas'] ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="probabilidad">Probabilidad (%)</label>
                                                    <input type="number" min="0" max="100" class="form-control" id="probabilidad" name="probabilidad" 
                                                           value="<?= $oportunidad['probabilidad'] ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="prioridad">Prioridad *</label>
                                                    <select class="form-control" id="prioridad" name="prioridad" required>
                                                        <option value="">Seleccione la prioridad</option>
                                                        <option value="Baja" <?= $prioridad_guardada === 'Baja' ? 'selected' : '' ?>>Baja</option>
                                                        <option value="Media" <?= $prioridad_guardada === 'Media' ? 'selected' : '' ?>>Media</option>
                                                        <option value="Alta" <?= $prioridad_guardada === 'Alta' ? 'selected' : '' ?>>Alta</option>
                                                        <option value="Crítica" <?= $prioridad_guardada === 'Crítica' ? 'selected' : '' ?>>Crítica</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="fecha_cierre_estimada">Fecha de Cierre Estimada</label>
                                                    <input type="date" class="form-control" id="fecha_cierre_estimada" name="fecha_cierre_estimada" 
                                                           value="<?= $oportunidad['fecha_cierre_estimada'] ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="responsable_id">Responsable</label>
                                                    <select class="form-control" id="responsable_id" name="responsable_id">
                                                        <option value="">Seleccione un responsable</option>
                                                        <?php foreach ($usuarios as $usuario): ?>
                                                            <option value="<?= $usuario['id'] ?>" 
                                                                    <?= $usuario['id'] == $oportunidad['responsable_id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($usuario['name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="notas">Notas</label>
                                                    <textarea class="form-control" id="notas" name="notas" rows="3"><?= htmlentities($oportunidad['notas']) ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        $contactos_modo_agregar = true;
                                        $contactos_titulo = 'Contactos del cliente / prospecto';
                                        include 'components/contactos_formulario.php';
                                        ?>

                                        <!-- Documentos Relacionados -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <h5>Documentos Relacionados</h5>
                                                
                                                <?php if (count($documentos) > 0): ?>
                                                    <div class="table-responsive mb-3">
                                                        <table class="table table-bordered table-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>Documento</th>
                                                                    <th>Tipo</th>
                                                                    <th>Descripción</th>
                                                                    <th>Subido por</th>
                                                                    <th>Fecha</th>
                                                                    <th>Acciones</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php foreach ($documentos as $documento): ?>
                                                                    <tr>
                                                                        <td><?= htmlentities($documento['nombre_original']) ?></td>
                                                                        <td><?= htmlentities($documento['tipo_documento']) ?></td>
                                                                        <td><?= htmlentities($documento['descripcion']) ?></td>
                                                                        <td><?= htmlentities($documento['subido_por_nombre']) ?></td>
                                                                        <td><?= date('d/m/Y H:i', strtotime($documento['fecha_subida'])) ?></td>
                                                                        <td>
                                                                            <button type="button" class="btn btn-sm btn-success mb-1 js-abrir-modal-envio-email" title="Enviar por correo desde el CRM"
                                                                                    data-documento-id="<?= (int) $documento['id'] ?>">
                                                                                <i class="fas fa-envelope"></i>
                                                                            </button>
                                                                            <a href="<?= OportunidadRoutes::documento((int)$documento['id']) ?>"
                                                                               class="btn btn-sm btn-primary mb-1">
                                                                                <i class="fas fa-download"></i>
                                                                            </a>
                                                                            <button type="button" class="btn btn-sm btn-danger mb-1" 
                                                                                    onclick="eliminarDocumento(<?= $documento['id'] ?>)">
                                                                                <i class="fas fa-trash"></i>
                                                                            </button>
                                                                        </td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                <?php else: ?>
                                                    <div class="alert alert-info">
                                                        <i class="fas fa-info-circle"></i> No hay documentos adjuntos a esta oportunidad.
                                                    </div>
                                                <?php endif; ?>

                                                <div class="mt-4 pt-3 border-top">
                                                    <h6 class="font-weight-bold text-secondary mb-2"><i class="fas fa-paper-plane"></i> Historial de envíos por correo (CRM)</h6>
                                                    <p class="small text-muted">Los envíos realizados desde esta pantalla quedan registrados aquí para trazabilidad.</p>
                                                    <?php if (!empty($envios_email)): ?>
                                                        <div class="table-responsive">
                                                            <table class="table table-sm table-bordered mb-0">
                                                                <thead class="thead-light">
                                                                    <tr>
                                                                        <th>Fecha</th>
                                                                        <th>Para</th>
                                                                        <th>CC</th>
                                                                        <th>Asunto</th>
                                                                        <th>Adjunto</th>
                                                                        <th>Enviado por</th>
                                                                        <th>Estado</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($envios_email as $ev): ?>
                                                                        <tr class="<?= ($ev['estado'] ?? '') === 'error' ? 'table-danger' : '' ?>">
                                                                            <td><?= date('d/m/Y H:i', strtotime($ev['enviado_en'])) ?></td>
                                                                            <td><?= htmlentities($ev['para_email']) ?></td>
                                                                            <td><small><?= htmlentities($ev['cc_emails'] ?? '') ?></small></td>
                                                                            <td><?= htmlentities($ev['asunto']) ?></td>
                                                                            <td><?= htmlentities($ev['adjunto_nombre'] ?? '—') ?></td>
                                                                            <td><?= htmlentities($ev['enviado_por_nombre'] ?? '') ?></td>
                                                                            <td>
                                                                                <?php if (($ev['estado'] ?? '') === 'enviado'): ?>
                                                                                    <span class="badge badge-success">Enviado</span>
                                                                                <?php else: ?>
                                                                                    <span class="badge badge-danger" title="<?= htmlentities($ev['mensaje_error'] ?? '') ?>">Error</span>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    <?php else: ?>
                                                        <p class="text-muted small mb-0">Aún no hay envíos registrados desde el CRM.</p>
                                                    <?php endif; ?>
                                                </div>

                                                <!-- Subida de nuevo documento -->
                                                <div class="form-row">
                                                    <div class="form-group col-md-4">
                                                        <label>Tipo de Documento</label>
                                                        <select name="tipo_documento" class="form-control">
                                                            <option value="">Seleccione tipo...</option>
                                                            <option value="cotizacion">Formulario de Cotización</option>
                                                            <option value="diagnostico">Formulario de Diagnóstico</option>
                                                            <option value="propuesta">Propuesta Comercial</option>
                                                            <option value="otro">Otro Documento</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label>Archivo</label>
                                                        <input type="file" name="documento" class="form-control-file" accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.txt">
                                                        <small class="form-text text-muted">Máximo 10MB</small>
                                                    </div>
                                                    <div class="form-group col-md-4">
                                                        <label>Descripción</label>
                                                        <input type="text" name="descripcion_documento" class="form-control" placeholder="Breve descripción">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Interacciones y Seguimiento -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <hr class="my-4">
                                                <h5 class="text-primary mb-3"><i class="fas fa-chart-line"></i> Información de Seguimiento</h5>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="resumen" class="font-weight-bold text-primary">Resumen</label>
                                                            <textarea name="resumen" id="resumen" class="form-control" rows="3" placeholder="Resumen de la situación actual de la oportunidad..."><?= htmlentities($oportunidad['resumen'] ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="recomendacion" class="font-weight-bold text-primary">Recomendación</label>
                                                            <textarea name="recomendacion" id="recomendacion" class="form-control" rows="3" placeholder="Recomendaciones para el seguimiento..."><?= htmlentities($oportunidad['recomendacion'] ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="fecha_proximo_contacto" class="font-weight-bold text-primary">Próximo Contacto</label>
                                                            <input type="date" name="fecha_proximo_contacto" id="fecha_proximo_contacto" class="form-control" value="<?= htmlentities($oportunidad['fecha_proximo_contacto'] ?? '') ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="estado_seguimiento" class="font-weight-bold text-primary">Estado de seguimiento</label>
                                                            <select name="estado_seguimiento" id="estado_seguimiento" class="form-control">
                                                                <?php foreach (['Activa','En pausa','Histórica'] as $estadoSeg): ?>
                                                                    <option value="<?= $estadoSeg ?>" <?= ($oportunidad['estado_seguimiento'] ?? 'Activa') === $estadoSeg ? 'selected' : '' ?>><?= $estadoSeg ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Botones -->
                                        <div class="row mt-4">
                                            <div class="col-md-12">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Actualizar Oportunidad
                                                </button>
                                                <a href="<?= OportunidadRoutes::dashboard() ?>" class="btn btn-secondary">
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
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php include 'components/modals.php'; ?>

    <!-- Modal: enviar documento por correo (CRM) -->
    <div class="modal fade" id="modalEnviarDocumentoEmail" tabindex="-1" role="dialog" aria-labelledby="modalEnviarDocumentoEmailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalEnviarDocumentoEmailLabel"><i class="fas fa-envelope text-success"></i> Enviar documento por correo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">El correo sale desde la cuenta corporativa de la aplicación. Se registra en el historial de esta oportunidad.</p>
                    <div class="form-group">
                        <label for="env_doc_para">Para <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="env_doc_para" required placeholder="contacto2@example.invalid">
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cc">Con copia (CC)</label>
                        <input type="text" class="form-control" id="env_doc_cc" placeholder="correo1@ejemplo.com, correo2@ejemplo.com">
                        <small class="form-text text-muted">Se completan con los correos de los contactos del cliente o prospecto (editable).</small>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_asunto">Asunto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="env_doc_asunto" required>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cuerpo">Mensaje</label>
                        <textarea class="form-control" id="env_doc_cuerpo" rows="5" placeholder="Texto que verá el destinatario (adicional al pie de referencia CRM)."></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="env_doc_adjuntar" checked>
                        <label class="form-check-label" for="env_doc_adjuntar">Adjuntar archivo del CRM al correo</label>
                    </div>
                    <div class="small text-muted" id="env_doc_nombre_archivo"></div>
                    <input type="hidden" id="env_doc_documento_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="env_doc_btn_enviar"><i class="fas fa-paper-plane"></i> Enviar</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/scripts.php'; ?>
    <?php include 'components/contactos_formulario_scripts.php'; ?>

    <script src="assets/js/oportunidades-editar-moneda.js"></script>

    <script type="application/json" id="oportunidades-editar-config"><?= json_encode([
        'oportunidadId' => (int)$oportunidad_id,
        'titulo' => $oportunidad['titulo'] ?? '',
        'emailSugerido' => $email_sugerido ?? '',
        'ccSugerido' => $cc_sugerido_contactos ?? '',
        'documentos' => array_reduce($documentos ?? [], function ($acc, $d) {
            $acc[(string)(int)$d['id']] = $d['nombre_original'] ?? '';
            return $acc;
        }, []),
    ], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
    <script src="assets/js/oportunidades-editar.js"></script>
</body>
</html> 
