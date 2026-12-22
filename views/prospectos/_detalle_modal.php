<div class="container-fluid">
    <h5 class="text-primary mb-3">Datos del Prospecto</h5>
    <table class="table table-sm table-bordered mb-4">
        <tr><th>Empresa</th><td><?= htmlentities($prospecto['empresa'] ?? '') ?></td></tr>
        <tr><th>RUC</th><td><?= htmlentities($prospecto['ruc'] ?? '') ?></td></tr>
        <tr><th>Teléfono</th><td><?= htmlentities($prospecto['telefono'] ?? '') ?></td></tr>
        <tr><th>Email</th><td><?= htmlentities($prospecto['email'] ?? '') ?></td></tr>
        <tr><th>Ciudad</th><td><?= htmlentities($prospecto['ciudad'] ?? 'No especificada') ?></td></tr>
        <tr><th>Ente</th><td><?= htmlentities($prospecto['ente_nombre'] ?? 'No especificado') ?></td></tr>
        <tr><th>Rubro</th><td><?= htmlentities($prospecto['rubro_nombre'] ?? 'No especificado') ?></td></tr>
        <tr><th>Servicios</th><td>
            <?php if (!$servicios_prospecto): ?>No especificados<?php else: ?>
                <?= htmlentities(implode(', ', array_column($servicios_prospecto, 'servicio_nombre'))) ?>
            <?php endif; ?>
        </td></tr>
        <tr><th>Valor estimado</th><td>₲<?= number_format((float) ($prospecto['valor_estimado'] ?? 0), 0, ',', '.') ?></td></tr>
        <tr><th>Probabilidad</th><td><?= (int) ($prospecto['probabilidad_conversion'] ?? 0) ?>%</td></tr>
        <tr><th>Estado</th><td><?= htmlentities($prospecto['estado'] ?? 'Nuevo') ?></td></tr>
        <tr><th>Responsable</th><td><?= htmlentities($prospecto['responsable_nombre'] ?? 'No asignado') ?></td></tr>
        <tr><th>Notas</th><td><?= nl2br(htmlentities($prospecto['notas'] ?? 'Sin notas')) ?></td></tr>
    </table>

    <h5 class="text-primary mb-3">Contactos</h5>
    <?php if (!$contactos): ?>
        <div class="alert alert-info">Este prospecto no tiene contactos registrados.</div>
    <?php else: ?>
        <div class="table-responsive"><table class="table table-bordered table-sm">
            <thead><tr><th>Nombre</th><th>Cargo</th><th>Email</th><th>Teléfono</th></tr></thead>
            <tbody><?php foreach ($contactos as $contacto): ?><tr>
                <td><?= htmlentities($contacto['nombre'] ?? '') ?></td>
                <td><?= htmlentities($contacto['cargo'] ?? '') ?></td>
                <td><?= htmlentities($contacto['email'] ?? '') ?></td>
                <td><?= htmlentities($contacto['telefono'] ?? '') ?></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
    <?php endif; ?>
</div>
