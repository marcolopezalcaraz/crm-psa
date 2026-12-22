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
                    <h1 class="h3 mb-0 text-gray-800">Contratos</h1>
                    <a href="<?= ContratoRoutes::nuevo() ?>" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Contrato</a>
                </div>
                <!-- Cards de resumen estilo dashboard principal -->
                <div class="row">
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-russell-blue shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-russell-blue text-uppercase mb-1">Total Contratos</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-file-contract fa-2x text-russell-blue"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-russell-aqua shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-russell-aqua text-uppercase mb-1">Vigentes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $vigentes ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-russell-aqua"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Finalizados</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $finalizados ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-tasks fa-2x text-success"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-warning shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Vencidos</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $vencidos ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-warning"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Contratos en Guaraníes</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pyg ?></div>
                            <div class="text-xs text-gray-600">₲<?= number_format($valor_total_pyg, 0, ',', '.') ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-primary"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xl-2 col-md-4 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">
                          <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Contratos en Dólares</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_usd ?></div>
                            <div class="text-xs text-gray-600">$<?= number_format($valor_total_usd, 0, ',', '.') ?></div>
                          </div>
                          <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-success"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Filtros -->
                <form class="mb-4" method="get">
                    <div class="form-row">
                        <div class="col-md-2">
                            <label class="form-label text-xs font-weight-bold text-gray-600">Cliente</label>
                            <select name="cliente" class="form-control">
                                <option value="">Todos los clientes</option>
                                <?php foreach ($clientes as $cli): ?>
                                    <option value="<?= $cli['id'] ?>" <?= ($filtros['cliente'] ?? '') == $cli['id'] ? 'selected' : '' ?>><?= htmlentities($cli['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs font-weight-bold text-gray-600">Responsable</label>
                            <select name="responsable" class="form-control">
                                <option value="">Todos los responsables</option>
                                <?php foreach ($responsables as $resp): ?>
                                    <option value="<?= $resp['id'] ?>" <?= ($filtros['responsable'] ?? '') == $resp['id'] ? 'selected' : '' ?>><?= htmlentities($resp['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs font-weight-bold text-gray-600">Estado</label>
                            <select name="estado" class="form-control">
                                <option value="">Todos los estados</option>
                                <?php foreach ($estados as $estado): ?>
                                    <option value="<?= $estado ?>" <?= ($filtros['estado'] ?? '') == $estado ? 'selected' : '' ?>><?= ucfirst($estado) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs font-weight-bold text-gray-600">Moneda</label>
                            <select name="moneda" class="form-control">
                                <option value="">Todas las monedas</option>
                                <?php foreach ($monedas as $codigo => $nombre): ?>
                                    <option value="<?= $codigo ?>" <?= ($filtros['moneda'] ?? '') == $codigo ? 'selected' : '' ?>><?= $nombre ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-xs font-weight-bold text-gray-600">Ejercicio</label>
                            <select name="ejercicio" class="form-control">
                                <option value="">Todos los ejercicios</option>
                                <?php foreach ($ejercicios as $ejercicio): ?>
                                    <option value="<?= $ejercicio['ejercicio'] ?>" <?= ($filtros['ejercicio'] ?? '') == $ejercicio['ejercicio'] ? 'selected' : '' ?>>
                                        <?= $ejercicio['ejercicio'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <!-- Espacio adicional para mantener el layout -->
                        </div>
                    </div>
                    <div class="form-row mt-2">
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-search"></i> Filtrar</button>
                        </div>
                        <div class="col-md-2">
                            <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-outline-secondary btn-block"><i class="fas fa-times"></i> Limpiar</a>
                        </div>
                        <div class="col-md-8">
                            <?php if (!empty($filtros)): ?>
                                <div class="alert alert-info mb-0 py-2">
                                    <small>
                                        <i class="fas fa-filter"></i> Filtros activos: 
                                        <?php 
                                        $filtros_activos = [];
                                        if (!empty($filtros['cliente'])) {
                                            $cliente_nombre = '';
                                            foreach ($clientes as $item) if ((int)$item['id'] === (int)$filtros['cliente']) { $cliente_nombre = $item['nombre']; break; }
                                            $filtros_activos[] = "Cliente: $cliente_nombre";
                                        }
                                        if (!empty($filtros['responsable'])) {
                                            $resp_nombre = '';
                                            foreach ($responsables as $item) if ((int)$item['id'] === (int)$filtros['responsable']) { $resp_nombre = $item['name']; break; }
                                            $filtros_activos[] = "Responsable: $resp_nombre";
                                        }
                                        if (!empty($filtros['estado'])) {
                                            $filtros_activos[] = "Estado: " . ucfirst($filtros['estado']);
                                        }
                                        if (!empty($filtros['moneda'])) {
                                            $filtros_activos[] = "Moneda: " . ($filtros['moneda'] == 'USD' ? 'Dólares' : 'Guaraníes');
                                        }
                                        if (!empty($filtros['ejercicio'])) {
                                            $filtros_activos[] = "Ejercicio: " . $filtros['ejercicio'];
                                        }
                                        echo implode(' | ', $filtros_activos);
                                        ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </form>

                <?php if ($mensaje === 'contrato_agregado'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Contrato creado exitosamente.
                    </div>
                <?php elseif ($mensaje === 'contrato_actualizado'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> Contrato actualizado exitosamente.
                    </div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Lista de Contratos</h6>
                        <div class="dropdown no-arrow">
                            <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in" aria-labelledby="dropdownMenuLink">
                                <div class="dropdown-header">Acciones:</div>
                                <a class="dropdown-item" href="#" onclick="exportarTabla()">
                                    <i class="fas fa-download fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Exportar Excel
                                </a>
                                <a class="dropdown-item" href="#" onclick="imprimirTabla()">
                                    <i class="fas fa-print fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Imprimir
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="contratosTable" class="table table-bordered table-hover">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Número Contrato</th>
                                        <th>Cliente</th>
                                        <th>Ejercicio</th>
                                        <th>Moneda</th>
                                        <th>Valor</th>
                                        <th>Horas</th>
                                        <th>Responsable</th>
                                        <th>Estado</th>
                                        <th>Prioridad</th>
                                        <th>Inicio</th>
                                        <th>Fin Estimada</th>
                                        <th>Días Restantes</th>
                                        <th>Renovación</th>
                                        <th>Contrato</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($contratos as $contrato): ?>
                                    <tr>
                                        <td>
                                            <strong><?= htmlentities($contrato['numero_contrato']) ?></strong>
                                        </td>
                                        <td><?= htmlentities($contrato['nombre_cliente']) ?></td>
                                        <td><?= $contrato['ejercicio'] ?></td>
                                        <td>
                                            <?php if ($contrato['moneda'] === 'USD'): ?>
                                                <span class="badge badge-success">$</span>
                                            <?php else: ?>
                                                <span class="badge badge-primary">₲</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($contrato['moneda'] === 'USD'): ?>
                                                $<?= number_format($contrato['valor_contratado'], 0, ',', '.') ?>
                                            <?php else: ?>
                                                ₲<?= number_format($contrato['valor_contratado'], 0, ',', '.') ?>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($contrato['horas_estimadas']): ?>
                                                <?= $contrato['horas_estimadas'] ?>h
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlentities($contrato['nombre_responsable']) ?></td>
                                        <td>
                                            <?php
                                            $estado_class = '';
                                            switch ($contrato['estado']) {
                                                case 'vigente': $estado_class = 'badge-success'; break;
                                                case 'finalizado': $estado_class = 'badge-primary'; break;
                                                case 'vencido': $estado_class = 'badge-danger'; break;
                                                case 'cancelado': $estado_class = 'badge-dark'; break;
                                                case 'borrador': $estado_class = 'badge-secondary'; break;
                                                default: $estado_class = 'badge-secondary';
                                            }
                                            ?>
                                            <span class="badge <?= $estado_class ?>"><?= ucfirst($contrato['estado']) ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $prioridad_class = '';
                                            switch ($contrato['prioridad']) {
                                                case 'Alta': $prioridad_class = 'badge-danger'; break;
                                                case 'Media': $prioridad_class = 'badge-warning'; break;
                                                case 'Baja': $prioridad_class = 'badge-success'; break;
                                                case 'Crítica': $prioridad_class = 'badge-dark'; break;
                                                default: $prioridad_class = 'badge-secondary';
                                            }
                                            ?>
                                            <span class="badge <?= $prioridad_class ?>"><?= $contrato['prioridad'] ?? 'Media' ?></span>
                                        </td>
                                        <td><?= $contrato['fecha_inicio'] ? date('d/m/Y', strtotime($contrato['fecha_inicio'])) : '-' ?></td>
                                        <td><?= $contrato['fecha_fin_estimada'] ? date('d/m/Y', strtotime($contrato['fecha_fin_estimada'])) : '-' ?></td>
                                        <td data-order="<?= $contrato['fecha_fin_estimada'] ? (int) $contrato['dias_restantes'] : 999999 ?>">
                                            <?php if ($contrato['fecha_fin_estimada']): ?>
                                                <?php
                                                $dias = (int) $contrato['dias_restantes'];
                                                if ($dias < 0): ?>
                                                    <span class="badge badge-danger">
                                                        <i class="fas fa-exclamation-triangle"></i> Vencido (<?= abs($dias) ?> d)
                                                    </span>
                                                <?php elseif ($dias <= 30): ?>
                                                    <span class="badge badge-warning">
                                                        <i class="fas fa-clock"></i> <?= $dias ?> d
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge badge-success"><?= $dias ?> d</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-order="<?= !empty($contrato['fecha_renovacion']) ? strtotime($contrato['fecha_renovacion']) : 0 ?>">
                                            <?php if (!empty($contrato['renovacion_automatica'])): ?>
                                                <span class="badge badge-info">
                                                    <i class="fas fa-sync-alt"></i> Automática
                                                </span>
                                                <?php if ($contrato['fecha_renovacion']): ?>
                                                    <br><small class="text-muted"><?= date('d/m/Y', strtotime($contrato['fecha_renovacion'])) ?></small>
                                                    <?php
                                                    $dias_renov = (int) ((strtotime($contrato['fecha_renovacion']) - strtotime('today')) / 86400);
                                                    if ($dias_renov < 0): ?>
                                                        <br><small class="text-danger">Vencida hace <?= abs($dias_renov) ?> d</small>
                                                    <?php elseif ($dias_renov <= 30): ?>
                                                        <br><small class="text-warning">En <?= $dias_renov ?> d</small>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <br><small class="text-muted">Sin fecha</small>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="text-muted">Manual</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($contrato['archivo_pdf'])): ?>
                                                <a href="<?= ContratoRoutes::documento((int)$contrato['id']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-danger" title="Ver contrato PDF">
                                                    <i class="fas fa-file-pdf"></i> PDF
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="<?= ContratoRoutes::editar((int)$contrato['id']) ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= ContratoRoutes::detalle((int)$contrato['id']) ?>" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= ContratoRoutes::eliminar((int)$contrato['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de que quieres eliminar este contrato?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="assets/lib/datatables/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" type="text/css" href="assets/lib/datatables/css/buttons.bootstrap4.min.css">
    
    <!-- DataTables JS -->
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/dataTables.bootstrap4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/buttons.bootstrap4.min.js"></script>
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/buttons.html5.min.js"></script>
    <script type="text/javascript" charset="utf8" src="assets/lib/datatables/js/buttons.print.min.js"></script>
    
    <script id="contratosDashboardDatos" type="application/json"><?= json_encode(['fecha'=>date('Y-m-d')]) ?></script>
<script src="assets/js/contratos-dashboard.js"></script>
</body>
</html> 
