<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Ejecuciones del contrato</h1>
            <span class="text-muted"><?=htmlspecialchars($contrato['numero_contrato'])?> — <?=htmlspecialchars($contrato['cliente_nombre'])?></span>
        </div>
        <div class="d-flex flex-wrap mt-3 mt-sm-0">
            <?php if($auth->hasPermission('contratos_asignaciones.create')):?>
            <button type="button" class="btn btn-warning btn-sm mr-2" data-toggle="modal" data-target="#modalNuevaEjecucion">
                <i class="fas fa-plus mr-1"></i> <?=$ejecuciones?'Nueva ejecución adicional':'Crear ejecución'?>
            </button>
            <?php endif;?>
            <a class="btn btn-secondary btn-sm" href="<?=ContratoRoutes::asignaciones()?>"><i class="fas fa-arrow-left mr-1"></i> Volver</a>
        </div>
    </div>

    <?php if($ejecuciones):?>
    <div class="alert alert-info py-2 mb-4">
        <i class="fas fa-info-circle mr-1"></i>
        Este contrato ya tiene una <strong>ejecución principal</strong>. Creá una adicional únicamente para otro ciclo o período con fechas que no se superpongan.
    </div>
    <?php endif;?>

    <div class="card shadow mb-4">
        <div class="card-header d-flex align-items-center justify-content-between py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-layer-group mr-1"></i> Ejecuciones existentes</h6>
            <span class="badge badge-primary"><?=count($ejecuciones)?> <?=count($ejecuciones)===1?'ejecución':'ejecuciones'?></span>
        </div>
        <div class="card-body">
            <?php if(!$ejecuciones):?>
            <div class="text-center text-muted py-4">
                <i class="fas fa-layer-group fa-3x mb-3 text-gray-300"></i>
                <p class="mb-3">Todavía no hay ejecuciones para este contrato.</p>
                <?php if($auth->hasPermission('contratos_asignaciones.create')):?>
                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalNuevaEjecucion">
                    <i class="fas fa-plus mr-1"></i> Crear primera ejecución
                </button>
                <?php endif;?>
            </div>
            <?php else:?>
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light"><tr><th>Ejecución</th><th>Período</th><th>Estado</th><th class="text-center">Participantes</th><th class="text-center">Acciones</th></tr></thead>
                    <tbody>
                    <?php foreach($ejecuciones as$e):?>
                    <tr>
                        <td>
                            <span class="badge badge-<?=$e['orden_ejecucion']===1?'primary':'info'?> mb-1"><?=htmlspecialchars($e['etiqueta_ejecucion'])?></span><br>
                            <strong><?=htmlspecialchars($e['titulo'])?></strong><br>
                            <?php if(!empty($e['descripcion'])):?><small class="text-muted"><?=htmlspecialchars($e['descripcion'])?></small>
                            <?php else:?><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Sin descripción registrada</small><?php endif;?>
                            <?php if($e['estado']==='pausada'&&!empty($e['pausa_motivo'])):?><br><small class="text-warning"><i class="fas fa-pause-circle"></i> <?=htmlspecialchars($e['pausa_motivo'])?></small><?php endif;?>
                        </td>
                        <td class="text-nowrap"><?=!empty($e['periodo_desde'])?date('d/m/Y',strtotime($e['periodo_desde'])):'—'?> — <?=!empty($e['periodo_hasta'])?date('d/m/Y',strtotime($e['periodo_hasta'])):'—'?></td>
                        <td><span class="badge badge-<?=ContratoEjecucionConfig::badge($e['estado'])?>"><?=ContratoEjecucionConfig::etiqueta($e['estado'])?></span></td>
                        <td class="text-center"><?=(int)$e['participantes_total']?></td>
                        <td class="text-center"><a class="btn btn-info btn-sm" title="Abrir ejecución" href="<?=ContratoRoutes::ejecucion((int)$e['id'])?>"><i class="fas fa-eye mr-1"></i> Ver</a></td>
                    </tr>
                    <?php endforeach;?>
                    </tbody>
                </table>
            </div>
            <?php endif;?>
        </div>
    </div>
</div>
<?php include 'components/footer.php'; ?>
</div></div></div>

<?php if($auth->hasPermission('contratos_asignaciones.create')):?>
<div class="modal fade" id="modalNuevaEjecucion" tabindex="-1" role="dialog" aria-labelledby="modalNuevaEjecucionTitulo" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
        <form method="post" class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title text-primary" id="modalNuevaEjecucionTitulo"><i class="fas fa-layer-group mr-1"></i> <?=$ejecuciones?'Crear ejecución adicional':'Crear ejecución'?></h5>
                    <small class="text-muted"><?=htmlspecialchars($contrato['numero_contrato'])?> — <?=htmlspecialchars($contrato['cliente_nombre'])?></small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <?php if($error):?><div class="alert alert-danger"><i class="fas fa-exclamation-triangle mr-1"></i> <?=htmlspecialchars($error)?></div><?php endif;?>
                <?php if($ejecuciones):?><div class="alert alert-light border-left-info py-2">Las fechas deben corresponder a otro ciclo y no pueden superponerse con una ejecución existente.</div><?php endif;?>
                <input type="hidden" name="contrato_id" value="<?=$contrato_id?>">
                <input type="hidden" name="estado" value="planificada">
                <div class="row">
                    <div class="col-lg-6 form-group"><label>Nombre automático</label><input class="form-control" readonly value="<?=htmlspecialchars($contrato['numero_contrato'].' — '.$contrato['cliente_nombre'])?>"></div>
                    <div class="col-md-6 col-lg-3 form-group"><label>Desde *</label><input type="date" class="form-control" name="periodo_desde" value="<?=htmlspecialchars($_POST['periodo_desde']??'')?>" required></div>
                    <div class="col-md-6 col-lg-3 form-group"><label>Hasta *</label><input type="date" class="form-control" name="periodo_hasta" value="<?=htmlspecialchars($_POST['periodo_hasta']??'')?>" required></div>
                </div>
                <div class="form-group">
                    <label>Descripción / objetivo <span class="text-muted">(opcional)</span></label>
                    <textarea class="form-control" name="descripcion" rows="3" placeholder="Ej.: Segundo ciclo de revisión correspondiente al cierre anual"><?=htmlspecialchars($_POST['descripcion']??'')?></textarea>
                    <small class="form-text text-muted">Puede usarla para distinguir esta ejecución en los listados.</small>
                </div>
                <div class="form-group mb-0">
                    <label class="font-weight-bold text-primary">Participantes de la ejecución *</label>
                    <div class="row">
                    <?php $seleccionados=array_map('intval',(array)($_POST['usuarios_ejecucion']??[]));foreach($usuarios_contrato as$u):?>
                        <div class="col-md-6 col-lg-4 mb-2">
                            <div class="custom-control custom-checkbox border rounded p-3 pl-5 h-100">
                                <input class="custom-control-input" type="checkbox" name="usuarios_ejecucion[]" id="nuevo_usuario_<?=(int)$u['id']?>" value="<?=(int)$u['id']?>" <?=in_array((int)$u['id'],$seleccionados,true)?'checked':''?>>
                                <label class="custom-control-label" for="nuevo_usuario_<?=(int)$u['id']?>"><?=htmlspecialchars($u['name'])?><?=!empty($u['es_responsable'])?' <small class="text-muted">(Responsable)</small>':''?></label>
                            </div>
                        </div>
                    <?php endforeach;?>
                    </div>
                    <small class="form-text text-muted">Solo aparecen usuarios que ya pertenecen al equipo asignado del contrato.</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-plus mr-1"></i> <?=$ejecuciones?'Crear ejecución adicional':'Crear ejecución'?></button>
            </div>
        </form>
    </div>
</div>
<?php endif;?>

<?php include 'components/scripts.php'; ?>
<?php if($error&&$auth->hasPermission('contratos_asignaciones.create')):?><script>$(function(){ $('#modalNuevaEjecucion').modal('show'); });</script><?php endif;?>
</body>
</html>
