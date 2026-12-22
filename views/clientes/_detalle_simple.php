
<div class="container-fluid">
    <!-- Información del Cliente -->
    <div class="row">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-blue">
                    <h5 class="mb-0">
                        <i class="fas fa-building"></i> 
                        <?= htmlentities($cliente['nombre']) ?>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>RUC:</strong> <?= htmlentities($cliente['ruc']) ?></p>
                            <p><strong>Estado:</strong> 
                                <?php if ($cliente['estado'] == 'Activo'): ?>
                                    <span class="badge badge-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactivo</span>
                                <?php endif; ?>
                            </p>
                            <p><strong>Ciudad:</strong> <?= $cliente['ciudad_nombre'] ? htmlentities($cliente['ciudad_nombre']) : 'No especificada' ?></p>
                            <p><strong>Ente:</strong> <?= $cliente['ente_nombre'] ? htmlentities($cliente['ente_nombre']) : 'No especificado' ?></p>
                            <p><strong>Rubro:</strong> <?= $cliente['rubro_nombre'] ? htmlentities($cliente['rubro_nombre']) : 'No especificado' ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Gerente:</strong> 
                                <?php if ($cliente['gerente']): ?>
                                    <?= htmlentities($cliente['gerente']) ?>
                                <?php elseif ($cliente['gerente_usuario_nombre']): ?>
                                    <?= htmlentities($cliente['gerente_usuario_nombre']) ?>
                                <?php else: ?>
                                    <span class="text-muted">No asignado</span>
                                <?php endif; ?>
                            </p>
                            <p><strong>Teléfono:</strong> <?= $cliente['telefono'] ? htmlentities($cliente['telefono']) : 'No especificado' ?></p>
                            <p><strong>Email:</strong> <?= $cliente['email'] ? htmlentities($cliente['email']) : 'No especificado' ?></p>
                            <p><strong>Contacto:</strong> <?= $cliente['contacto'] ? htmlentities($cliente['contacto']) : 'No especificado' ?></p>
                            <p><strong>Servicios:</strong> 
                                <?php if (!empty($servicios)): ?>
                                    <?= htmlentities(implode(', ', $servicios)) ?>
                                <?php else: ?>
                                    <span class="text-muted">Sin servicios asignados</span>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    
                    <?php if ($cliente['direccion']): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <p><strong>Dirección:</strong> <?= htmlentities($cliente['direccion']) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                                         <?php if ($cliente['gerente_id']): ?>
                     <div class="row mt-3">
                         <div class="col-12">
                             <p><strong>ID del Gerente Usuario:</strong> <?= $cliente['gerente_id'] ?></p>
                         </div>
                     </div>
                     <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
