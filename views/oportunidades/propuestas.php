<?php
function oportunidades_propuestas_celda_documento($doc_id,$nombre){
    $doc_id=(int)$doc_id;
    if($doc_id<1){echo '<span class="badge badge-secondary">Sin adjunto</span>';return;}
    $nombre=trim((string)$nombre)!==''?trim((string)$nombre):'Propuesta';
    $trunc=function_exists('mb_strlen')&&mb_strlen($nombre)>42?mb_substr($nombre,0,39).'…':(strlen($nombre)>42?substr($nombre,0,39).'…':$nombre);
    $url=OportunidadRoutes::documento($doc_id,true); ?>
    <a href="<?= htmlspecialchars($url,ENT_QUOTES,'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="text-primary" title="Ver propuesta: <?= htmlspecialchars($nombre,ENT_QUOTES,'UTF-8') ?>"><i class="fas fa-file-pdf mr-1"></i><?= htmlentities($trunc) ?></a>
<?php }
include 'components/head.php'; ?>

<link rel="stylesheet" href="assets/css/oportunidades-propuestas.css">

<body id="page-top">

    <div id="wrapper">

        <?php include 'components/sidebar-dynamic.php'; ?>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <?php include 'components/topbar-dynamic.php'; ?>

                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h1 class="h3 mb-0 text-gray-800">Propuestas</h1>
                            <p class="text-muted small mb-0">Oportunidades en etapa <strong>Propuesta</strong></p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center">
                            <a href="<?= OportunidadRoutes::propuestas($ver_historicas ? [] : ['historicas'=>1]) ?>" class="btn btn-sm btn-outline-info shadow-sm mr-2 mb-1">
                                <i class="fas fa-archive"></i> <?= $ver_historicas ? 'Ver activas' : 'Ver históricas' ?>
                            </a>
                            <a href="<?= OportunidadRoutes::dashboard() ?>" class="btn btn-sm btn-outline-secondary shadow-sm mr-2 mb-1">
                                <i class="fas fa-bullseye"></i> Todas las oportunidades
                            </a>
                            <a href="<?= OportunidadRoutes::nueva() ?>" class="btn btn-sm btn-primary shadow-sm mb-1 mr-2">
                                <i class="fas fa-plus fa-sm text-white-50"></i> Nueva oportunidad
                            </a>
                            <a href="<?= OportunidadRoutes::exportar() ?>" class="btn btn-sm btn-success shadow-sm mb-1" title="Descargar seguimiento en Excel (formato RBPY)">
                                <i class="fas fa-file-excel"></i> Exportar Excel
                            </a>
                        </div>
                    </div>

                    <?php if (isset($_GET['mensaje'])): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i>
                            <?php
                            $mensaje = $_GET['mensaje'];
                            if ($mensaje === 'oportunidad_actualizada') {
                                echo 'Oportunidad actualizada exitosamente.';
                            } elseif ($mensaje === 'cotizacion_actualizada') {
                                echo 'Cotización del dólar actualizada.';
                            } else {
                                echo htmlentities($mensaje);
                            }
                            ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($_GET['error']) ?>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-light border shadow-sm py-2 mb-4" role="status">
                        <span class="mr-3"><strong><?= $total_propuesta ?></strong> en seguimiento</span>
                        <span class="mr-3 text-muted">|</span>
                        <span class="mr-3"><strong><?= $en_etapa_propuesta ?></strong> en etapa Propuesta</span>
                        <span class="mr-3 text-muted">|</span>
                        <span class="mr-3"><strong><?= $por_vencer_7d ?></strong> vencen en 7 días</span>
                        <?php if (!empty($cotizacion_usd_dia['valor'])): ?>
                            <span class="mr-3 text-muted">|</span>
                            <span class="mr-3">USD del día <strong><?= number_format((float) $cotizacion_usd_dia['valor'], 0, ',', '.') ?></strong> Gs.</span>
                        <?php endif; ?>
                        <span class="mr-3 text-muted">|</span>
                        <span class="text-muted small">Resumen al <?= date('d/m/Y') ?></span>
                    </div>

                    <?php
                    $propuesta_kpi_card = static function (
                        string $border,
                        string $titleClass,
                        string $title,
                        string $value,
                        string $subtitle,
                        string $icon,
                        string $iconExtraClass = 'text-gray-300',
                        ?string $href = null
                    ): void {
                        echo '<div class="col-xl-3 col-lg-4 col-md-6 mb-4">';
                        $tagOpen = $href ? '<a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '" class="text-decoration-none d-block h-100">' : '';
                        $tagClose = $href ? '</a>' : '';
                        echo $tagOpen;
                        ?>
                        <div class="card <?= $border ?> shadow h-100 py-2">
                            <div class="card-body">
                                <div class="row no-gutters align-items-center">
                                    <div class="col mr-2">
                                        <div class="text-xs font-weight-bold <?= $titleClass ?> text-uppercase mb-1"><?= htmlentities($title) ?></div>
                                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $value ?></div>
                                        <?php if ($subtitle !== ''): ?>
                                            <div class="text-xs text-muted mt-1"><?= htmlentities($subtitle) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-auto"><i class="fas <?= $icon ?> fa-2x <?= $iconExtraClass ?>" aria-hidden="true"></i></div>
                                </div>
                            </div>
                        </div>
                        <?php
                        echo $tagClose;
                        echo '</div>';
                    };
                    ?>

                    <div class="row">
                        <?php
                        $propuesta_kpi_card('border-left-warning', 'text-warning', 'En seguimiento propuestas', (string) $total_propuesta, 'Todas las filas del módulo', 'fa-file-alt');
                        $propuesta_kpi_card('border-left-secondary', 'text-secondary', 'Total en guaraníes (PYG)', number_format($total_pyg, 0, ',', '.') . ' Gs.', $cantidad_pyg . ' propuesta' . ($cantidad_pyg === 1 ? '' : 's') . ' en PYG', 'fa-coins');
                        $propuesta_kpi_card('border-left-primary', 'text-primary', 'Total en dólares (USD)', 'USD ' . number_format($total_usd, 0, ',', '.'), $cantidad_usd . ' propuesta' . ($cantidad_usd === 1 ? '' : 's') . ' en USD', 'fa-dollar-sign');
                        $propuesta_kpi_card('border-left-info', 'text-info', 'Equivalente total en PYG', number_format($equivalente_pyg_total, 0, ',', '.') . ' Gs.', 'PYG nativos + USD convertidos', 'fa-calculator');
                        ?>
                    </div>
                    <div class="row">
                        <?php
                        $iconVencer = $por_vencer_7d > 0 ? 'propuesta-icon-pulse-vencer' : 'text-gray-300';
                        $propuesta_kpi_card('border-left-warning', 'text-warning', 'Vencen en 7 días', (string) $por_vencer_7d, 'Clic para ir a la tabla', 'fa-hourglass-half', $iconVencer, '#seccion-por-vencer');
                        $propuesta_kpi_card('border-left-dark', 'text-dark', 'Seguimiento pendiente', (string) $sin_seguimiento, 'Sin próx. contacto o fecha vencida', 'fa-phone-slash');
                        $propuesta_kpi_card('border-left-danger', 'text-danger', 'Sin adjunto propuesta', (string) $sin_adjunto, 'Falta PDF propuesta comercial', 'fa-exclamation-circle', $sin_adjunto > 0 ? 'propuesta-icon-pulse-danger' : 'text-gray-300');
                        $propuesta_kpi_card('border-left-success', 'text-success', 'Con adjunto propuesta', (string) $con_adjunto, 'Con documento tipo propuesta', 'fa-paperclip');
                        ?>
                    </div>
                    <div class="row">
                        <?php
                        $propuesta_kpi_card('border-left-danger', 'text-danger', 'Perdidas este mes', (string) $perdidas_mes_cant, number_format($perdidas_mes_monto, 0, ',', '.') . ' Gs.', 'fa-times-circle');
                        $propuesta_kpi_card('border-left-success', 'text-success', 'Ganadas este mes', (string) $ganadas_mes_cant, number_format($ganadas_mes_monto, 0, ',', '.') . ' Gs.', 'fa-check-circle');
                        $tasaTxt = $tasa_conversion_mes !== null ? $tasa_conversion_mes . '%' : '—';
                        $propuesta_kpi_card('border-left-primary', 'text-primary', 'Tasa conversión (mes)', $tasaTxt, $cerradas_mes > 0 ? 'Ganadas / (ganadas + perdidas)' : 'Sin cierres en el mes', 'fa-percentage');
                        $propuesta_kpi_card('border-left-warning', 'text-warning', 'En etapa Propuesta', (string) $en_etapa_propuesta, 'Pipeline comercial activo', 'fa-bullseye');
                        ?>
                    </div>
                    <div class="row">
                        <?php
                        $propuesta_kpi_card('border-left-primary', 'text-primary', 'Monto en USD (equiv. PYG)', $pct_monto_usd . '%', number_format($vol_usd_en_pyg, 0, ',', '.') . ' Gs. del total', 'fa-chart-pie');
                        $propuesta_kpi_card('border-left-secondary', 'text-secondary', 'Monto en PYG nativo', $pct_monto_pyg . '%', number_format($total_pyg, 0, ',', '.') . ' Gs. del total', 'fa-chart-pie');
                        $propuesta_kpi_card('border-left-info', 'text-info', 'Antigüedad promedio', $antiguedad_promedio . ' días', 'Desde envío o alta de la propuesta', 'fa-clock');
                        ?>
                        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Cotización USD del día
                                            </div>
                                            <?php if (!empty($cotizacion_usd_dia['valor'])): ?>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?= number_format((float) $cotizacion_usd_dia['valor'], 0, ',', '.') ?> Gs.
                                                </div>
                                                <div class="text-xs text-muted mt-1">
                                                    1 USD · <?= htmlentities($cotizacion_usd_dia['fecha_display']) ?>
                                                    <?php if (!empty($cotizacion_usd_dia['stale'])): ?>
                                                        <span class="text-warning">(último valor guardado)</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-xs text-muted"><?= htmlentities($cotizacion_usd_dia['fuente']) ?></div>
                                                <?php if (!empty($cotizacion_usd_dia['error'])): ?>
                                                    <div class="text-xs text-danger mt-1"><?= htmlentities($cotizacion_usd_dia['error']) ?></div>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <div class="h6 mb-0 text-muted">No disponible</div>
                                            <?php endif; ?>
                                            <?php if ($rbac->hasPermission('oportunidades.edit')): ?>
                                                <form action="<?= OportunidadRoutes::propuestas() ?>" method="POST" class="mt-2">
                                                    <button type="submit" name="actualizar_cotizacion_usd" value="1" class="btn btn-link btn-sm text-xs p-0">
                                                    <i class="fas fa-sync-alt"></i> Actualizar cotización
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-dollar-sign fa-2x text-primary" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notificaciones: Propuestas por vencer -->
                    <?php if (!empty($propuestas_por_vencer)): ?>
                    <div class="row" id="seccion-por-vencer">
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4 border-left-warning">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-warning">
                                        <i class="fas fa-exclamation-triangle propuesta-icon-pulse-vencer mr-1" aria-hidden="true"></i>
                                        Propuestas por Vencer (Próximos 7 días)
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered" id="propuestasPorVencerTable" width="100%">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>N°</th>
                                                    <th>Oportunidad</th>
                                                    <th>Cliente/Prospecto</th>
                                                    <th>Moneda</th>
                                                    <th>Importe presup.</th>
                                                    <th>Importe en PYG</th>
                                                    <th>Responsable</th>
                                                    <th>Fecha Cierre</th>
                                                    <th>Días Restantes</th>
                                                    <th>Propuesta comercial</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($propuestas_por_vencer as $oportunidad): ?>
                                                <tr class="<?= ((int) ($oportunidad['dias_restantes'] ?? 0)) <= 3 ? 'table-danger' : 'table-warning' ?>">
                                                    <td class="text-center font-weight-bold"><?= !empty($oportunidad['numero_propuesta']) ? (int) $oportunidad['numero_propuesta'] : '—' ?></td>
                                                    <td>
                                                        <strong><?= htmlentities($oportunidad['titulo']) ?></strong>
                                                        <?php if (((int) ($oportunidad['dias_restantes'] ?? 0)) <= 3): ?>
                                                            <span class="badge badge-danger ml-2">¡URGENTE!</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td>
                                                        <?php if (!empty($oportunidad['cliente_nombre'])): ?>
                                                            <strong>Cliente:</strong> <?= htmlentities($oportunidad['cliente_nombre']) ?>
                                                        <?php else: ?>
                                                            <strong>Prospecto:</strong> <?= htmlentities($oportunidad['prospecto_nombre'] ?? '') ?>
                                                        <?php endif; ?>
                                                    </td>
                                                    <?php $moneda_fila = strtoupper((string) ($oportunidad['moneda'] ?? 'PYG')); ?>
                                                    <td class="text-center">
                                                        <span class="badge badge-<?= $moneda_fila === 'USD' ? 'primary' : 'secondary' ?>"><?= htmlentities($moneda_fila) ?></span>
                                                    </td>
                                                    <td class="text-right text-nowrap">
                                                        <?php if ($moneda_fila === 'USD'): ?>
                                                            <span class="text-muted small">USD</span>
                                                        <?php endif; ?>
                                                        <?= htmlentities(oportunidades_formatear_importe_presupuestado($oportunidad)) ?>
                                                    </td>
                                                    <td class="text-right text-nowrap"><?= htmlentities(oportunidades_formatear_importe_pyg($oportunidad)) ?></td>
                                                    <td><?= htmlentities($oportunidad['responsable_nombre'] ?? 'Sin asignar') ?></td>
                                                    <td><?= htmlentities($oportunidad['fecha_cierre_estimada'] ?? '') ?></td>
                                                    <td>
                                                        <?php $dias = (int) ($oportunidad['dias_restantes'] ?? 0); ?>
                                                        <span class="badge badge-<?= $dias <= 3 ? 'danger' : 'warning' ?>">
                                                            <?= $dias ?> días
                                                        </span>
                                                    </td>
                                                    <td><?php oportunidades_propuestas_celda_documento($oportunidad['propuesta_documento_id'] ?? null, $oportunidad['propuesta_documento_nombre'] ?? ''); ?></td>
                                                    <td class="text-nowrap">
                                                        <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <?php if ($puede_enviar_doc_oportunidad): ?>
                                                            <?php if (!empty($oportunidad['propuesta_documento_id'])): ?>
                                                                <?php $cc_envio = $oportunidad['cc_envio_sugerido'] ?? ''; ?>
                                                                <button type="button" class="btn btn-sm btn-success js-propuestas-abrir-email-doc" title="Enviar propuesta por correo"
                                                                        data-oportunidad-id="<?= (int) $oportunidad['id'] ?>"
                                                                        data-documento-id="<?= (int) $oportunidad['propuesta_documento_id'] ?>"
                                                                        data-titulo="<?= htmlentities($oportunidad['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-email-sugerido="<?= htmlentities($email_para_envio_doc_oportunidad, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-cc-contacto="<?= htmlentities($cc_envio, ENT_QUOTES, 'UTF-8') ?>"
                                                                        data-nombre-documento="<?= htmlentities($oportunidad['propuesta_documento_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                                    <i class="fas fa-envelope"></i>
                                                                </button>
                                                            <?php else: ?>
                                                                <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Subir propuesta comercial">
                                                                    <i class="fas fa-upload"></i>
                                                                </a>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="btn-group" role="group" aria-label="Filtro adjunto">
                                <a href="<?= OportunidadRoutes::propuestas() ?>"
                                   class="btn btn-sm <?= !$solo_con_adjunto ? 'btn-warning' : 'btn-outline-warning' ?>">
                                    Todas (<?= $total_propuesta ?>)
                                </a>
                                <a href="<?= OportunidadRoutes::propuestas(['solo_adjunto'=>1]) ?>"
                                   class="btn btn-sm <?= $solo_con_adjunto ? 'btn-success' : 'btn-outline-success' ?>">
                                    Solo con adjunto (<?= $con_adjunto ?>)
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <i class="fas fa-list"></i> Listado en etapa Propuesta
                                        <?php if ($solo_con_adjunto): ?>
                                            <span class="badge badge-success ml-1">con adjunto</span>
                                        <?php endif; ?>
                                    </h6>
                                    <span class="badge badge-warning"><?= count($oportunidades) ?> mostradas</span>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="propuestasTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>N°</th>
                                                    <th>Título</th>
                                                    <th>Cliente / Prospecto</th>
                                                    <th>Probabilidad</th>
                                                    <th>Moneda / Valor</th>
                                                    <th>Envío</th>
                                                    <th>Cierre estim.</th>
                                                    <th>Cierre real</th>
                                                    <th>Etapa CRM</th>
                                                    <th>Próx. contacto</th>
                                                    <th>Responsable</th>
                                                    <th>Motivo pérdida</th>
                                                    <th>Prioridad</th>
                                                    <th>Propuesta comercial</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($oportunidades as $oportunidad): ?>
                                                    <?php $tiene_propuesta = !empty($oportunidad['propuesta_documento_id']); ?>
                                                    <tr class="<?= $tiene_propuesta ? '' : 'table-warning' ?>">
                                                        <td class="text-center font-weight-bold"><?= !empty($oportunidad['numero_propuesta']) ? (int) $oportunidad['numero_propuesta'] : '—' ?></td>
                                                        <td><?= htmlentities($oportunidad['titulo']) ?></td>
                                                        <td>
                                                            <?php if ($oportunidad['cliente_nombre']): ?>
                                                                <strong>Cliente:</strong> <?= htmlentities($oportunidad['cliente_nombre']) ?>
                                                            <?php else: ?>
                                                                <strong>Prospecto:</strong> <?= htmlentities($oportunidad['prospecto_nombre'] ?? '') ?>
                                                                <?php if (!empty($oportunidad['prospecto_empresa'])): ?>
                                                                    <br><small><?= htmlentities($oportunidad['prospecto_empresa']) ?></small>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlentities($oportunidad['probabilidad'] ?? '') ?>%</td>
                                                        <td><?= htmlentities(oportunidades_formatear_valor_propuesta($oportunidad)) ?></td>
                                                        <td><?= htmlentities($oportunidad['fecha_envio_propuesta'] ?? '—') ?></td>
                                                        <td><?= htmlentities($oportunidad['fecha_cierre_estimada'] ?? '—') ?></td>
                                                        <td><?= htmlentities($oportunidad['fecha_cierre_real'] ?? '—') ?></td>
                                                        <td>
                                                            <span class="badge badge-info"><?= htmlentities($oportunidad['etapa'] ?? '') ?></span>
                                                            <?php if (!empty($oportunidad['referencia_excel'])): ?>
                                                                <br><small class="text-muted">Excel <?= htmlentities($oportunidad['referencia_excel']) ?></small>
                                                            <?php endif; ?>
                                                        </td>
                                                        <td><?= htmlentities($oportunidad['fecha_proximo_contacto'] ?? '—') ?></td>
                                                        <td><?= htmlentities($oportunidad['responsable_nombre'] ?? '—') ?></td>
                                                        <td><?= htmlentities($oportunidad['motivo_perdida'] ?? '—') ?></td>
                                                        <td>
                                                            <?php
                                                            $prioridad_colors = [
                                                                'Baja' => 'badge badge-success',
                                                                'Media' => 'badge badge-warning',
                                                                'Alta' => 'badge badge-danger',
                                                                'Crítica' => 'badge badge-dark',
                                                            ];
                                                            $color = $prioridad_colors[$oportunidad['prioridad'] ?? ''] ?? 'badge badge-secondary';
                                                            ?>
                                                            <span class="<?= $color ?>"><?= htmlentities($oportunidad['prioridad'] ?? '') ?></span>
                                                        </td>
                                                        <td><?php oportunidades_propuestas_celda_documento($oportunidad['propuesta_documento_id'] ?? null, $oportunidad['propuesta_documento_nombre'] ?? ''); ?></td>
                                                        <td class="text-nowrap">
                                                            <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-warning" title="Editar">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                            <?php if ($puede_enviar_doc_oportunidad): ?>
                                                                <?php if ($tiene_propuesta): ?>
                                                                    <?php $cc_envio = $oportunidad['cc_envio_sugerido'] ?? ''; ?>
                                                                    <button type="button" class="btn btn-sm btn-success js-propuestas-abrir-email-doc" title="Enviar propuesta por correo"
                                                                            data-oportunidad-id="<?= (int) $oportunidad['id'] ?>"
                                                                            data-documento-id="<?= (int) $oportunidad['propuesta_documento_id'] ?>"
                                                                            data-titulo="<?= htmlentities($oportunidad['titulo'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-email-sugerido="<?= htmlentities($email_para_envio_doc_oportunidad, ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-cc-contacto="<?= htmlentities($cc_envio, ENT_QUOTES, 'UTF-8') ?>"
                                                                            data-nombre-documento="<?= htmlentities($oportunidad['propuesta_documento_nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                                                        <i class="fas fa-envelope"></i>
                                                                    </button>
                                                                <?php else: ?>
                                                                    <a href="<?= OportunidadRoutes::editar((int)$oportunidad['id']) ?>" class="btn btn-sm btn-outline-secondary" title="Subir documento tipo Propuesta Comercial">
                                                                        <i class="fas fa-upload"></i>
                                                                    </a>
                                                                <?php endif; ?>
                                                            <?php endif; ?>
                                                            <form action="<?= OportunidadRoutes::eliminar() ?>" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar esta oportunidad?')">
                                                                <input type="hidden" name="id" value="<?= (int) $oportunidad['id'] ?>">
                                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="fas fa-trash"></i></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <?php include 'components/footer.php'; ?>

        </div>

    </div>

    <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

    <?php include 'components/modals.php'; ?>

    <?php if ($puede_enviar_doc_oportunidad): ?>
    <div class="modal fade" id="modalEnviarDocumentoEmail" tabindex="-1" role="dialog" aria-labelledby="modalEnviarDocumentoEmailLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="modalEnviarDocumentoEmailLabel"><i class="fas fa-envelope text-success"></i> Enviar propuesta por correo</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Se envía el documento <strong>Propuesta Comercial</strong> más reciente de la oportunidad.</p>
                    <div class="form-group">
                        <label for="env_doc_para">Para <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="env_doc_para" required placeholder="contacto2@example.invalid">
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cc">Con copia (CC)</label>
                        <input type="text" class="form-control" id="env_doc_cc" placeholder="correo1@ejemplo.com, correo2@ejemplo.com">
                        <small class="form-text text-muted">Contactos del cliente o prospecto (editable).</small>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_asunto">Asunto <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="env_doc_asunto" required>
                    </div>
                    <div class="form-group">
                        <label for="env_doc_cuerpo">Mensaje</label>
                        <textarea class="form-control" id="env_doc_cuerpo" rows="5"></textarea>
                    </div>
                    <div class="form-check mb-2">
                        <input type="checkbox" class="form-check-input" id="env_doc_adjuntar" checked>
                        <label class="form-check-label" for="env_doc_adjuntar">Adjuntar archivo al correo</label>
                    </div>
                    <div class="small text-muted" id="env_doc_nombre_archivo"></div>
                    <input type="hidden" id="env_doc_oportunidad_id" value="">
                    <input type="hidden" id="env_doc_documento_id" value="">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-success" id="env_doc_btn_enviar"><i class="fas fa-paper-plane"></i> Enviar</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php include 'components/scripts.php'; ?>

    <script type="application/json" id="oportunidades-propuestas-config"><?= json_encode(['puedeEnviar' => (bool)$puede_enviar_doc_oportunidad]) ?></script>
    <script src="assets/js/oportunidades-propuestas.js"></script>

</body>
</html>
