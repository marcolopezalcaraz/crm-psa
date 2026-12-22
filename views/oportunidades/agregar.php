<?php include 'components/head.php'; ?>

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
                        <h1 class="h3 mb-0 text-gray-800">Agregar Oportunidad</h1>
                        <a href="<?= OportunidadRoutes::dashboard() ?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver a Oportunidades
                        </a>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Información de la Oportunidad</h6>
                                </div>
                                <!-- Card Body -->
                                <div class="card-body">
                                    <?php if ($mensaje_error): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <?php if ($mensaje_exito): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>

                                    <form id="oportunidadForm" action="<?= OportunidadRoutes::nueva() ?>" method="POST" enctype="multipart/form-data">
                                        <!-- Información básica -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="titulo" class="font-weight-bold text-primary">Referencia del negocio *</label>
                                                    <input type="text" name="titulo" id="titulo" class="form-control" maxlength="120" required placeholder="Ej.: Oportunidad – nombre comercial">
                                                    <small class="form-text text-muted">Texto corto para verla en listas y tableros. Se sugiere al elegir cliente o prospecto; podés cambiarla cuando quieras.</small>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Tipo de Cliente *</label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="tipo_cliente" id="cliente_existente" value="cliente_existente" checked>
                                                        <label class="form-check-label" for="cliente_existente">
                                                            Cliente Existente
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="tipo_cliente" id="prospecto" value="prospecto">
                                                        <label class="form-check-label" for="prospecto">
                                                            Prospecto
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Cliente -->
                                        <hr class="my-4">
                                        <h5 class="text-primary mb-3"><i class="fas fa-user"></i> Cliente</h5>

                                        <!-- Cliente existente -->
                                        <div id="cliente_existente_section">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cliente_id" class="font-weight-bold text-primary">Cliente Existente</label>
                                                        <select name="cliente_id" id="cliente_id" class="form-control">
                                                            <option value="">Seleccione un cliente...</option>
                                                            <?php foreach ($clientes as $cliente): ?>
                                                                <option value="<?= $cliente['id'] ?>"><?= htmlentities($cliente['nombre']) ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Prospecto -->
                                        <div id="prospecto_section" style="display: none;">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cliente_potencial_id" class="font-weight-bold text-primary">Prospecto</label>
                                                        <select name="cliente_potencial_id" id="cliente_potencial_id" class="form-control">
                                                            <option value="">Seleccione un prospecto...</option>
                                                            <?php foreach ($prospectos as $prospecto): ?>
                                                                <option value="<?= $prospecto['id'] ?>" 
                                                                        data-estado="<?= htmlentities($prospecto['estado']) ?>"
                                                                        data-probabilidad="<?= htmlentities($prospecto['probabilidad_conversion']) ?>"
                                                                        data-prioridad="<?= htmlentities($prospecto['prioridad']) ?>"
                                                                        data-etapa-venta="<?= htmlentities($prospecto['etapa_venta']) ?>"
                                                                        data-responsable="<?= htmlentities($prospecto['responsable_id']) ?>"
                                                                        data-valor-estimado="<?= htmlentities($prospecto['valor_estimado']) ?>">
                                                                    <?= htmlentities($prospecto['nombre']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Servicios de Interés -->
                                        <div class="row mb-4">
                                            <div class="col-12">
                                                <h5 class="text-primary mb-3"><i class="fas fa-layer-group"></i> Servicios de Interés *</h5>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Selección de Servicios</label>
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
                                                                        <h6><i class="fas fa-info-circle"></i> Instrucciones:</h6>
                                                                        <ol>
                                                                            <li>Haga clic en "Agregar Categoría" para seleccionar una categoría de servicios</li>
                                                                            <li>Seleccione los servicios que desea incluir en la oportunidad</li>
                                                                            <li>Puede agregar múltiples categorías y servicios</li>
                                                                            <li>Los servicios seleccionados aparecerán en el panel derecho</li>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios Seleccionados</label>
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div id="serviciosSeleccionados">
                                                                <div class="alert alert-info">
                                                                    <i class="fas fa-info-circle"></i> No hay servicios seleccionados
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="descripcion" class="font-weight-bold text-primary">Descripción</label>
                                                    <textarea name="descripcion" id="descripcion" class="form-control" rows="4" placeholder="Descripción detallada de la oportunidad..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Campo hidden para servicios seleccionados -->
                                        <input type="hidden" name="servicios_seleccionados" id="servicios_seleccionados_hidden">



                                        <!-- Información de la oportunidad -->
                                        <hr class="my-4">
                                        <h5 class="text-primary mb-3"><i class="fas fa-chart-line"></i> Información de la Oportunidad</h5>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="etapa" class="font-weight-bold text-primary">Etapa *</label>
                                                    <select name="etapa" id="etapa" class="form-control" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Prospección">Prospección</option>
                                                        <option value="Calificación">Calificación</option>
                                                        <option value="Propuesta">Propuesta</option>
                                                        <option value="Negociación">Negociación</option>
                                                        <option value="Cerrado Ganado">Cerrado Ganado</option>
                                                        <option value="Cerrado Perdido">Cerrado Perdido</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fuente_oportunidad" class="font-weight-bold text-primary">Fuente de Oportunidad *</label>
                                                    <select name="fuente_oportunidad" id="fuente_oportunidad" class="form-control" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Cliente Existente" selected>Cliente Existente</option>
                                                        <option value="Prospecto">Prospecto</option>
                                                        <option value="Website">Website</option>
                                                        <option value="Otro">Otro</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="prioridad" class="font-weight-bold text-primary">Prioridad *</label>
                                                    <select name="prioridad" id="prioridad" class="form-control" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Baja">Baja</option>
                                                        <option value="Media">Media</option>
                                                        <option value="Alta">Alta</option>
                                                        <option value="Crítica">Crítica</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="probabilidad" class="font-weight-bold text-primary">Probabilidad (%)</label>
                                                    <input type="number" name="probabilidad" id="probabilidad" class="form-control" min="0" max="100" value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="responsable_id" class="font-weight-bold text-primary">Responsable</label>
                                                    <select name="responsable_id" id="responsable_id" class="form-control">
                                                        <option value="">Seleccione...</option>
                                                        <?php foreach ($usuarios as $usuario): ?>
                                                            <option value="<?= $usuario['id'] ?>"><?= htmlentities($usuario['name']) ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_cierre_estimada" class="font-weight-bold text-primary">Fecha de Cierre Estimada</label>
                                                    <input type="date" name="fecha_cierre_estimada" id="fecha_cierre_estimada" class="form-control">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="moneda" class="font-weight-bold text-primary">Moneda</label>
                                                    <select name="moneda" id="moneda" class="form-control">
                                                        <option value="PYG" selected>PYG (Guaraníes)</option>
                                                        <option value="USD">USD</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="valor_moneda_origen" class="font-weight-bold text-primary">Importe presupuestado</label>
                                                    <input type="text" name="valor_moneda_origen" id="valor_moneda_origen" class="form-control" placeholder="Ej: 1.500.000" pattern="[0-9.]*">
                                                    <small class="form-text text-muted">En la moneda seleccionada</small>
                                                </div>
                                            </div>
                                            <div class="col-md-3" id="wrap_tipo_cambio" style="display:none;">
                                                <div class="form-group">
                                                    <label for="tipo_cambio_usd_pyg" class="font-weight-bold text-primary">TC USD → PYG</label>
                                                    <input type="text" name="tipo_cambio_usd_pyg" id="tipo_cambio_usd_pyg" class="form-control" placeholder="6.350" value="6350">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label for="horas_presupuestadas" class="font-weight-bold text-primary">Horas Presupuestadas</label>
                                                    <input type="number" name="horas_presupuestadas" id="horas_presupuestadas" class="form-control" min="0" step="0.5" placeholder="Ej: 40.5">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_envio_propuesta" class="font-weight-bold text-primary">Fecha envío propuesta</label>
                                                    <input type="date" name="fecha_envio_propuesta" id="fecha_envio_propuesta" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_cierre_real" class="font-weight-bold text-primary">Fecha cierre real</label>
                                                    <input type="date" name="fecha_cierre_real" id="fecha_cierre_real" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="motivo_perdida" class="font-weight-bold text-primary">Motivo pérdida</label>
                                                    <input type="text" name="motivo_perdida" id="motivo_perdida" class="form-control" placeholder="Ej: Precio, timing…">
                                                </div>
                                            </div>
                                        </div>
                                        <input type="hidden" name="valor_propuesto" id="valor_propuesto" value="">

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="notas" class="font-weight-bold text-primary">Notas</label>
                                                    <textarea name="notas" id="notas" class="form-control" rows="4" placeholder="Notas adicionales sobre la oportunidad..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Contactos de la Oportunidad -->
                                        <hr class="my-4">
                                        <h5 class="text-primary mb-3"><i class="fas fa-users"></i> Contactos de la Oportunidad</h5>
                                        
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Contactos</label>
                                                    <p class="small text-muted mb-2">Se completan automáticamente al elegir cliente o prospecto. Podés editarlos o agregar más.</p>
                                                    <div id="contactos-container">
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
                                                    </div>
                                                    <button type="button" class="btn btn-success btn-sm" id="agregarContacto">
                                                        <i class="fas fa-plus"></i> Agregar otro contacto
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Documentos -->
                                        <hr class="my-4">
                                        <h5 class="text-primary mb-3"><i class="fas fa-file-alt"></i> Documentos Relacionados</h5>
                                        <p class="text-muted small">Adjuntar formularios de cotización, diagnóstico, propuestas y otros documentos.</p>
                                        
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="tipo_documento" class="font-weight-bold text-primary">Tipo de Documento</label>
                                                    <select name="tipo_documento" id="tipo_documento" class="form-control">
                                                        <option value="">Seleccione tipo</option>
                                                        <option value="cotizacion">Formulario de Cotización</option>
                                                        <option value="diagnostico">Formulario de Diagnóstico</option>
                                                        <option value="propuesta">Propuesta Comercial</option>
                                                        <option value="otro">Otro Documento</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="documento" class="font-weight-bold text-primary">Archivo</label>
                                                    <input type="file" class="form-control-file" name="documento" id="documento" 
                                                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.txt">
                                                    <small class="form-text text-muted">Máximo 10MB. Formatos: PDF, Word, Excel, imágenes, texto</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="descripcion_documento" class="font-weight-bold text-primary">Descripción del Documento</label>
                                                    <input type="text" class="form-control" name="descripcion_documento" id="descripcion_documento" 
                                                           placeholder="Breve descripción del documento">
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Interacciones y Seguimiento -->
                                        <div class="row">
                                            <div class="col-md-12">
                                                <hr class="my-4">
                                                <h5 class="text-primary mb-3"><i class="fas fa-chart-line"></i> Información de Seguimiento</h5>
                                                <p class="text-muted small">Información para el seguimiento y gestión de la oportunidad.</p>
                                                
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="resumen" class="font-weight-bold text-primary">Resumen</label>
                                                            <textarea name="resumen" id="resumen" class="form-control" rows="3" placeholder="Resumen de la situación actual de la oportunidad..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="recomendacion" class="font-weight-bold text-primary">Recomendación</label>
                                                            <textarea name="recomendacion" id="recomendacion" class="form-control" rows="3" placeholder="Recomendaciones para el seguimiento..."></textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="fecha_proximo_contacto" class="font-weight-bold text-primary">Próximo Contacto</label>
                                                            <input type="date" name="fecha_proximo_contacto" id="fecha_proximo_contacto" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label class="font-weight-bold text-primary">Nota</label>
                                                            <div class="form-control-plaintext text-muted">
                                                                <small>La etapa de la oportunidad se puede actualizar en la sección "Información de la Oportunidad"</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="fas fa-save"></i> Guardar Oportunidad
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

    <!-- Modal para seleccionar categorías -->
    <div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog" aria-labelledby="modalCategoriaLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalCategoriaLabel">Seleccionar Categoría</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="categoriaSelect">Categoría de Servicios:</label>
                        <select class="form-control" id="categoriaSelect">
                            <option value="">Seleccione una categoría...</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnAgregarCategoria">Agregar</button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'components/scripts.php'; ?>
    <?php include 'components/contactos_formulario_scripts.php'; ?>

    <script src="assets/js/oportunidades-agregar.js"></script>

</body>

</html> 
