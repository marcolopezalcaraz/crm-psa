<?php
// Modales de búsqueda y edición del registro de actividad.
?>
     <!-- Modal Buscador de Actividades -->
     <div class="modal fade activity-picker-modal" id="modalBuscadorActividadesEdicion" tabindex="-1" role="dialog" aria-labelledby="modalBuscadorActividadesEdicionLabel" aria-hidden="true" data-backdrop="false" data-keyboard="true" style="z-index: 1065;">
         <div class="modal-dialog modal-lg" role="document">
             <div class="modal-content">
                 <div class="modal-header activity-picker-modal__header">
                     <div class="activity-picker-modal__heading"><span class="activity-picker-modal__title-icon"><i class="fas fa-tasks"></i></span><div><h5 class="modal-title" id="modalBuscadorActividadesEdicionLabel">Seleccionar actividad</h5><small>Filtrá el catálogo y elegí una actividad para continuar.</small></div></div>
                     <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                         <span aria-hidden="true">&times;</span>
                     </button>
                 </div>
                 <div class="modal-body p-0">
                     <div class="activity-picker-modal__filters">
                     <!-- Filtro por departamento -->
                     <div class="row mb-3">
                         <div class="col-md-6">
                             <label for="modal_departamento_id">Departamento</label>
                             <select id="modal_departamento_id" class="form-control">
                                 <option value="">Todos los departamentos</option>
                                 <?php foreach ($departamentos as $departamento): ?>
                                     <option value="<?= $departamento['id'] ?>"><?= htmlentities($departamento['nombre']) ?></option>
                                 <?php endforeach; ?>
                             </select>
                         </div>
                         <div class="col-md-6">
                             <label for="modal_activity_search">Descripción de la actividad</label>
                             <div class="activity-picker-modal__search"><i class="fas fa-search"></i><input type="text" id="modal_activity_search" class="form-control" placeholder="Escribí para filtrar actividades..." autocomplete="off"></div>
                         </div>
                     </div></div>
                     
                     <!-- Lista de actividades -->
                     <div class="activity-picker-modal__results">
                         <div class="activity-picker-modal__results-header"><div><strong>Actividades disponibles</strong><small>Hacé clic en una fila para seleccionarla.</small></div><span class="js-picker-result-count" aria-live="polite">Cargando…</span></div>
                     <div class="row">
                         <div class="col-12">
                             <div id="modal_actividades_list" class="list-group activity-picker-modal__list">
                                 <!-- Las actividades se cargarán aquí dinámicamente -->
                             </div>
                         </div>
                     </div></div>
                 </div>
                 <div class="modal-footer activity-picker-modal__footer">
                     <button type="button" class="btn activity-picker-modal__cancel" data-dismiss="modal">
                         <i class="fas fa-times"></i> Cancelar
                     </button>
                 </div>
             </div>
         </div>
     </div>

     <!-- Modal Buscador de Clientes (data-backdrop=false evita doble backdrop con modales anidados) -->
     <div class="modal fade activity-picker-modal" id="modalBuscadorClientesEdicion" tabindex="-1" role="dialog" aria-labelledby="modalBuscadorClientesEdicionLabel" aria-hidden="true" data-backdrop="false" data-keyboard="true" style="z-index: 1065;">
         <div class="modal-dialog modal-lg" role="document">
             <div class="modal-content">
                 <div class="modal-header activity-picker-modal__header">
                     <div class="activity-picker-modal__heading"><span class="activity-picker-modal__title-icon"><i class="fas fa-users"></i></span><div><h5 class="modal-title" id="modalBuscadorClientesEdicionLabel">Seleccionar cliente</h5><small>Buscá por razón social y elegí un cliente para continuar.</small></div></div>
                     <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                         <span aria-hidden="true">&times;</span>
                     </button>
                 </div>
                 <div class="modal-body p-0">
                     <div class="activity-picker-modal__filters">
                     <!-- Búsqueda de clientes -->
                     <div class="row mb-3">
                         <div class="col-md-12">
                             <label for="modal_client_search">Nombre o razón social</label>
                             <div class="activity-picker-modal__search"><i class="fas fa-search"></i><input type="text" id="modal_client_search" class="form-control" placeholder="Escribí para filtrar clientes..." autocomplete="off"></div>
                         </div>
                     </div></div>
                     
                     <!-- Lista de clientes -->
                     <div class="activity-picker-modal__results">
                         <div class="activity-picker-modal__results-header"><div><strong>Clientes disponibles</strong><small>Hacé clic en una fila para seleccionarla.</small></div><span class="js-picker-result-count" aria-live="polite">Cargando…</span></div>
                     <div class="row">
                         <div class="col-12">
                             <div id="modal_clientes_list" class="list-group activity-picker-modal__list">
                                 <!-- Los clientes se cargarán aquí dinámicamente -->
                             </div>
                         </div>
                     </div></div>
                 </div>
                 <div class="modal-footer activity-picker-modal__footer">
                     <button type="button" class="btn activity-picker-modal__cancel" data-dismiss="modal">
                         <i class="fas fa-times"></i> Cancelar
                     </button>
                 </div>
             </div>
         </div>
     </div>

     <!-- Modal Editar Actividad -->
     <div class="modal fade" id="modalEditarActividad" tabindex="-1" role="dialog" aria-labelledby="modalEditarActividadLabel" aria-hidden="true">
         <div class="modal-dialog modal-lg" role="document">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="modalEditarActividadLabel">
                         <i class="fas fa-edit text-warning"></i> Editar Actividad
                     </h5>
                     <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                         <span aria-hidden="true">&times;</span>
                     </button>
                 </div>
                 <form action="<?= ActividadRoutes::perfil() ?>" method="POST" data-manage-submit-state>
                     <input type="hidden" name="action" value="editar_actividad">
                     <input type="hidden" name="actividad_id" id="edit_actividad_id">
                     <input type="hidden" name="tipo_registro" id="edit_tipo_registro" value="general">
                     <input type="hidden" name="contrato_id" id="edit_contrato_id">
                     <div class="modal-body">
                         <div class="form-group">
                             <label for="edit_contrato_asignacion_id" class="font-weight-bold text-primary">Ejecución / Contrato</label>
                             <select name="contrato_asignacion_id" id="edit_contrato_asignacion_id" class="form-control">
                                 <option value="">Actividad general (sin contrato)</option>
                             </select>
                             <small class="form-text text-muted">Puede corregir si la actividad debía contabilizarse en una ejecución o si fue vinculada por error.</small>
                         </div>
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_fecha_actividad" class="font-weight-bold text-primary">Fecha de Actividad *</label>
                                     <input type="date" name="fecha_actividad" id="edit_fecha_actividad" class="form-control" value="<?= $hoy ?>" required <?= $solo_fecha_hoy ? 'readonly' : '' ?>>
                                     <small class="form-text text-muted"><?= $solo_fecha_hoy ? 'Solo se permite editar actividades del día de hoy.' : 'Puedes editar actividades de cualquier fecha.' ?></small>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_cliente_search" class="font-weight-bold text-primary">Buscar Cliente *</label>
                                     <div class="input-group">
                                         <input type="text" id="edit_cliente_search" class="form-control" autocomplete="off">
                                         <div class="input-group-append">
                                             <button class="btn btn-outline-primary" type="button" id="open_edit_client_modal" data-toggle="modal" data-target="#modalBuscadorClientesEdicion">
                                                 <i class="fas fa-search"></i>
                                             </button>
                                             <button class="btn btn-outline-secondary" type="button" id="clear_edit_client_search">
                                                 <i class="fas fa-times"></i>
                                             </button>
                                         </div>
                                     </div>
                                     <input type="hidden" name="cliente_id" id="edit_cliente_id" required>
                                     <div id="edit_clientes_results" class="list-group mt-2" style="max-height: 200px; overflow-y: auto; display: none;"></div>
                                     <small class="form-text text-muted">Escriba para buscar clientes o haga clic en la lupa para ver todos los clientes.</small>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_departamento_id" class="font-weight-bold text-primary">Departamento *</label>
                                     <select name="departamento_id" id="edit_departamento_id" class="form-control" required>
                                         <option value="">Seleccione un departamento</option>
                                         <?php foreach ($departamentos as $departamento): ?>
                                             <option value="<?= $departamento['id'] ?>"><?= htmlentities($departamento['nombre']) ?></option>
                                         <?php endforeach; ?>
                                     </select>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_actividad_search" class="font-weight-bold text-primary">Buscar Actividad *</label>
                                     <div class="input-group">
                                         <input type="text" id="edit_actividad_search" class="form-control" autocomplete="off">
                                         <div class="input-group-append">
                                             <button class="btn btn-outline-primary" type="button" id="open_edit_activity_modal" data-toggle="modal" data-target="#modalBuscadorActividadesEdicion">
                                                 <i class="fas fa-search"></i>
                                             </button>
                                             <button class="btn btn-outline-secondary" type="button" id="clear_edit_search">
                                                 <i class="fas fa-times"></i>
                                             </button>
                                         </div>
                                     </div>
                                     <input type="hidden" name="actividad_id_form" id="edit_actividad_id_form" required>
                                     <div id="edit_actividades_results" class="list-group mt-2" style="max-height: 200px; overflow-y: auto; display: none;"></div>
                                     <small class="form-text text-muted">Escriba para buscar actividades o haga clic en la lupa para ver todas las actividades.</small>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_ejercicio_anio" class="font-weight-bold text-primary">Ejercicio/Año</label>
                                     <input type="text" name="ejercicio_anio" id="edit_ejercicio_anio" class="form-control">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_mes" class="font-weight-bold text-primary">Mes (opcional)</label>
                                     <input type="text" name="mes" id="edit_mes" class="form-control">
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_hora_inicio" class="font-weight-bold text-primary">Hora de Inicio *</label>
                                     <input type="time" name="hora_inicio" id="edit_hora_inicio" class="form-control" required>
                                     <small class="form-text text-muted">Para horas extras: solo entre 17:31 y 00:00</small>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="edit_hora_fin" class="font-weight-bold text-primary">Hora de Fin *</label>
                                     <input type="time" name="hora_fin" id="edit_hora_fin" class="form-control" required>
                                     <small class="form-text text-muted">Para horas extras: solo entre 17:31 y 00:00</small>
                                 </div>
                             </div>
                         </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="edit_comentario_adicional" class="font-weight-bold text-primary">Comentario Adicional</label>
                                    <textarea name="comentario_adicional" id="edit_comentario_adicional" class="form-control" rows="4"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label for="edit_enlace" class="font-weight-bold text-primary">Enlace (opcional)</label>
                                    <input type="url" name="enlace" id="edit_enlace" class="form-control" placeholder="https://ejemplo.com/...">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times"></i> Cancelar
                        </button>
                        <button type="submit" class="btn btn-warning" id="btnActualizarActividad">
                             <i class="fas fa-save"></i> Actualizar Actividad
                         </button>
                     </div>
                 </form>
             </div>
         </div>
     </div>
