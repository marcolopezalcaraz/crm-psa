<?php
$contactoFormId = $contactoFormId ?? 'contactoForm';
$contactoFieldPrefix = $contactoFieldPrefix ?? '';
$contactoDataId = $contactoDataId ?? 'contactos-form-data';
$contactoModal = $contactoModal ?? false;
?>
<form action="<?= $form->action ?>" method="POST" id="<?= htmlspecialchars($contactoFormId) ?>"
      data-contacto-form data-contactos-json="<?= htmlspecialchars($contactoDataId) ?>">
    <?php if ($form->editing): ?>
        <input type="hidden" name="contacto_id" value="<?= $form->value('id') ?>">
    <?php endif; ?>

    <div class="row">
        <div class="col-md-6"><div class="form-group">
            <label for="<?= $contactoFieldPrefix ?>tipo_cliente">Tipo de Cliente *</label>
            <select class="form-control" id="<?= $contactoFieldPrefix ?>tipo_cliente" name="tipo_cliente" required>
                <option value="">Selecciona el tipo</option>
                <option value="cliente" <?= $form->selected('tipo_cliente', 'cliente') ?>>Cliente</option>
                <option value="potencial" <?= $form->selected('tipo_cliente', 'potencial') ?>>Cliente Potencial</option>
            </select>
        </div></div>
        <div class="col-md-6"><div class="form-group">
            <label for="<?= $contactoFieldPrefix ?>cliente_id">Cliente *</label>
            <select class="form-control" id="<?= $contactoFieldPrefix ?>cliente_id" name="cliente_id" required>
                <option value=""><?= $form->editing ? 'Selecciona un cliente' : 'Primero selecciona el tipo de cliente' ?></option>
            </select>
        </div></div>
    </div>

    <div class="row">
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>nombre">Nombre del Contacto *</label><input type="text" class="form-control" id="<?= $contactoFieldPrefix ?>nombre" name="nombre" value="<?= $form->value('nombre') ?>" required></div></div>
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>cargo">Cargo</label><input type="text" class="form-control" id="<?= $contactoFieldPrefix ?>cargo" name="cargo" value="<?= $form->value('cargo') ?>"></div></div>
    </div>
    <div class="row">
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>email">Email</label><input type="email" class="form-control" id="<?= $contactoFieldPrefix ?>email" name="email" value="<?= $form->value('email') ?>"></div></div>
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>telefono">Teléfono</label><input type="tel" class="form-control" id="<?= $contactoFieldPrefix ?>telefono" name="telefono" value="<?= $form->value('telefono') ?>"></div></div>
    </div>
    <div class="row">
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>canal_preferido">Canal de Comunicación Preferido</label><select class="form-control" id="<?= $contactoFieldPrefix ?>canal_preferido" name="canal_preferido">
            <?php foreach (['email' => 'Email', 'telefono' => 'Teléfono', 'whatsapp' => 'WhatsApp', 'reunion' => 'Reunión'] as $value => $label): ?>
                <option value="<?= $value ?>" <?= $form->selected('canal_preferido', $value) ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select></div></div>
        <div class="col-md-6"><div class="form-group"><label for="<?= $contactoFieldPrefix ?>notas">Notas</label><textarea class="form-control" id="<?= $contactoFieldPrefix ?>notas" name="notas" rows="3"><?= $form->value('notas') ?></textarea></div></div>
    </div>
    <div class="row mt-3"><div class="col-12">
        <button type="submit" class="btn btn-primary"><i class="<?= $form->submitIcon ?>"></i> <?= $form->submitLabel ?></button>
        <?php if ($contactoModal): ?>
            <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-1"></i> Cancelar</button>
        <?php else: ?>
            <a href="<?=ContactoRoutes::dashboard()?>" class="btn btn-secondary"><i class="fas fa-arrow-left<?= $form->editing ? ' mr-2' : '' ?>"></i> Cancelar</a>
        <?php endif; ?>
    </div></div>
</form>
<script type="application/json" id="<?= htmlspecialchars($contactoDataId) ?>"><?= json_encode([
    'clientes' => $form->clientes,
    'prospectos' => $form->prospectos,
    'seleccionado' => (string)$form->values['cliente_id'],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
