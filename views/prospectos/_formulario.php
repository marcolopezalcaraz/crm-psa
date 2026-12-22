                                    <form id="prospectoForm" action="<?= $modoEdicion ? ProspectoRoutes::editar((int)$prospecto_id) : ProspectoRoutes::nuevo() ?>" method="POST">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ruc" class="font-weight-bold text-primary">RUC *</label>
                                                    <input type="text" name="ruc" id="ruc" class="form-control" value="<?= htmlentities($prospecto['ruc']) ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="empresa" class="font-weight-bold text-primary">Empresa *</label>
                                                    <input type="text" name="empresa" id="empresa" class="form-control" value="<?= htmlentities($prospecto['empresa']) ?>" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="ente_id" class="font-weight-bold text-primary">Ente</label>
                                                    <select name="ente_id" id="ente_id" class="form-control">
                                                        <option value="">Seleccione un ente...</option>
                                                        <?php foreach ($entes as $ente): ?>
                                                            <option value="<?= $ente['id'] ?>" <?= $prospecto['ente_id'] == $ente['id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($ente['nombre']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="rubro_id" class="font-weight-bold text-primary">Rubro</label>
                                                    <select name="rubro_id" id="rubro_id" class="form-control">
                                                        <option value="">Seleccione un rubro...</option>
                                                        <?php foreach ($rubros as $rubro): ?>
                                                            <option value="<?= $rubro['id'] ?>" <?= $prospecto['rubro_id'] == $rubro['id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($rubro['nombre']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="email" class="font-weight-bold text-primary">Email</label>
                                                    <input type="email" name="email" id="email" class="form-control" value="<?= htmlentities($prospecto['email'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="telefono" class="font-weight-bold text-primary">Teléfono</label>
                                                    <input type="text" name="telefono" id="telefono" class="form-control" value="<?= htmlentities($prospecto['telefono'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="ciudad" class="font-weight-bold text-primary">Ciudad</label>
                                                    <select name="ciudad" id="ciudad" class="form-control" required>
                                                        <option value="">Seleccione una ciudad...</option>
                                                        <?php foreach ($ciudades as $ciudad): ?>
                                                            <option value="<?= htmlentities($ciudad['nombre']) ?>" <?= $prospecto['ciudad'] === $ciudad['nombre'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($ciudad['nombre']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label for="direccion" class="font-weight-bold text-primary">Dirección</label>
                                                    <input type="text" name="direccion" id="direccion" class="form-control" value="<?= htmlentities($prospecto['direccion'] ?? '') ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fuente_contacto" class="font-weight-bold text-primary">Fuente de Contacto <span class="text-danger">*</span></label>
                                                    <select name="fuente_contacto" id="fuente_contacto" class="form-control" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Referido de Clientes" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referido de Clientes' ? 'selected' : '' ?>>Referido de Clientes</option>
                                                        <option value="Website" <?= ($prospecto['fuente_contacto'] ?? '') === 'Website' ? 'selected' : '' ?>>Website</option>
                                                        <option value="Redes Sociales" <?= ($prospecto['fuente_contacto'] ?? '') === 'Redes Sociales' ? 'selected' : '' ?>>Redes Sociales</option>
                                                        <option value="Evento" <?= ($prospecto['fuente_contacto'] ?? '') === 'Evento' ? 'selected' : '' ?>>Evento</option>
                                                        <option value="Cold Call" <?= ($prospecto['fuente_contacto'] ?? '') === 'Cold Call' ? 'selected' : '' ?>>Cold Call</option>
                                                        <option value="Otro" <?= ($prospecto['fuente_contacto'] ?? '') === 'Otro' ? 'selected' : '' ?>>Otro</option>
                                                        <option value="Base de Datos" <?= ($prospecto['fuente_contacto'] ?? '') === 'Base de Datos' ? 'selected' : '' ?>>Base de Datos</option>
                                                        <option value="Cliente Antiguo" <?= ($prospecto['fuente_contacto'] ?? '') === 'Cliente Antiguo' ? 'selected' : '' ?>>Cliente Antiguo</option>
                                                        <option value="Desconocido" <?= ($prospecto['fuente_contacto'] ?? '') === 'Desconocido' ? 'selected' : '' ?>>Desconocido</option>
                                                        <option value="Referenciamiento BKM/Logistik" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referenciamiento BKM/Logistik' ? 'selected' : '' ?>>Referenciamiento BKM/Logistik</option>
                                                        <option value="Referido de Empleados" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referido de Empleados' ? 'selected' : '' ?>>Referido de Empleados</option>
                                                        <option value="Referido de Socios" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referido de Socios' ? 'selected' : '' ?>>Referido de Socios</option>
                                                        <option value="Referido de Terceros" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referido de Terceros' ? 'selected' : '' ?>>Referido de Terceros</option>
                                                        <option value="Referido" <?= ($prospecto['fuente_contacto'] ?? '') === 'Referido' ? 'selected' : '' ?>>Referido (histórico)</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4" id="empresa_referida_container" style="display: none;">
                                                <div class="form-group" id="empresa_referida_cliente_block" style="display: none;">
                                                    <label for="empresa_referida" class="font-weight-bold text-primary">Empresa que Refirió</label>
                                                    <select name="empresa_referida" id="empresa_referida" class="form-control">
                                                        <option value="">Seleccione la empresa...</option>
                                                        <?php foreach ($clientes_referencia as $cliente): ?>
                                                            <option value="<?= htmlentities($cliente['nombre']) ?>" <?= ($prospecto['empresa_referida'] ?? '') === $cliente['nombre'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($cliente['nombre']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="form-group" id="empresa_referida_empleado_block" style="display: none;">
                                                    <label for="empresa_referida_empleado" class="font-weight-bold text-primary">Empleado que Refirió</label>
                                                    <select name="empresa_referida_empleado" id="empresa_referida_empleado" class="form-control">
                                                        <option value="">Seleccione el empleado...</option>
                                                        <?php foreach ($usuarios_referidos as $usr): ?>
                                                            <?php
                                                            $activo_raw = $usr['activo'] ?? null;
                                                            $usr_activo = $activo_raw === null || (int) $activo_raw === 1;
                                                            $sufijo_estado = $usr_activo ? '' : ' — Inactivo';
                                                            ?>
                                                            <option value="<?= htmlentities($usr['name']) ?>" <?= ($prospecto['empresa_referida'] ?? '') === $usr['name'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($usr['name']) ?> (<?= htmlentities($usr['rol'] ?? '') ?>)<?= htmlentities($sufijo_estado) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="form-group" id="empresa_referida_texto_block" style="display: none;">
                                                    <label for="empresa_referida_texto" class="font-weight-bold text-primary" id="empresa_referida_texto_label">Referido</label>
                                                    <input type="text" name="empresa_referida_texto" id="empresa_referida_texto" class="form-control" maxlength="255" placeholder="Nombre u organización que refirió" value="<?= htmlentities($prospecto['empresa_referida'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_contacto" class="font-weight-bold text-primary">Fecha de Contacto</label>
                                                    <input type="date" name="fecha_contacto" id="fecha_contacto" class="form-control" value="<?= htmlentities($prospecto['fecha_contacto'] ?? date('Y-m-d')) ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="estado" class="font-weight-bold text-primary">Estado</label>
                                                    <select name="estado" id="estado" class="form-control">
                                                        <option value="Nuevo" <?= $prospecto['estado'] === 'Nuevo' ? 'selected' : '' ?>>Nuevo</option>
                                                        <option value="Contactado" <?= $prospecto['estado'] === 'Contactado' ? 'selected' : '' ?>>Contactado</option>
                                                        <option value="Calificado" <?= $prospecto['estado'] === 'Calificado' ? 'selected' : '' ?>>Calificado</option>
                                                        <option value="Descartado" <?= $prospecto['estado'] === 'Descartado' ? 'selected' : '' ?>>Descartado</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="probabilidad_conversion" class="font-weight-bold text-primary">Probabilidad de Conversión (%)</label>
                                                    <input type="number" name="probabilidad_conversion" id="probabilidad_conversion" class="form-control" min="0" max="100" value="<?= htmlentities($prospecto['probabilidad_conversion'] ?? 0) ?>" readonly>
                                                    <small class="form-text text-muted">Calculada automáticamente según los datos ingresados en Prioridad y Etapa de Venta</small>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="valor_estimado" class="font-weight-bold text-primary">Valor Estimado (₲)</label>
                                                    <input type="text" id="valor_estimado_display" class="form-control" placeholder="0" value="<?= number_format($prospecto['valor_estimado'] ?? 0, 0, ',', '.') ?>">
                                                    <input type="hidden" name="valor_estimado" id="valor_estimado">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="notas" class="font-weight-bold text-primary">Notas</label>
                                                    <textarea name="notas" id="notas" class="form-control" rows="4" placeholder="Información adicional sobre el prospecto..."><?= htmlentities($prospecto['notas'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Nuevos campos adicionales -->
                                        <hr class="my-4">
                                        <h5 class="text-primary mb-3"><i class="fas fa-chart-line"></i> Información de Seguimiento</h5>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="resumen" class="font-weight-bold text-primary">Resumen</label>
                                                    <textarea name="resumen" id="resumen" class="form-control" rows="3" placeholder="Resumen de la situación actual del prospecto..."><?= htmlentities($prospecto['resumen'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="recomendacion" class="font-weight-bold text-primary">Recomendación</label>
                                                    <textarea name="recomendacion" id="recomendacion" class="form-control" rows="3" placeholder="Recomendaciones para el seguimiento..."><?= htmlentities($prospecto['recomendacion'] ?? '') ?></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Servicios de Interés -->
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios de Interés *</label>
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <h6 class="mb-0"><i class="fas fa-layer-group"></i> Selección de Servicios</h6>
                                                                <button type="button" class="btn btn-sm btn-primary" id="agregarCategoria">
                                                                    <i class="fas fa-plus"></i> Agregar Categoría
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <!-- Pestañas de categorías -->
                                                            <ul class="nav nav-tabs" id="categoriasTabs" role="tablist">
                                                                <li class="nav-item">
                                                                    <a class="nav-link active" id="instrucciones-tab" data-toggle="tab" href="#instrucciones" role="tab">
                                                                        <i class="fas fa-info-circle"></i> Instrucciones
                                                                    </a>
                                                                </li>
                                                            </ul>
                                                            
                                                            <!-- Contenido de las pestañas -->
                                                            <div class="tab-content" id="categoriasTabContent">
                                                                <div class="tab-pane fade show active" id="instrucciones" role="tabpanel">
                                                                    <div class="alert alert-info mt-3">
                                                                        <h6><i class="fas fa-lightbulb"></i> Cómo seleccionar servicios:</h6>
                                                                        <ol class="mb-0">
                                                                            <li>Haz clic en "Agregar Categoría" para seleccionar una rama de servicios</li>
                                                                            <li>Selecciona los servicios que necesites de esa categoría</li>
                                                                            <li>Repite el proceso para agregar más categorías</li>
                                                                            <li>Todos los servicios seleccionados aparecerán en el panel de la derecha</li>
                                                                        </ol>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Servicios Seleccionados -->
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="font-weight-bold text-primary">Servicios Seleccionados</label>
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h6 class="mb-0"><i class="fas fa-check-circle"></i> Servicios Elegidos</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div id="serviciosSeleccionados" class="alert alert-info">
                                                                <?php if (empty($servicios_existentes)): ?>
                                                                    <i class="fas fa-info-circle"></i> No hay servicios seleccionados
                                                                <?php else: ?>
                                                                    <?php foreach ($servicios_existentes as $sx): ?>
                                                                        <div class="mb-1">
                                                                            <span class="badge badge-primary"><?= htmlentities($sx['servicio_nombre']) ?></span>
                                                                            <input type="hidden" name="servicios[]" value="<?= (int) $sx['servicio_id'] ?>">
                                                                        </div>
                                                                    <?php endforeach; ?>
                                                                <?php endif; ?>
                                                            </div>
                                                            <input type="hidden" id="servicios_existentes" value="<?= htmlentities(json_encode($servicios_existentes)) ?>">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="fecha_proximo_contacto" class="font-weight-bold text-primary">Próximo Contacto</label>
                                                    <input type="date" name="fecha_proximo_contacto" id="fecha_proximo_contacto" class="form-control" value="<?= htmlentities($prospecto['fecha_proximo_contacto'] ?? '') ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="prioridad" class="font-weight-bold text-primary">Prioridad</label>
                                                    <select name="prioridad" id="prioridad" class="form-control">
                                                        <option value="Baja" <?= $prospecto['prioridad'] === 'Baja' ? 'selected' : '' ?>>Baja</option>
                                                        <option value="Media" <?= $prospecto['prioridad'] === 'Media' ? 'selected' : '' ?>>Media</option>
                                                        <option value="Alta" <?= $prospecto['prioridad'] === 'Alta' ? 'selected' : '' ?>>Alta</option>
                                                        <option value="Crítica" <?= $prospecto['prioridad'] === 'Crítica' ? 'selected' : '' ?>>Crítica</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="responsable_id" class="font-weight-bold text-primary">Responsable</label>
                                                    <select name="responsable_id" id="responsable_id" class="form-control">
                                                        <option value="">Seleccione un responsable...</option>
                                                        <?php foreach ($usuarios as $usuario): ?>
                                                            <option value="<?= $usuario['id'] ?>" <?= $prospecto['responsable_id'] == $usuario['id'] ? 'selected' : '' ?>>
                                                                <?= htmlentities($usuario['name']) ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="etapa_venta_display" class="font-weight-bold text-primary">Etapa de venta</label>
                                                    <small class="d-block text-muted mb-1">Se define automáticamente según el <strong>estado</strong> del prospecto.</small>
                                                    <input type="hidden" name="etapa_venta" id="etapa_venta" value="<?= htmlentities($etapa_desde_estado) ?>">
                                                    <select id="etapa_venta_display" class="form-control" disabled title="Derivado del estado">
                                                        <option value="Prospección" <?= $etapa_desde_estado === 'Prospección' ? 'selected' : '' ?>>Prospección</option>
                                                        <option value="Calificación" <?= $etapa_desde_estado === 'Calificación' ? 'selected' : '' ?>>Calificación</option>
                                                        <option value="Propuesta" <?= $etapa_desde_estado === 'Propuesta' ? 'selected' : '' ?>>Propuesta</option>
                                                        <option value="Cierre" <?= $etapa_desde_estado === 'Cierre' ? 'selected' : '' ?>>Cierre</option>
                                                        <option value="Perdida" <?= $etapa_desde_estado === 'Perdida' ? 'selected' : '' ?>>Pérdida</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <?php
                                        $contactos_titulo = 'Contactos del Prospecto';
                                        include 'components/contactos_formulario.php';
                                        ?>

                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary btn-lg">
                                                    <i class="fas fa-save"></i> <?= $modoEdicion ? 'Actualizar Prospecto' : 'Guardar Prospecto' ?>
                                                </button>
                                                <a href="<?= ProspectoRoutes::dashboard() ?>" class="btn btn-secondary btn-lg ml-2">
                                                    <i class="fas fa-times"></i> Cancelar
                                                </a>
                                            </div>
                                        </div>
                                    </form>
