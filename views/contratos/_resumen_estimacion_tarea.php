<?php
$resumenEstimacion = $resumenEstimacion ?? [];
$estimadas = $resumenEstimacion['estimadas'] ?? null;
$reales = (float)($resumenEstimacion['reales'] ?? 0);
$color = (string)($resumenEstimacion['color'] ?? 'secondary');
?>
<div class="task-estimate-summary" style="min-width:190px">
    <div class="d-flex align-items-center justify-content-between mb-1">
        <strong class="text-gray-800">
            <?=number_format($reales,1)?><?= $estimadas !== null ? ' / '.number_format((float)$estimadas,1) : '' ?> h
        </strong>
        <span class="badge badge-<?=htmlspecialchars($color)?> ml-2"><?=htmlspecialchars((string)($resumenEstimacion['etiqueta']??''))?></span>
    </div>
    <?php if(!empty($resumenEstimacion['tiene_estimacion'])):?>
    <div class="progress mb-1" style="height:6px" title="<?=number_format((float)($resumenEstimacion['porcentaje']??0),1)?>% de la estimación utilizado">
        <div class="progress-bar bg-<?=htmlspecialchars($color)?>" role="progressbar" style="width:<?=number_format((float)($resumenEstimacion['barra']??0),1,'.','')?>%" aria-valuenow="<?=number_format((float)($resumenEstimacion['porcentaje']??0),1,'.','')?>" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <?php endif;?>
    <small class="text-muted"><?=htmlspecialchars((string)($resumenEstimacion['detalle']??''))?></small>
</div>
<?php unset($resumenEstimacion,$estimadas,$reales,$color); ?>
