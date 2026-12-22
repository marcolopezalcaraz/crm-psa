<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top"><div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cat&aacute;logo de Servicios</h1>
        <a href="<?=SidebarNavigation::dashboardForRole($user_role)?>" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left mr-1"></i>Volver al Dashboard</a>
    </div>
    <div class="row">
        <div class="col-xl-4 col-lg-5"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary"><?=$servicio_editar?'Editar Servicio':'Agregar Nuevo Servicio'?></h6></div>
            <div class="card-body">
                <?php if($mensaje_error):?><div class="alert alert-danger"><?=htmlspecialchars($mensaje_error)?></div><?php endif;?>
                <?php if($mensaje_exito):?><div class="alert alert-success"><?=htmlspecialchars($mensaje_exito)?></div><?php endif;?>
                <form method="POST" action="<?=CatalogoRoutes::servicios($servicio_editar?['editar'=>(int)$servicio_editar['id']]:[])?>">
                    <input type="hidden" name="accion" value="guardar">
                    <?php if($servicio_editar):?><input type="hidden" name="servicio_id" value="<?=(int)$servicio_editar['id']?>"><?php endif;?>
                    <div class="form-group"><label for="nombre" class="font-weight-bold text-primary">Nombre *</label><input type="text" name="nombre" id="nombre" class="form-control" required value="<?=htmlspecialchars((string)($servicio_editar['nombre']??''))?>"></div>
                    <div class="form-group"><label for="descripcion" class="font-weight-bold text-primary">Descripci&oacute;n</label><textarea name="descripcion" id="descripcion" class="form-control" rows="3"><?=htmlspecialchars((string)($servicio_editar['descripcion']??''))?></textarea></div>
                    <div class="form-group"><label for="precio_estimado" class="font-weight-bold text-primary">Precio estimado</label><input type="number" name="precio_estimado" id="precio_estimado" class="form-control" min="0" step="0.01" value="<?=htmlspecialchars((string)($servicio_editar['precio_estimado']??''))?>"></div>
                    <div class="form-group"><label for="categoria_id" class="font-weight-bold text-primary">Categor&iacute;a</label><select name="categoria_id" id="categoria_id" class="form-control"><option value="">Sin categor&iacute;a</option><?php foreach($categorias as $categoria):?><option value="<?=(int)$categoria['id']?>" <?=((int)($servicio_editar['categoria_id']??0)===(int)$categoria['id'])?'selected':''?>><?=htmlspecialchars($categoria['nombre'])?></option><?php endforeach;?></select></div>
                    <div class="custom-control custom-switch mb-3"><input type="checkbox" class="custom-control-input" id="activo" name="activo" <?=!$servicio_editar||!empty($servicio_editar['activo'])?'checked':''?>><label class="custom-control-label" for="activo">Servicio activo</label></div>
                    <button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i><?=$servicio_editar?'Actualizar Servicio':'Agregar Servicio'?></button>
                    <?php if($servicio_editar):?><a href="<?=CatalogoRoutes::servicios()?>" class="btn btn-secondary btn-block">Cancelar edici&oacute;n</a><?php endif;?>
                </form>
            </div>
        </div></div>
        <div class="col-xl-8 col-lg-7"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Lista de Servicios</h6></div>
            <div class="card-body"><div class="table-responsive"><table class="table table-bordered" id="serviciosTable">
                <thead><tr><th>Nombre</th><th>Descripci&oacute;n</th><th>Precio</th><th>Categor&iacute;a</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody><?php foreach($servicios as $servicio):?><tr>
                    <td><?=htmlspecialchars($servicio['nombre'])?></td><td><?=htmlspecialchars((string)($servicio['descripcion']??''))?></td><td><?=$servicio['precio_estimado']!==null?number_format((float)$servicio['precio_estimado'],2,',','.'):'-'?></td><td><?=htmlspecialchars((string)($servicio['categoria_nombre']??'Sin categor&iacute;a'))?></td>
                    <td><span class="badge badge-<?=!empty($servicio['activo'])?'success':'secondary'?>"><?=!empty($servicio['activo'])?'Activo':'Inactivo'?></span></td>
                    <td><a href="<?=CatalogoRoutes::servicios(['editar'=>(int)$servicio['id']])?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="<?=CatalogoRoutes::servicios()?>" class="d-inline" data-confirm="&iquest;Seguro que desea <?=!empty($servicio['activo'])?'desactivar':'activar'?> este servicio?">
                            <input type="hidden" name="accion" value="alternar"><input type="hidden" name="servicio_id" value="<?=(int)$servicio['id']?>">
                            <button type="submit" class="btn btn-sm <?=!empty($servicio['activo'])?'btn-warning':'btn-success'?>" title="<?=!empty($servicio['activo'])?'Desactivar':'Activar'?>"><i class="fas fa-power-off"></i></button>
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
<script src="assets/js/servicios-catalogo.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/servicios-catalogo.js') ?: 1) ?>"></script>
</body></html>
