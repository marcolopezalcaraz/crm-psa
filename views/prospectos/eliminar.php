<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top"><div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?>
<div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?>
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Eliminar prospecto</h1>
        <a href="<?=ProspectoRoutes::dashboard()?>" class="btn btn-sm btn-secondary shadow-sm"><i class="fas fa-arrow-left mr-1"></i>Volver a Prospectos</a>
    </div>

    <div class="row"><div class="col-xl-8 col-lg-9 mx-auto"><div class="card shadow mb-4">
        <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-danger"><i class="fas fa-exclamation-triangle mr-1"></i>Confirmar eliminaci&oacute;n</h6></div>
        <div class="card-body">
            <?php if($mensaje_error):?><div class="alert alert-danger"><?=htmlspecialchars($mensaje_error)?></div><?php endif;?>
            <?php if($mensaje_exito):?><div class="alert alert-success"><?=htmlspecialchars($mensaje_exito)?></div><?php endif;?>

            <?php if($tiene_oportunidades):?>
            <div class="alert alert-warning">
                <h5 class="alert-heading"><i class="fas fa-link mr-1"></i>No se puede eliminar</h5>
                <p>Este prospecto tiene <strong><?=(int)$oportunidades_count?> oportunidad(es) vinculada(s)</strong>.</p>
                <p class="mb-0">Primero debe resolver esas oportunidades o cambiar el estado del prospecto en lugar de eliminarlo.</p>
            </div>
            <?php else:?>
            <div class="alert alert-warning">Esta acci&oacute;n elimina definitivamente el prospecto y no se puede deshacer.</div>
            <?php endif;?>

            <div class="card border-left-primary mb-4"><div class="card-body">
                <h5 class="font-weight-bold text-gray-800"><?=htmlspecialchars((string)$prospecto['nombre'])?></h5>
                <div><strong>RUC:</strong> <?=htmlspecialchars((string)($prospecto['ruc']??'No especificado'))?></div>
                <div><strong>Empresa:</strong> <?=htmlspecialchars((string)($prospecto['empresa']??'No especificada'))?></div>
                <div><strong>Email:</strong> <?=htmlspecialchars((string)($prospecto['email']??'No especificado'))?></div>
                <div><strong>Tel&eacute;fono:</strong> <?=htmlspecialchars((string)($prospecto['telefono']??'No especificado'))?></div>
                <div><strong>Estado:</strong> <?=htmlspecialchars((string)($prospecto['estado']??''))?></div>
            </div></div>

            <?php if(!$tiene_oportunidades):?>
            <form action="<?=ProspectoRoutes::eliminar((int)$prospecto_id)?>" method="POST" id="formEliminarProspecto">
                <div class="form-group"><label for="confirmacion" class="font-weight-bold text-danger">Escriba ELIMINAR para confirmar:</label><input type="text" name="confirmacion" id="confirmacion" class="form-control" required autocomplete="off"></div>
                <button type="submit" name="confirmar_eliminacion" class="btn btn-danger"><i class="fas fa-trash mr-1"></i>Eliminar prospecto</button>
                <a href="<?=ProspectoRoutes::dashboard()?>" class="btn btn-secondary ml-2">Cancelar</a>
            </form>
            <?php else:?>
            <a href="<?=OportunidadRoutes::dashboard(['cliente_potencial'=>(int)$prospecto_id])?>" class="btn btn-info"><i class="fas fa-eye mr-1"></i>Ver oportunidades</a>
            <a href="<?=ProspectoRoutes::dashboard()?>" class="btn btn-secondary ml-2">Volver</a>
            <?php endif;?>
        </div>
    </div></div></div>
</div>
</div><?php include 'components/footer.php'; ?></div></div>
<?php include 'components/modals.php'; ?>
<?php include 'components/scripts.php'; ?>
<script src="assets/js/prospectos-eliminar.js"></script>
</body></html>
