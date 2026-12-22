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
                    <h1 class="h3 mb-0 text-gray-800">Detalle del Contrato</h1>
                    <div>
                        <a href="<?= ContratoRoutes::editar((int)$contrato['id']) ?>" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="<?= ContratoRoutes::dashboard() ?>" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Volver
                        </a>
                    </div>
                </div>

                <!-- Información Principal -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Información del Contrato</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h5 class="text-primary">Contrato N° <?= htmlentities($contrato['numero_contrato']) ?></h5>
                                        <p class="text-muted mb-2">
                                            <strong>Ejercicio:</strong> <?= $contrato['ejercicio'] ?>
                                        </p>
                                        <p class="text-muted"><?= htmlentities($contrato['descripcion'] ?? 'Sin descripción') ?></p>
                                        
                                        <hr class="my-3">
                                        
                                        <h6 class="text-primary">Cliente</h6>
                                        <p class="mb-1"><strong>Nombre:</strong> <?= htmlentities($contrato['cliente_nombre']) ?></p>
                                        <p class="mb-1"><strong>RUC:</strong> <?= htmlentities($contrato['cliente_ruc']) ?></p>
                                        <p class="mb-1"><strong>Email:</strong> <?= htmlentities($contrato['cliente_email'] ?? 'No disponible') ?></p>
                                        <p class="mb-1"><strong>Teléfono:</strong> <?= htmlentities($contrato['cliente_telefono'] ?? 'No disponible') ?></p>
                                        
                                        <?php if ($contrato['oportunidad_titulo']): ?>
                                        <hr class="my-3">
                                        <p class="mb-1"><strong>Oportunidad Originaria:</strong></p>
                                        <p class="text-muted"><?= htmlentities($contrato['oportunidad_titulo']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <?php if ($contrato['moneda'] === 'USD'): ?>
                                            <h4 class="text-success">$<?= number_format($contrato['valor_contratado'], 0, ',', '.') ?></h4>
                                            <p class="text-muted">Valor Contratado (USD)</p>
                                            <?php if ($valor_equivalente): ?>
                                                <h5 class="text-info">₲<?= number_format($valor_equivalente, 0, ',', '.') ?></h5>
                                                <p class="text-muted">Valor Equivalente (₲)</p>
                                                <small class="text-muted">TC: ₲<?= number_format($contrato['tipo_cambio'], 0, ',', '.') ?>/USD</small>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <h4 class="text-success">₲<?= number_format($contrato['valor_contratado'], 0, ',', '.') ?></h4>
                                            <p class="text-muted">Valor Contratado (₲)</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>Servicios:</strong><br>
                                        <?php if (!empty($servicios_contrato)): ?>
                                            <?php 
                                            $categorias = array_unique(array_column($servicios_contrato, 'categoria_nombre'));
                                            foreach ($categorias as $categoria): 
                                            ?>
                                                <span class="badge badge-primary mb-1"><?= htmlentities($categoria) ?></span><br>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No asignados</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Estado:</strong><br>
                                        <?php
                                        $estado_class = '';
                                        switch ($contrato['estado']) {
                                            case 'vigente': $estado_class = 'badge-success'; break;
                                            case 'finalizado': $estado_class = 'badge-primary'; break;
                                            case 'borrador': $estado_class = 'badge-secondary'; break;
                                            case 'vencido': $estado_class = 'badge-danger'; break;
                                            case 'cancelado': $estado_class = 'badge-dark'; break;
                                            default: $estado_class = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="badge <?= $estado_class ?>"><?= ucfirst($contrato['estado'] ?? 'borrador') ?></span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Prioridad:</strong><br>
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
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Horas Estimadas:</strong><br>
                                        <span class="h5"><?= $contrato['horas_estimadas'] ?? '0' ?>h</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-4">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Fechas</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Inicio:</strong><br>
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                    <?= $contrato['fecha_inicio'] ? date('d/m/Y', strtotime($contrato['fecha_inicio'])) : 'No definida' ?>
                                </div>
                                
                                <div class="mb-3">
                                    <strong>Fin Estimada:</strong><br>
                                    <i class="fas fa-calendar-check text-warning"></i>
                                    <?= $contrato['fecha_fin_estimada'] ? date('d/m/Y', strtotime($contrato['fecha_fin_estimada'])) : 'No definida' ?>
                                </div>
                                
                                <?php if ($contrato['fecha_fin_real']): ?>
                                <div class="mb-3">
                                    <strong>Fin Real:</strong><br>
                                    <i class="fas fa-flag-checkered text-success"></i>
                                    <?= date('d/m/Y', strtotime($contrato['fecha_fin_real'])) ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($dias_restantes !== null): ?>
                                <div class="mb-3">
                                    <strong>Días Restantes:</strong><br>
                                    <?php if ($dias_restantes < 0): ?>
                                        <span class="text-danger">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Vencido hace <?= abs($dias_restantes) ?> días
                                        </span>
                                    <?php elseif ($dias_restantes <= 30): ?>
                                        <span class="text-warning">
                                            <i class="fas fa-clock"></i>
                                            <?= $dias_restantes ?> días restantes
                                        </span>
                                    <?php else: ?>
                                        <span class="text-success">
                                            <i class="fas fa-calendar"></i>
                                            <?= $dias_restantes ?> días restantes
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                                
                                <?php if ($contrato['renovacion_automatica']): ?>
                                <div class="mb-3">
                                    <strong>Renovación:</strong><br>
                                    <i class="fas fa-sync-alt text-info"></i>
                                    Automática
                                    <?php if ($contrato['fecha_renovacion']): ?>
                                        <br><small>Próxima: <?= date('d/m/Y', strtotime($contrato['fecha_renovacion'])) ?></small>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Equipo Asignado</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <strong>Responsable Principal:</strong><br>
                                    <i class="fas fa-user text-primary"></i>
                                    <?= htmlentities($contrato['responsable_nombre']) ?>
                                    <br><small class="text-muted"><?= htmlentities($contrato['responsable_email']) ?></small>
                                </div>
                                
                                <?php if (!empty($equipo_asignado)): ?>
                                <hr>
                                <strong>Equipo Completo:</strong>
                                <ul class="list-unstyled">
                                    <?php foreach ($equipo_asignado as $miembro): ?>
                                    <li class="mb-2">
                                        <i class="fas fa-users text-info"></i>
                                        <?= htmlentities($miembro['name']) ?>
                                        <br><small class="text-muted"><?= htmlentities($miembro['email']) ?></small>
                                    </li>
                                    <?php endforeach; ?>
                                </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($modulo_asignaciones_activo): ?>
                <!-- Control de horas -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-clock"></i> Control de horas</h6>
                                <?php if ($auth->hasPermission('contratos_asignaciones.view') && $puede_gestionar_asignaciones): ?>
                                <a href="<?= ContratoRoutes::asignacionesContrato((int)$contrato_id) ?>" class="btn btn-sm btn-outline-primary">
                                    Ver asignaciones
                                </a>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-md-3">
                                        <strong>Presupuestadas:</strong><br>
                                        <span class="h5"><?= number_format($horas_presupuestadas_contrato, 1) ?> h</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Cargadas:</strong><br>
                                        <span class="h5 text-info"><?= number_format($horas_cargadas_contrato, 1) ?> h</span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong><?= $horas_presupuestadas_contrato > 0 && $horas_cargadas_contrato > $horas_presupuestadas_contrato ? 'Exceso:' : 'Disponibles:' ?></strong><br>
                                        <span class="h5 text-success">
                                            <span class="<?= $horas_presupuestadas_contrato > 0 && $horas_cargadas_contrato > $horas_presupuestadas_contrato ? 'text-danger font-weight-bold' : '' ?>"><?= $horas_presupuestadas_contrato > 0 ? number_format(abs($horas_presupuestadas_contrato - $horas_cargadas_contrato), 1) . ' h' : '—' ?></span>
                                        </span>
                                    </div>
                                    <div class="col-md-3">
                                        <strong>Asignaciones activas:</strong><br>
                                        <span class="h5"><?= $asignaciones_activas_count ?></span>
                                    </div>
                                </div>
                                <?php if ($porcentaje_horas_contrato !== null): ?>
                                <label class="small text-muted">Uso del presupuesto de horas</label>
                                <div class="progress mb-2" style="height:24px">
                                    <div class="progress-bar <?= contratos_asignaciones_bar_class($porcentaje_horas_contrato) ?>"
                                         style="width:<?= min(100, $porcentaje_horas_contrato) ?>%">
                                        <?= $porcentaje_horas_contrato ?>%
                                    </div>
                                </div>
                                <?php if ($porcentaje_horas_contrato >= 80): ?>
                                <div class="alert alert-warning mb-0 py-2">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Este contrato ha consumido el <?= $porcentaje_horas_contrato ?>% de las horas presupuestadas.
                                </div>
                                <?php endif; ?>
                                <?php else: ?>
                                <p class="text-muted mb-0">Este contrato no tiene horas presupuestadas definidas.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <?php if ($economia_disponible): ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-tag"></i> Horas por cargo profesional</h6>
                                <?php if ($auth->isAdmin()): ?>
                                <a href="<?= ContratoEconomicoRoutes::contrato((int) $contrato_id) ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-cog"></i> Configurar y ver rentabilidad</a>
                                <?php endif; ?>
                            </div>
                            <div class="card-body table-responsive">
                                <?php if (empty($resumen_economico_operativo['por_cargo'])): ?>
                                <p class="text-muted mb-0">Todavía no se definió el presupuesto de horas por cargo para este contrato.</p>
                                <?php else: ?>
                                <table class="table table-bordered table-sm mb-0">
                                    <thead><tr><th>Cargo</th><th>Presupuestadas</th><th>Reales</th><th>Disponible / exceso</th><th>Uso</th></tr></thead>
                                    <tbody>
                                    <?php foreach ($resumen_economico_operativo['por_cargo'] as $fila): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($fila['cargo_nombre']) ?></td>
                                        <td><?= number_format($fila['horas_presupuestadas'], 2, ',', '.') ?> h</td>
                                        <td><?= number_format($fila['horas_reales'], 2, ',', '.') ?> h</td>
                                        <td class="<?= $fila['disponibles'] < 0 ? 'text-danger font-weight-bold' : 'text-success' ?>"><?= number_format($fila['disponibles'], 2, ',', '.') ?> h</td>
                                        <td><?= $fila['uso'] !== null ? number_format($fila['uso'], 1, ',', '.') . '%' : '—' ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php if ($resumen_economico_operativo['horas_sin_cargo'] > 0): ?>
                                <div class="alert alert-warning mt-3 mb-0"><i class="fas fa-exclamation-triangle"></i> Hay <?= number_format($resumen_economico_operativo['horas_sin_cargo'], 2, ',', '.') ?> h sin cargo contractual definido.</div>
                                <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php elseif ($auth->isAdmin()): ?>
                <div class="alert alert-info"><i class="fas fa-info-circle"></i> El control económico está preparado, pero requiere ejecutar la migración <code>sql/control_economico_contratos.sql</code>.</div>
                <?php endif; ?>

                <!-- Documentos -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Documentos</h6>
                            </div>
                            <div class="card-body">
                                <?php if ($contrato['archivo_pdf']): ?>
                                    <a href="<?= ContratoRoutes::documento((int)$contrato['id']) ?>" target="_blank" rel="noopener" class="btn btn-outline-primary">
                                        <i class="fas fa-file-pdf"></i> Ver Contrato PDF
                                    </a>
                                <?php else: ?>
                                    <p class="text-muted">No hay documentos adjuntos</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notas -->
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Notas Adicionales</h6>
                            </div>
                            <div class="card-body">
                                <?php if ($contrato['notas']): ?>
                                    <p><?= nl2br(htmlentities($contrato['notas'])) ?></p>
                                <?php else: ?>
                                    <p class="text-muted">No hay notas adicionales</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php include 'components/footer.php'; ?>
        </div>
    </div>

    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
</body>
</html> 
