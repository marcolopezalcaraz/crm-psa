<!DOCTYPE html><html lang="es"><?php include 'components/head.php'; ?><body id="page-top"><div id="wrapper">
<?php include 'components/sidebar-dynamic.php'; ?><div id="content-wrapper" class="d-flex flex-column"><div id="content">
<?php include 'components/topbar-dynamic.php'; ?><div class="container-fluid"><h1 class="h3 mb-4 text-gray-800">Eliminar contrato</h1>
<?php if($mensaje_error):?><div class="alert alert-danger"><?=htmlspecialchars($mensaje_error)?></div><?php endif;?>
<div class="card shadow mb-4"><div class="card-body">
<h5><?=htmlspecialchars($contrato['numero_contrato'])?></h5><p><?=htmlspecialchars($contrato['descripcion']?:'Sin descripción')?></p>
<?php if(array_sum($dependencias)>0):?><div class="alert alert-warning">Este contrato conserva <strong><?=$dependencias['ejecuciones']??0?></strong> ejecuciones, <strong><?=$dependencias['asignaciones']?></strong> asignaciones y <strong><?=$dependencias['registros']?></strong> registros de horas. No puede eliminarse; cambie su estado para conservar el historial.</div>
<?php else:?><div class="alert alert-danger">Esta acción elimina definitivamente el contrato. Sus servicios vinculados también serán eliminados.</div>
<form method="post"><input type="hidden" name="id" value="<?=$id?>"><button class="btn btn-danger" type="submit"><i class="fas fa-trash"></i> Confirmar eliminación</button></form><?php endif;?>
<a href="<?=ContratoRoutes::detalle((int)$id)?>" class="btn btn-secondary mt-3">Volver</a></div></div></div></div><?php include 'components/footer.php'; ?></div></div>
<?php include 'components/scripts.php'; ?></body></html>
