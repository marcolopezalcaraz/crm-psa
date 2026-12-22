<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">
<div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Cat&aacute;logo r&aacute;pido de clientes</h1>
        <a href="<?=ClienteRoutes::dashboard()?>" class="btn btn-sm btn-secondary"><i class="fas fa-users mr-1"></i>Ir al CRM de clientes</a>
    </div>
    <div class="alert alert-info"><i class="fas fa-info-circle mr-1"></i>Este formulario administra datos b&aacute;sicos. Servicios, contactos, responsables y datos completos se gestionan desde CRM &rarr; Clientes.</div>
    <div class="row">
        <div class="col-xl-4"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary"><?=$cliente_editar?'Editar cliente':'Agregar cliente'?></h6></div>
            <div class="card-body">
                <?php if($mensaje_error):?><div class="alert alert-danger"><?=htmlspecialchars($mensaje_error)?></div><?php endif;?>
                <?php if($mensaje_exito):?><div class="alert alert-success"><?=htmlspecialchars($mensaje_exito)?></div><?php endif;?>
                <form method="POST" action="<?=ClienteRoutes::catalogo($cliente_editar?['editar'=>(int)$cliente_editar['id']]:[])?>">
                    <input type="hidden" name="accion" value="guardar">
                    <?php if($cliente_editar):?><input type="hidden" name="cliente_id" value="<?=(int)$cliente_editar['id']?>"><?php endif;?>
                    <?php foreach(['ruc'=>'RUC *','nombre'=>'Nombre *','telefono'=>'Tel&eacute;fono','email'=>'Email'] as $campo=>$label):?>
                    <div class="form-group"><label class="font-weight-bold text-primary" for="<?=$campo?>"><?=$label?></label><input class="form-control" id="<?=$campo?>" name="<?=$campo?>" type="<?=$campo==='email'?'email':'text'?>" value="<?=htmlspecialchars((string)($cliente_editar[$campo]??''))?>" <?=in_array($campo,['ruc','nombre'],true)?'required':''?>></div>
                    <?php endforeach;?>
                    <button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i><?=$cliente_editar?'Actualizar':'Agregar'?> cliente</button>
                    <?php if($cliente_editar):?><a href="<?=ClienteRoutes::catalogo()?>" class="btn btn-secondary btn-block">Cancelar edici&oacute;n</a><?php endif;?>
                </form>
            </div>
        </div></div>
        <div class="col-xl-8"><div class="card shadow mb-4">
            <div class="card-header"><h6 class="m-0 font-weight-bold text-primary">Lista de clientes</h6></div>
            <div class="card-body"><div class="table-responsive"><table class="table table-bordered" id="clientesCatalogoTable">
                <thead><tr><th>RUC</th><th>Nombre</th><th>Tel&eacute;fono</th><th>Email</th><th>Estado</th><th>Acciones</th></tr></thead>
                <tbody><?php foreach($clientes as $c):?><tr>
                    <td><?=htmlspecialchars($c['ruc'])?></td><td><?=htmlspecialchars($c['nombre'])?></td><td><?=htmlspecialchars((string)($c['telefono']??''))?></td><td><?=htmlspecialchars((string)($c['email']??''))?></td>
                    <td><span class="badge badge-<?=$c['estado']==='Activo'?'success':'secondary'?>"><?=htmlspecialchars($c['estado'])?></span></td>
                    <td><a href="<?=ClienteRoutes::catalogo(['editar'=>(int)$c['id']])?>" class="btn btn-sm btn-info" title="Editar"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="<?=ClienteRoutes::catalogo()?>" class="d-inline" data-confirm="&iquest;Seguro que quieres <?=$c['estado']==='Activo'?'desactivar':'activar'?> este cliente?">
                            <input type="hidden" name="accion" value="alternar"><input type="hidden" name="cliente_id" value="<?=(int)$c['id']?>">
                            <button class="btn btn-sm <?=$c['estado']==='Activo'?'btn-warning':'btn-success'?>" title="<?=$c['estado']==='Activo'?'Desactivar':'Activar'?>"><i class="fas fa-power-off"></i></button>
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
