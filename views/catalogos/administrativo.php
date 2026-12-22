<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top"><div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Gesti&oacute;n de <?=htmlspecialchars($catalogo_config['titulo'])?></h1>
        <?php if($tipo_catalogo==='categoria'):?><a href="<?=CatalogoRoutes::servicios()?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Volver a Servicios</a><?php else:?><a href="<?=ClienteRoutes::dashboard()?>" class="btn btn-sm btn-secondary"><i class="fas fa-arrow-left mr-1"></i>Volver a Clientes</a><?php endif;?>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-5"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary"><?=$registro_editar?'Editar':'Agregar nuevo'?> <?=htmlspecialchars($catalogo_config['singular'])?></h6></div>
            <div class="card-body">
                <?php if($mensaje_error):?><div class="alert alert-danger"><?=htmlspecialchars($mensaje_error)?></div><?php endif;?>
                <?php if($mensaje_exito):?><div class="alert alert-success"><?=htmlspecialchars($mensaje_exito)?></div><?php endif;?>
                <?php $ruta=CatalogoRoutes::{$catalogo_config['ruta']}(); ?>
                <form method="POST" action="<?=$ruta?>">
                    <input type="hidden" name="accion" value="guardar">
                    <?php if($registro_editar):?><input type="hidden" name="<?=$catalogo_config['id']?>" value="<?=(int)$registro_editar['id']?>"><?php endif;?>
                    <div class="form-group"><label class="font-weight-bold text-primary">Nombre *</label><input name="nombre" class="form-control" required value="<?=htmlspecialchars((string)($registro_editar['nombre']??''))?>"></div>
                    <div class="form-group"><label class="font-weight-bold text-primary">Descripci&oacute;n</label><textarea name="descripcion" class="form-control" rows="3"><?=htmlspecialchars((string)($registro_editar['descripcion']??''))?></textarea></div>
                    <div class="custom-control custom-switch mb-3"><input type="checkbox" class="custom-control-input" id="activo" name="activo" <?=!$registro_editar||$registro_editar['activo']?'checked':''?>><label class="custom-control-label" for="activo">Activo</label></div>
                    <button class="btn btn-primary"><i class="fas fa-save mr-1"></i><?=$registro_editar?'Actualizar':'Guardar'?></button>
                    <?php if($registro_editar):?><a href="<?=$ruta?>" class="btn btn-secondary">Cancelar</a><?php endif;?>
                </form>
            </div>
        </div></div>
        <div class="col-xl-8 col-lg-7"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Lista de <?=htmlspecialchars($catalogo_config['titulo'])?></h6></div>
            <div class="card-body"><div class="table-responsive"><table class="table table-bordered catalogo-table">
                <thead><tr><th>Nombre</th><th>Descripci&oacute;n</th><th>Estado</th><th><?=htmlspecialchars($catalogo_config['uso'])?></th><th>Acciones</th></tr></thead>
                <tbody><?php foreach($registros as $r):?><tr>
                    <td><?=htmlspecialchars($r['nombre'])?></td><td><?=htmlspecialchars((string)($r['descripcion']??''))?></td><td><span class="badge badge-<?=$r['activo']?'success':'secondary'?>"><?=$r['activo']?'Activo':'Inactivo'?></span></td><td><?=(int)$r['uso_count']?></td>
                    <td><a href="<?=CatalogoRoutes::{$catalogo_config['ruta']}(['editar'=>(int)$r['id']])?>" class="btn btn-info btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="<?=$ruta?>" class="d-inline" data-confirm="&iquest;Seguro que quieres <?=$r['activo']?'desactivar':'activar'?> este registro?">
                            <input type="hidden" name="accion" value="alternar"><input type="hidden" name="<?=$catalogo_config['id']?>" value="<?=(int)$r['id']?>">
                            <button class="btn btn-<?=$r['activo']?'warning':'success'?> btn-sm" title="<?=$r['activo']?'Desactivar':'Activar'?>"><i class="fas fa-power-off"></i></button>
                        </form>
                    </td>
                </tr><?php endforeach;?></tbody>
            </table></div></div>
        </div></div>
    </div>
</div>
</div><?php include 'components/footer.php'; ?></div></div>
<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>
<script src="assets/js/catalogos-tablas.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/catalogos-tablas.js') ?: 1) ?>"></script>
</body></html>
