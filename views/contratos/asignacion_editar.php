<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<?php if($modal):?><link rel="stylesheet" href="assets/css/contrato-tarea-modal-document.css?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/css/contrato-tarea-modal-document.css') ?: 1) ?>"><?php endif;?>
<body id="page-top" class="<?=$modal?'contrato-task-modal-document':''?>">
<div id="wrapper">
    <?php include 'components/sidebar-dynamic.php'; ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include 'components/topbar-dynamic.php'; ?>
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4 contrato-task-page-heading">
                    <h1 class="h3 mb-0 text-gray-800">Editar tarea contractual</h1>
                    <a href="<?=ContratoRoutes::ejecucion((int)$asignacion['ejecucion_id'])?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Volver</a>
                </div>

                <?php if ($mensaje_error): ?>
                <div class="alert alert-danger"><?= htmlentities($mensaje_error) ?></div>
                <?php endif; ?>

                <div class="alert alert-info">
                    Contrato: <strong><?= htmlentities($asignacion['numero_contrato']) ?></strong> —
                    <?= htmlentities($asignacion['cliente_nombre']) ?>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="POST" id="formTareaContractual">
                            <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($csrf_token)?>">
                            <?php if($modal):?><input type="hidden" name="modal" value="1"><?php endif;?>
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Tarea del catálogo *</label>
                                <select name="tarea_catalogo_id" id="tarea_catalogo_id" class="form-control" required>
                                    <option value="">— Seleccionar tarea —</option>
                                    <?php foreach ($catalogo_tareas as $t): $seleccionada=(int)($_POST['tarea_catalogo_id']??0)===(int)$t['id']; if(!(int)$t['activo']&&!$seleccionada) continue; ?>
                                    <option value="<?=(int)$t['id']?>" data-titulo="<?=htmlspecialchars($t['nombre'])?>" data-descripcion="<?=htmlspecialchars($t['descripcion']??'')?>" <?=$seleccionada?'selected':''?>><?=htmlspecialchars($t['nombre'])?><?=!(int)$t['activo']?' (inactiva)':''?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-primary">Responsables *</label>
                                    <select name="responsables_ids[]" class="form-control" multiple size="<?=max(3,min(8,count($usuarios)))?>" required>
                                        <?php $seleccionados=array_map('intval',(array)($_POST['responsables_ids']??[])); ?>
                                        <?php foreach ($usuarios as $u): ?>
                                        <option value="<?= (int) $u['id'] ?>" <?=in_array((int)$u['id'],$seleccionados,true)?'selected':''?>>
                                            <?= htmlentities($u['name']) ?>
                                            <?= !empty($u['cargo_nombre']) ? ' — '.htmlentities($u['cargo_nombre']) : '' ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="form-text text-muted">Use Ctrl para seleccionar varios participantes.</small>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-primary">Estado</label>
                                    <select name="estado" id="estado" class="form-control">
                                        <?php foreach (CONTRATOS_ASIGNACIONES_ESTADOS as $e): ?>
                                        <option value="<?= $e ?>" <?= ($_POST['estado'] ?? '') === $e ? 'selected' : '' ?>>
                                            <?= contratos_asignaciones_estado_label($e) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div id="bloque_cancelacion_horas" class="alert alert-warning" style="display:none;">
                                <p class="font-weight-bold mb-2"><i class="fas fa-exclamation-triangle"></i> Cancelación de la tarea</p>
                                <p class="small mb-2">
                                    Esta asignación tiene <strong><?= number_format($horas_registradas_asignacion, 1) ?> h</strong> registradas por el usuario.
                                    ¿Qué hacer con esas horas respecto al presupuesto del contrato?
                                </p>
                                <div class="custom-control custom-radio">
                                    <input type="radio" id="cancelacion_mantener" name="cancelacion_horas" value="mantener" class="custom-control-input"
                                        <?= ($_POST['cancelacion_horas'] ?? 'mantener') === 'mantener' ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="cancelacion_mantener">
                                        <strong>Mantener en el contrato</strong> — el trabajo ya hecho sigue contando en las horas cargadas.
                                    </label>
                                </div>
                                <div class="custom-control custom-radio mt-2">
                                    <input type="radio" id="cancelacion_excluir" name="cancelacion_horas" value="excluir" class="custom-control-input"
                                        <?= ($_POST['cancelacion_horas'] ?? '') === 'excluir' ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="cancelacion_excluir">
                                        <strong>Excluir del contrato</strong> — las horas quedan en el historial del usuario pero no suman al presupuesto.
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Título *</label>
                                <input type="text" name="titulo" id="titulo" class="form-control" required value="<?= htmlentities($_POST['titulo'] ?? '') ?>">
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold text-primary">Descripción</label>
                                <textarea name="descripcion" id="descripcion" class="form-control" rows="3"><?= htmlentities($_POST['descripcion'] ?? '') ?></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="font-weight-bold text-primary">Horas estimadas</label>
                                    <input type="number" name="horas_estimadas" id="horas_estimadas" class="form-control" min="0" step="0.25"
                                           value="<?= htmlentities($_POST['horas_estimadas'] ?? '') ?>">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Fecha de inicio</label>
                                    <input type="date" name="fecha_inicio" class="form-control" min="<?=htmlspecialchars($asignacion['ejecucion_desde']??'')?>" max="<?=htmlspecialchars($asignacion['ejecucion_hasta']??'')?>" value="<?=htmlspecialchars($_POST['fecha_inicio']??'')?>">
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="font-weight-bold text-primary">Fecha límite</label>
                                    <input type="date" name="fecha_limite" class="form-control" min="<?=htmlspecialchars($asignacion['ejecucion_desde']??'')?>" max="<?=htmlspecialchars($asignacion['ejecucion_hasta']??'')?>"
                                           value="<?= htmlentities($_POST['fecha_limite'] ?? '') ?>">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php include 'components/footer.php'; ?>
        </div>
    </div>
    <?php include 'components/scripts.php'; ?>
    <script src="assets/js/contratos-tarea-form.js"></script>
    <script src="assets/js/contratos-asignacion-editar.js"></script>
</body>
</html>



