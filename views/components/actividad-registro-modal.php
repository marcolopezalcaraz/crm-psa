<?php $actividadRegistroAction = class_exists('ActividadRoutes') ? ActividadRoutes::registrar() : 'registrar-actividad.php'; ?>
<div class="modal fade" id="modalRegistroUnificado" tabindex="-1" role="dialog" aria-labelledby="modalRegistroUnificadoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header activity-picker-modal__header">
                <div class="activity-picker-modal__heading">
                    <span class="activity-picker-modal__title-icon"><i class="fas fa-plus" aria-hidden="true"></i></span>
                    <div>
                        <h5 class="modal-title" id="modalRegistroUnificadoLabel">Registrar nueva actividad</h5>
                        <small>Completá los datos de la actividad y registrá las horas trabajadas.</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <form id="formRegistroUnificado" action="<?= htmlspecialchars($actividadRegistroAction, ENT_QUOTES, 'UTF-8') ?>" method="post">
                <input type="hidden" name="ajax" value="1">
                <input type="hidden" name="tipo_registro" id="aru_tipo_registro" value="general">
                <input type="hidden" name="contrato_asignacion_id" id="aru_asignacion_id">
                <input type="hidden" name="contrato_id" id="aru_contrato_id">
                <div class="modal-body">
                    <div id="aru_alerta" class="alert alert-danger" style="display:none"></div>
                    <div class="d-flex justify-content-between align-items-center mb-3 px-2 py-2 rounded" style="background:#f8f9fc;border:1px solid #e3e6f0">
                        <span><i class="fas fa-tasks text-primary"></i> Actividades hoy: <strong id="aru_actividades_hoy">0</strong></span>
                        <span><i class="fas fa-clock text-primary"></i> Horas cargadas hoy: <strong id="aru_horas_hoy">0h 0m</strong></span>
                    </div>
                    <div class="form-group" id="aru_ejecucion_grupo">
                        <label for="aru_ejecucion" class="font-weight-bold text-primary">Ejecución / Contrato</label>
                        <select id="aru_ejecucion" class="form-control"><option value="">Actividad general (sin contrato)</option></select>
                        <small class="form-text text-muted">Solo se muestran las ejecuciones cuyo período incluye la fecha de hoy.</small>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group">
                            <label for="aru_fecha" class="font-weight-bold text-primary">Fecha de Actividad *</label>
                            <input type="date" name="fecha_actividad" id="aru_fecha" class="form-control" required>
                            <small class="form-text text-muted">Solo se permite registrar actividades para el día de hoy.</small>
                        </div></div>
                        <div class="col-md-6"><div class="form-group position-relative">
                            <label for="aru_cliente_buscar" class="font-weight-bold text-primary">Buscar Cliente *</label>
                            <div class="aru-search-box">
                                <button class="aru-search-icon" type="button" id="aru_ver_clientes" data-toggle="modal" data-target="#modalBuscadorClientesUnificado" aria-label="Ver clientes"><i class="fas fa-search"></i></button>
                                <input type="text" id="aru_cliente_buscar" class="form-control aru-search-input" autocomplete="off">
                                <button class="aru-search-clear" type="button" id="aru_limpiar_cliente" aria-label="Limpiar cliente" hidden><i class="fas fa-times"></i></button>
                            </div>
                            <input type="hidden" name="cliente_id" id="aru_cliente_id" required>
                            <div id="aru_clientes_resultados" class="list-group position-absolute w-100" style="z-index:1080;max-height:190px;overflow:auto;display:none"></div>
                            <small class="form-text text-muted">Escriba para buscar clientes o haga clic en la lupa para ver todos.</small>
                        </div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group"><label for="aru_departamento" class="font-weight-bold text-primary">Departamento *</label><select name="departamento_id" id="aru_departamento" class="form-control" required><option value="">Seleccione un departamento</option></select></div></div>
                        <div class="col-md-6"><div class="form-group position-relative">
                            <label for="aru_actividad_buscar" class="font-weight-bold text-primary">Buscar Actividad *</label>
                            <div class="aru-search-box">
                                <button class="aru-search-icon" type="button" id="aru_ver_actividades" data-toggle="modal" data-target="#modalBuscadorActividadesUnificado" aria-label="Ver actividades"><i class="fas fa-search"></i></button>
                                <input type="text" id="aru_actividad_buscar" class="form-control aru-search-input" autocomplete="off">
                                <button class="aru-search-clear" type="button" id="aru_limpiar_actividad" aria-label="Limpiar actividad" hidden><i class="fas fa-times"></i></button>
                            </div>
                            <input type="hidden" name="actividad_id" id="aru_actividad_id" required>
                            <div id="aru_actividades_resultados" class="list-group position-absolute w-100" style="z-index:1080;max-height:190px;overflow:auto;display:none"></div>
                            <small class="form-text text-muted">Escriba para buscar actividades o haga clic en la lupa para ver todas.</small>
                        </div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group"><label for="aru_ejercicio" class="font-weight-bold text-primary">Ejercicio/Año</label><input type="text" name="ejercicio_anio" id="aru_ejercicio" class="form-control"></div></div>
                        <div class="col-md-6"><div class="form-group">
                            <label for="aru_mes" class="font-weight-bold text-primary">Mes (opcional)</label>
                            <select name="mes" id="aru_mes" class="form-control">
                                <option value="">Seleccione un mes</option>
                                <?php foreach (['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'] as $mesActividad): ?>
                                    <option value="<?= $mesActividad ?>"><?= $mesActividad ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div></div>
                    </div>
                    <div class="row aru-time-row">
                        <div class="col-md-6"><div class="form-group"><label for="aru_inicio" class="font-weight-bold text-primary">Hora de Inicio *</label><input type="time" name="hora_inicio" id="aru_inicio" class="form-control" required><small class="form-text text-muted">Para horas extras: solo entre 17:31 y 00:00</small></div></div>
                        <div class="col-md-6"><div class="form-group"><label for="aru_fin" class="font-weight-bold text-primary">Hora de Fin *</label><input type="time" name="hora_fin" id="aru_fin" class="form-control" required><small class="form-text text-muted">Para horas extras: solo entre 17:31 y 00:00</small></div></div>
                    </div>
                    <div class="form-group"><label for="aru_comentario" class="font-weight-bold text-primary">Comentario Adicional</label><textarea name="comentario_adicional" id="aru_comentario" class="form-control" rows="4"></textarea></div>
                    <div class="form-group"><label for="aru_enlace" class="font-weight-bold text-primary">Enlace (opcional)</label><input type="url" name="enlace" id="aru_enlace" class="form-control" placeholder="https://ejemplo.com/..."></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn aru-btn-cancel" data-dismiss="modal"><i class="fas fa-times"></i> Cancelar</button><button type="submit" class="btn btn-primary" id="aru_guardar"><i class="fas fa-save"></i> Registrar Actividad</button></div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade activity-picker-modal" id="modalBuscadorClientesUnificado" tabindex="-1" role="dialog" aria-labelledby="modalBuscadorClientesUnificadoLabel" aria-hidden="true" data-backdrop="false" data-keyboard="true" style="z-index:1065">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header activity-picker-modal__header">
                <div class="activity-picker-modal__heading">
                    <span class="activity-picker-modal__title-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                    <div>
                        <h5 class="modal-title" id="modalBuscadorClientesUnificadoLabel">Seleccionar cliente</h5>
                        <small>Buscá por razón social y elegí un cliente para continuar.</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="activity-picker-modal__filters">
                    <div class="form-group mb-3">
                        <label for="aru_modal_cliente_buscar">Nombre o razón social</label>
                        <div class="activity-picker-modal__search">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="text" id="aru_modal_cliente_buscar" class="form-control" placeholder="Escribí para filtrar clientes..." autocomplete="off">
                        </div>
                    </div>
                </div>
                <div class="activity-picker-modal__results">
                    <div class="activity-picker-modal__results-header">
                        <div><strong>Clientes disponibles</strong><small>Hacé clic en una fila para seleccionarla.</small></div>
                        <span class="js-picker-result-count" aria-live="polite">Cargando…</span>
                    </div>
                    <div id="aru_modal_clientes_lista" class="list-group activity-picker-modal__list"></div>
                </div>
            </div>
            <div class="modal-footer activity-picker-modal__footer">
                <button type="button" class="btn activity-picker-modal__cancel" data-dismiss="modal"><i class="fas fa-times"></i> Cancelar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade activity-picker-modal" id="modalBuscadorActividadesUnificado" tabindex="-1" role="dialog" aria-labelledby="modalBuscadorActividadesUnificadoLabel" aria-hidden="true" data-backdrop="false" data-keyboard="true" style="z-index:1065">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header activity-picker-modal__header">
                <div class="activity-picker-modal__heading">
                    <span class="activity-picker-modal__title-icon"><i class="fas fa-tasks" aria-hidden="true"></i></span>
                    <div>
                        <h5 class="modal-title" id="modalBuscadorActividadesUnificadoLabel">Seleccionar actividad</h5>
                        <small>Filtrá el catálogo y elegí una actividad para continuar.</small>
                    </div>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body p-0">
                <div class="activity-picker-modal__filters">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="aru_modal_departamento">Departamento</label>
                            <select id="aru_modal_departamento" class="form-control"><option value="">Todos los departamentos</option></select>
                        </div>
                        <div class="col-md-6">
                            <label for="aru_modal_actividad_buscar">Descripción de la actividad</label>
                            <div class="activity-picker-modal__search">
                                <i class="fas fa-search" aria-hidden="true"></i>
                                <input type="text" id="aru_modal_actividad_buscar" class="form-control" placeholder="Escribí para filtrar actividades..." autocomplete="off">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="activity-picker-modal__results">
                    <div class="activity-picker-modal__results-header">
                        <div><strong>Actividades disponibles</strong><small>Hacé clic en una fila para seleccionarla.</small></div>
                        <span class="js-picker-result-count" aria-live="polite">Cargando…</span>
                    </div>
                    <div id="aru_modal_actividades_lista" class="list-group activity-picker-modal__list"></div>
                </div>
            </div>
            <div class="modal-footer activity-picker-modal__footer">
                <button type="button" class="btn activity-picker-modal__cancel" data-dismiss="modal"><i class="fas fa-times"></i> Cancelar</button>
            </div>
        </div>
    </div>
</div>
