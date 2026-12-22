<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<link rel="stylesheet" href="assets/css/cotizador.css">
<body id="page-top">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid pb-4">
                <div class="mb-4">
                    <h1 class="h3 mb-1 text-gray-800"><i class="fas fa-calculator text-primary"></i> Cotizador de Servicios</h1>
                    <p class="text-muted mb-0">Costeo y precio sugerido por contrato · horas por cargo · margen por área</p>
                </div>

                <?php if (!$schema_disponible): ?>
                <div class="alert alert-warning"><strong>Migración pendiente.</strong> Ejecute <code>sql/cotizador.sql</code> para habilitar el guardado histórico.</div>
                <?php endif; ?>
                <?php if ($mensaje === 'guardada'): ?><div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> Cotización guardada en el histórico.<button type="button" class="close" data-dismiss="alert"><span>&times;</span></button></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="post" id="cotizadorForm">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">

                    <div class="card shadow mb-4">
                        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">1. Datos de la cotización</h6></div>
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group col-lg-4">
                                    <label for="cotCliente">Cliente o cliente potencial *</label>
                                    <div class="input-group">
                                        <input type="hidden" name="cliente" id="cotCliente" value="<?= htmlspecialchars((string) ($_POST['cliente'] ?? '')) ?>">
                                        <input type="hidden" name="cliente_tipo" id="cotClienteTipo" value="<?= htmlspecialchars((string) ($_POST['cliente_tipo'] ?? 'cliente')) ?>">
                                        <input type="text" class="form-control" id="cotClienteSeleccionado" value="<?= htmlspecialchars((string) ($_POST['cliente'] ?? '')) ?>" placeholder="Busque un cliente o cliente potencial" readonly>
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-primary" data-toggle="modal" data-target="#cotizadorClienteBuscadorModal" title="Buscar cliente" aria-label="Buscar cliente">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-lg-4">
                                    <label>Responsable</label>
                                    <select class="form-control" name="responsable">
                                        <option value="">— Sin responsable —</option>
                                        <?php $responsableSeleccionado = (string) ($_POST['responsable'] ?? $user_name); ?>
                                        <?php foreach ($responsables as $responsable): ?>
                                        <option value="<?= htmlspecialchars($responsable['name']) ?>" <?= $responsableSeleccionado === (string) $responsable['name'] ? 'selected' : '' ?>><?= htmlspecialchars($responsable['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group col-md-2"><label>Área *</label><select class="form-control" name="area" id="cotArea" required></select></div>
                                <div class="form-group col-md-2"><label>Tipo de servicio *</label><select class="form-control" name="servicio" id="cotServicio" required></select></div>
                            </div>
                            <div class="form-row align-items-end" id="opcionesCotizacionEstandar">
                                <div class="form-group col-lg-4">
                                    <label class="d-block">Lugar de trabajo</label>
                                    <div class="custom-control custom-radio custom-control-inline"><input type="radio" id="lugarCapital" name="lugar" value="Capital" class="custom-control-input" checked><label class="custom-control-label" for="lugarCapital">Capital</label></div>
                                    <div class="custom-control custom-radio custom-control-inline"><input type="radio" id="lugarInterior" name="lugar" value="Interior" class="custom-control-input"><label class="custom-control-label" for="lugarInterior">Interior</label></div>
                                </div>
                                <div class="form-group col-lg-4">
                                    <label class="d-block">¿Tiene comisión / honorario variable?</label>
                                    <div class="custom-control custom-radio custom-control-inline"><input type="radio" id="comisionNo" name="tiene_comision" value="no" class="custom-control-input" checked><label class="custom-control-label" for="comisionNo">No</label></div>
                                    <div class="custom-control custom-radio custom-control-inline"><input type="radio" id="comisionSi" name="tiene_comision" value="si" class="custom-control-input"><label class="custom-control-label" for="comisionSi">Sí</label></div>
                                </div>
                                <div class="form-group col-lg-4 mb-3"><span class="badge badge-info p-2" id="modoServicio">TOTAL POR PROYECTO</span></div>
                            </div>
                            <div class="form-row d-none" id="gastosInterior">
                                <div class="form-group col-md-4"><label>Viático (Gs.)</label><input type="number" min="0" step="1" class="form-control recalcular" name="viatico" value="0"></div>
                                <div class="form-group col-md-4"><label>Hospedaje (Gs.)</label><input type="number" min="0" step="1" class="form-control recalcular" name="hospedaje" value="0"></div>
                                <div class="form-group col-md-4"><label>Combustible / traslado (Gs.)</label><input type="number" min="0" step="1" class="form-control recalcular" name="combustible" value="0"></div>
                            </div>
                            <div class="form-row d-none" id="datosComision">
                                <div class="form-group col-md-4"><label>Modo de comisión</label><select class="form-control recalcular" name="comision_modo"><option value="pct">Porcentaje sobre precio con IVA</option><option value="monto">Monto fijo</option></select></div>
                                <div class="form-group col-md-4"><label>Porcentaje</label><input type="number" min="0" step="0.01" class="form-control recalcular" name="comision_porcentaje" value="10"></div>
                                <div class="form-group col-md-4"><label>Monto fijo (Gs.)</label><input type="number" min="0" step="1" class="form-control recalcular" name="comision_monto" value="0"></div>
                            </div>
                        </div>
                    </div>

                    <div id="cotizadorEstandar">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">2. Horas por cargo — <span id="tituloModo">TOTAL POR PROYECTO</span></h6></div>
                            <div class="card-body table-responsive">
                                <table class="table table-bordered mb-2" id="tablaHoras">
                                    <thead class="thead-light"><tr><th>Cargo</th><th style="width:150px">Horas</th><th>Días Est.</th><th>Precio hora venta (Gs.)</th><th>Precio total por cargo (Gs.)</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($catalogo['cargos'] as $cargo): ?>
                                    <tr data-cargo="<?= htmlspecialchars($cargo) ?>"><td><strong><?= htmlspecialchars($cargo) ?></strong></td><td><input type="number" min="0" step="0.25" class="form-control form-control-sm horas-estandar" name="horas[<?= htmlspecialchars($cargo) ?>]" value="0"></td><td class="dias text-right">0</td><td class="precio-hora text-right">Gs. 0</td><td class="precio-cargo text-right font-weight-bold">Gs. 0</td></tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                    <tfoot><tr class="font-weight-bold"><td>TOTAL</td><td id="totalHoras">0</td><td id="totalDias">0</td><td></td><td id="totalPrecio">Gs. 0</td></tr></tfoot>
                                </table>
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-toggle="collapse" data-target="#detalleCostos"><i class="fas fa-lock mr-1"></i> Mostrar detalle de costos (uso interno)</button>
                                <div class="collapse mt-3" id="detalleCostos"><div class="table-responsive"><table class="table table-sm table-bordered"><thead><tr><th>Cargo</th><th>Costo hora (ref.)</th><th>Costo total MO (ref.)</th></tr></thead><tbody id="tablaCostosBody"></tbody></table></div></div>
                            </div>
                        </div>

                        <div class="card shadow mb-4">
                            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">3. Precio sugerido</h6></div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-4 mb-3"><div class="border rounded p-3 h-100"><div class="text-xs text-uppercase text-muted">Precio sugerido por horas (sin gastos de interior)</div><div class="h4 font-weight-bold text-primary mb-0" id="precioHoras">Gs. 0</div></div></div>
                                    <div class="col-lg-4 mb-3"><div class="border rounded p-3 h-100"><div class="text-xs text-uppercase text-muted">Precio sugerido con IVA incluido</div><div class="h4 font-weight-bold text-info mb-0" id="precioSugeridoIva">Gs. 0</div></div></div>
                                    <div class="col-lg-4 mb-3"><div class="border rounded p-3 h-100"><label class="text-xs text-uppercase text-muted">Precio final a cotizar — con IVA</label><input type="number" min="0" step="1" class="form-control form-control-lg font-weight-bold" name="precio_final_con_iva" id="precioFinalConIva"></div></div>
                                </div>
                                <div class="row text-center">
                                    <div class="col-md-3"><small class="text-muted">Precio final sin IVA</small><div class="font-weight-bold" id="precioSinIva">Gs. 0</div></div>
                                    <div class="col-md-3"><small class="text-muted">IVA 10%</small><div class="font-weight-bold" id="montoIva">Gs. 0</div></div>
                                    <div class="col-md-3"><small class="text-muted">Comisión adicional</small><div class="font-weight-bold" id="montoComision">Gs. 0</div></div>
                                    <div class="col-md-3"><small class="text-muted">Total con comisión</small><div class="font-weight-bold" id="totalConComision">Gs. 0</div></div>
                                </div>
                                <div class="alert mt-3 mb-0" id="estadoRentabilidad"></div>
                            </div>
                        </div>

                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">4. Desglose del fee (sobre el precio final sin IVA)</h6></div><div class="card-body table-responsive"><table class="table table-bordered"><thead class="thead-light"><tr><th>Componente</th><th>% s/Fee</th><th>Monto (Gs.)</th></tr></thead><tbody id="desgloseEstandar"></tbody><tfoot><tr class="font-weight-bold"><td>TOTAL</td><td>100%</td><td id="desgloseTotal">Gs. 0</td></tr></tfoot></table></div></div>
                    </div>

                    <div id="cotizadorRecupero" class="d-none">
                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">2. Datos del ejercicio</h6></div><div class="card-body"><div class="form-row"><div class="form-group col-md-2"><label>Ejercicio fiscal (año)</label><input type="number" class="form-control rf-input" name="ejercicio" value="<?= date('Y') ?>"></div><div class="form-group col-md-3"><label>Monto estimado a recuperar (Gs.)</label><input type="number" min="0" class="form-control rf-input" name="monto_recuperar" value="0"></div><div class="form-group col-md-2"><label>Cantidad de comprobantes</label><input type="number" min="0" class="form-control rf-input" name="documentos" value="0"></div><div class="form-group col-md-2"><label>Documentos por día (Junior)</label><input type="number" min="1" class="form-control rf-input" name="productividad" value="100"></div><div class="form-group col-md-2"><label>Días adicionales</label><input type="number" min="0" class="form-control rf-input" name="dias_adicionales" value="4"></div><div class="form-group col-md-1"><label>Días Jr.</label><input class="form-control" id="rfDiasJunior" readonly></div></div><small class="text-muted">Días Junior = comprobantes ÷ documentos por día (redondeado hacia arriba) + días adicionales. Horas Junior = días × 8 horas.</small></div></div>

                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">3. Horas por cargo y costo</h6></div><div class="card-body table-responsive"><table class="table table-bordered" id="tablaRecupero"><thead class="thead-light"><tr><th>Cargo</th><th>Horas</th><th>Costo hora (ref.)</th><th>Costo total (Gs.)</th></tr></thead><tbody><?php foreach ($catalogo['cargos'] as $cargo): ?><tr data-cargo="<?= htmlspecialchars($cargo) ?>"><td><strong><?= htmlspecialchars($cargo) ?></strong></td><td><input type="number" min="0" step="0.25" class="form-control form-control-sm horas-recupero" name="horas[<?= htmlspecialchars($cargo) ?>]" value="0" <?= $cargo === 'Junior' ? 'readonly title="Calculado por comprobantes"' : '' ?>></td><td class="rf-costo-hora text-right">Gs. 0</td><td class="rf-costo-total text-right">Gs. 0</td></tr><?php endforeach; ?></tbody><tfoot><tr class="font-weight-bold"><td>TOTAL</td><td id="rfTotalHoras">0</td><td></td><td id="rfCostoTotal">Gs. 0</td></tr></tfoot></table></div></div>

                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">4. Honorarios (sin IVA)</h6></div><div class="card-body"><div class="form-row"><div class="form-group col-md-4"><label>Entrega inicial — a la aceptación (Gs.)</label><input type="number" min="0" class="form-control rf-input" name="entrega_inicial" value="0"></div><div class="form-group col-md-4"><label>Entrega final — al presentar el DIR (Gs.)</label><input type="number" min="0" class="form-control rf-input" name="entrega_final" value="0"></div><div class="form-group col-md-4"><label>% honorario de éxito s/ lo recuperado</label><input type="number" min="0" step="0.01" class="form-control rf-input" name="porcentaje_exito" value="0"></div></div><div class="form-row"><div class="form-group col-md-3"><label>Participación asociados</label><select class="form-control rf-input" name="asociados_modo"><option value="no">No aplica</option><option value="pct">% s/ honorario</option><option value="monto">Monto fijo (Gs.)</option></select></div><div class="form-group col-md-3"><label>Valor asociados</label><input type="number" min="0" step="0.01" class="form-control rf-input" name="asociados_valor" value="0" disabled></div><div class="form-group col-md-3"><label>Participación equipo</label><select class="form-control rf-input" name="equipo_modo"><option value="no">No aplica</option><option value="pct">% s/ remanente</option><option value="monto">Monto fijo (Gs.)</option></select></div><div class="form-group col-md-3"><label>Valor equipo</label><input type="number" min="0" step="0.01" class="form-control rf-input" name="equipo_valor" value="0" disabled></div></div><div class="alert alert-light border small">La participación de asociados se calcula sobre el honorario final sin IVA. La participación del equipo se calcula sobre el remanente luego de restar asociados.</div><div class="row"><div class="col-md"><small>Honorario fijo</small><div class="font-weight-bold" id="rfHonorarioFijo">Gs. 0</div></div><div class="col-md"><small>Honorario variable</small><div class="font-weight-bold" id="rfHonorarioVariable">Gs. 0</div></div><div class="col-md"><small>Total calculado</small><div class="font-weight-bold" id="rfHonorarioCalculado">Gs. 0</div></div><div class="col-md"><small>Mínimo sugerido</small><div class="font-weight-bold text-info" id="rfMinimo">Gs. 0</div></div><div class="col-md-3"><label>Total final sin IVA</label><input type="number" min="0" class="form-control rf-input" name="precio_final_sin_iva" id="rfPrecioFinal"></div></div><hr><div class="row text-center"><div class="col-md-4"><small>IVA 10%</small><div class="font-weight-bold" id="rfIva">Gs. 0</div></div><div class="col-md-4"><small>Total con IVA</small><div class="h5 font-weight-bold text-primary" id="rfConIva">Gs. 0</div></div><div class="col-md-4"><small>Margen neto</small><div class="h5 font-weight-bold" id="rfMargen">Gs. 0</div></div></div></div></div>

                        <div class="card shadow mb-4"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">5. Rentabilidad</h6></div><div class="card-body table-responsive"><table class="table table-bordered"><thead><tr><th>Componente</th><th>% s/Fee</th><th>Monto</th></tr></thead><tbody id="desgloseRecupero"></tbody></table><div class="alert mt-3 mb-0" id="estadoRecupero"></div></div></div>
                    </div>

                    <div class="text-right mb-4"><button type="submit" class="btn btn-success btn-lg" <?= !$schema_disponible ? 'disabled' : '' ?>><i class="fas fa-save mr-1"></i> Guardar cotización en histórico</button></div>
                </form>

                <div class="card shadow"><div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-history mr-1"></i> Histórico reciente</h6></div><div class="card-body table-responsive"><table class="table table-bordered table-sm"><thead><tr><th>Número</th><th>Fecha</th><th>Cliente</th><th>Área / Servicio</th><th>Total con IVA</th><th>Margen</th><th>Creado por</th><th>Acciones</th></tr></thead><tbody><?php if (!$recientes): ?><tr><td colspan="8" class="text-center text-muted">Todavía no hay cotizaciones guardadas.</td></tr><?php else: foreach ($recientes as $fila): ?><tr><td><?= htmlspecialchars($fila['numero']) ?></td><td><?= date('d/m/Y H:i', strtotime($fila['created_at'])) ?></td><td><?= htmlspecialchars($fila['cliente']) ?></td><td><?= htmlspecialchars($fila['area'] . ' / ' . $fila['servicio']) ?></td><td>Gs. <?= number_format((float) $fila['precio_final_con_iva'], 0, ',', '.') ?></td><td class="<?= (float) $fila['margen_porcentaje'] < 25 ? 'text-danger' : 'text-success' ?>"><?= number_format((float) $fila['margen_porcentaje'], 1, ',', '.') ?>%</td><td><?= htmlspecialchars($fila['creado_por_nombre']) ?></td><td class="text-nowrap"><button type="button" class="btn btn-info btn-sm btn-ver-cotizacion" data-id="<?= (int) $fila['id'] ?>" data-toggle="modal" data-target="#cotizacionDetalleModal" title="Ver detalle completo" aria-label="Ver detalle completo"><i class="fas fa-eye"></i></button> <button type="button" class="btn btn-danger btn-sm btn-exportar-cotizacion-pdf" data-id="<?= (int) $fila['id'] ?>" title="Exportar cotización a PDF" aria-label="Exportar cotización a PDF"><i class="fas fa-file-pdf"></i></button></td></tr><?php endforeach; endif; ?></tbody></table></div></div>
            </div>
        </div>
        <?php include 'components/footer.php'; ?>
    </div>
</div>

<div class="modal fade" id="cotizadorClienteBuscadorModal" tabindex="-1" role="dialog" aria-labelledby="cotizadorClienteBuscadorTitulo" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cotizadorClienteBuscadorTitulo"><i class="fas fa-search text-primary mr-1"></i> Buscar cliente o cliente potencial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <label for="cotClienteModalBusqueda" class="font-weight-bold text-primary">Razón social, nombre o RUC</label>
                <input type="text" class="form-control" id="cotClienteModalBusqueda" placeholder="Escriba al menos 2 letras" autocomplete="off">
                <small class="form-text text-muted mb-3">Seleccione una coincidencia para aplicarla a la cotización.</small>
                <div class="list-group cotizador-cliente-resultados" id="cotClienteModalResultados"></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button></div>
        </div>
    </div>
</div>

<div class="modal fade" id="cotizacionDetalleModal" tabindex="-1" role="dialog" aria-labelledby="cotizacionDetalleTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cotizacionDetalleTitulo"><i class="fas fa-file-invoice-dollar text-primary mr-2"></i>Detalle de cotización <span id="cotDetalleNumero"></span></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4"><small class="text-muted">Cliente</small><div class="font-weight-bold" id="cotDetalleCliente"></div></div>
                    <div class="col-md-4"><small class="text-muted">Responsable</small><div class="font-weight-bold" id="cotDetalleResponsable"></div></div>
                    <div class="col-md-4"><small class="text-muted">Fecha y creador</small><div class="font-weight-bold" id="cotDetalleCreacion"></div></div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-4"><small class="text-muted">Área / Servicio</small><div class="font-weight-bold" id="cotDetalleServicio"></div></div>
                    <div class="col-md-4"><small class="text-muted">Modalidad</small><div class="font-weight-bold" id="cotDetalleModo"></div></div>
                    <div class="col-md-4"><small class="text-muted">Lugar</small><div class="font-weight-bold" id="cotDetalleLugar"></div></div>
                </div>

                <div class="row mb-4">
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">Precio sugerido sin IVA</small><div class="font-weight-bold text-primary" id="cotDetalleSugerido"></div></div></div>
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">Precio final sin IVA</small><div class="font-weight-bold" id="cotDetalleSinIva"></div></div></div>
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">IVA</small><div class="font-weight-bold" id="cotDetalleIva"></div></div></div>
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">Total con IVA</small><div class="font-weight-bold text-info" id="cotDetalleConIva"></div></div></div>
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">Comisión</small><div class="font-weight-bold" id="cotDetalleComision"></div></div></div>
                    <div class="col-lg col-md-4 mb-2"><div class="border rounded p-2 h-100"><small class="text-muted">Margen neto</small><div class="font-weight-bold" id="cotDetalleMargen"></div></div></div>
                </div>

                <h6 class="font-weight-bold text-primary">Horas y costos por cargo</h6>
                <div class="table-responsive mb-4"><table class="table table-bordered table-sm"><thead class="thead-light"><tr><th>Cargo</th><th>Horas</th><th>Costo por hora</th><th>Costo total</th></tr></thead><tbody id="cotDetalleHoras"></tbody></table></div>

                <div class="row">
                    <div class="col-lg-7">
                        <h6 class="font-weight-bold text-primary">Desglose económico guardado</h6>
                        <div class="table-responsive"><table class="table table-bordered table-sm"><thead class="thead-light"><tr><th>Concepto</th><th>Monto</th></tr></thead><tbody id="cotDetalleCostos"></tbody></table></div>
                    </div>
                    <div class="col-lg-5 d-none" id="cotDetalleEspecialContenedor">
                        <h6 class="font-weight-bold text-primary">Datos especiales del servicio</h6>
                        <div class="table-responsive"><table class="table table-bordered table-sm"><tbody id="cotDetalleEspecial"></tbody></table></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button></div>
        </div>
    </div>
</div>
<script type="application/json" id="cotizadorCatalogo"><?= json_encode($catalogo, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
<script type="application/json" id="cotizadorHistorico"><?= json_encode($recientes, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
<?php include 'components/scripts.php'; ?>
<script src="assets/lib/pdfmake/pdfmake.min.js"></script>
<script src="assets/lib/pdfmake/vfs_fonts.js"></script>
<script src="assets/js/cotizador.js"></script>
</body>
</html>
