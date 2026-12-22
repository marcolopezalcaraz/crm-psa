<hr class="my-4">
<h5 class="text-primary mb-3"><i class="fas fa-users"></i> <?= $contactosView->escape($contactosView->title) ?></h5>
<div class="row"><div class="col-12"><div class="form-group mb-0">
    <label class="font-weight-bold text-primary">Contactos</label>
    <?php if ($contactosView->addMode): ?><p class="small text-muted mb-2">Se completan automáticamente al elegir cliente o prospecto. Podés editarlos o agregar más; al guardar, los nuevos se registran en la ficha vinculada.</p><?php endif; ?>
    <div id="contactos-container">
        <?php foreach ($contactosView->blocks as $index => $contacto): $canal = $contacto['canal_preferido'] ?? 'email'; ?>
            <div class="contacto-block border rounded p-3 mb-3 bg-light">
                <h6 class="text-primary mb-2">Contacto <?= $index + 1 ?></h6>
                <div class="row">
                    <div class="col-md-6 mb-2"><input type="text" name="contactos_nombre[]" class="form-control" placeholder="Nombre" value="<?= $contactosView->escape($contacto['nombre'] ?? '') ?>"></div>
                    <div class="col-md-6 mb-2"><input type="text" name="contactos_cargo[]" class="form-control" placeholder="Cargo" value="<?= $contactosView->escape($contacto['cargo'] ?? '') ?>"></div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-2"><input type="email" name="contactos_email[]" class="form-control" placeholder="Email" value="<?= $contactosView->escape($contacto['email'] ?? '') ?>"></div>
                    <div class="col-md-4 mb-2"><input type="text" name="contactos_telefono[]" class="form-control" placeholder="Teléfono" value="<?= $contactosView->escape($contacto['telefono'] ?? '') ?>"></div>
                    <div class="col-md-4 mb-2"><select name="contactos_canal_preferido[]" class="form-control">
                        <?php foreach (['email' => 'Email', 'telefono' => 'Teléfono', 'whatsapp' => 'WhatsApp', 'reunion' => 'Reunión'] as $value => $label): ?><option value="<?= $value ?>" <?= $canal === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?>
                    </select></div>
                </div>
                <div class="row"><div class="col-12 mb-2"><input type="text" name="contactos_notas[]" class="form-control" placeholder="Notas" value="<?= $contactosView->escape($contacto['notas'] ?? '') ?>"></div></div>
                <button type="button" class="btn btn-danger btn-sm eliminar-contacto" style="display:none;"><i class="fas fa-trash"></i> Eliminar contacto</button>
            </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="btn btn-success btn-sm" id="agregarContacto"><i class="fas fa-plus"></i> Agregar otro contacto</button>
</div></div></div>
