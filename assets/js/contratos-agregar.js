const contratoAgregarDatos=JSON.parse(document.getElementById('contratoAgregarDatos').textContent||'{}');
// Gestión del sistema de pestañas de categorías
var categoriasAgregadas = [];
var serviciosSeleccionados = {};

// Cargar servicios de la oportunidad si existen

$(document).ready(function() {
    // Cargar servicios de la oportunidad en serviciosSeleccionados
    cargarServiciosOportunidad();
});

function cargarServiciosOportunidad() {
    const servicios = contratoAgregarDatos.serviciosOportunidad || [];
    
    // Agrupar servicios por categoría (asumiendo que todos van en una categoría temporal)
    serviciosSeleccionados['oportunidad'] = servicios.map(function(s) {
        return { id: s.id, nombre: s.nombre };
    });
    
    // Actualizar display
    actualizarServiciosSeleccionados();
}


// Agregar nueva categoría
$('#agregarCategoria').on('click', function() {
    mostrarModalCategoria();
});

function mostrarModalCategoria() {
    // Crear modal dinámicamente
    var modalHtml = `
        <div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Seleccionar Categoría</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="categoriaSelect">Categoría:</label>
                            <select class="form-control" id="categoriaSelect">
                                <option value="">Seleccione una categoría...</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="confirmarCategoria">Agregar</button>
                    </div>
                </div>
            </div>
        </div>
    `;

    // Remover modal anterior si existe
    $('#modalCategoria').remove();
    $('body').append(modalHtml);

    // Cargar categorías disponibles
    cargarCategoriasDisponibles();

    // Mostrar modal
    $('#modalCategoria').modal('show');
}

function cargarCategoriasDisponibles() {
    $.ajax({
        url: 'catalogos/categorias/disponibles',
        type: 'GET',
        success: function(response) {
            $('#categoriaSelect').html(response);
        },
        error: function() {
            $('#categoriaSelect').html('<option value="">Error al cargar categorías</option>');
        }
    });
}

// Confirmar selección de categoría
$(document).on('click', '#confirmarCategoria', function() {
    var categoriaId = $('#categoriaSelect').val();
    var categoriaNombre = $('#categoriaSelect option:selected').text();

    if (!categoriaId) {
        alert('Debe seleccionar una categoría');
        return;
    }

    if (categoriasAgregadas.includes(categoriaId)) {
        alert('Esta categoría ya ha sido agregada');
        return;
    }

    agregarCategoria(categoriaId, categoriaNombre);
    $('#modalCategoria').modal('hide');
});

function agregarCategoria(categoriaId, categoriaNombre) {
    categoriasAgregadas.push(categoriaId);
    serviciosSeleccionados[categoriaId] = [];

    // Crear pestaña
    var tabId = 'categoria-' + categoriaId;
    var tabHtml = `
        <li class="nav-item">
            <a class="nav-link" id="${tabId}-tab" data-toggle="tab" href="#${tabId}" role="tab">
                <i class="fas fa-tag mr-1"></i>${categoriaNombre}
                <button type="button" class="btn btn-sm btn-danger ml-2 eliminar-categoria" data-categoria="${categoriaId}" title="Eliminar categoría">
                    <i class="fas fa-times"></i>
                </button>
            </a>
        </li>
    `;

    // Crear contenido de pestaña
    var contentHtml = `
        <div class="tab-pane fade" id="${tabId}" role="tabpanel">
            <div class="mt-3">
                <h6>Servicios de ${categoriaNombre}</h6>
                <select class="form-control servicios-select" data-categoria="${categoriaId}" multiple size="8">
                    <option value="">Cargando servicios...</option>
                </select>
                <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Mantén presionado Ctrl (Cmd en Mac) para seleccionar múltiples servicios
                </small>
            </div>
        </div>
    `;

    // Agregar pestaña y contenido
    $('#categoriasTabs').append(tabHtml);
    $('#categoriasTabContent').append(contentHtml);

    // Cargar servicios de la categoría
    cargarServiciosCategoria(categoriaId);

    // Hacer activa la nueva pestaña
    $('#' + tabId + '-tab').tab('show');
}

function cargarServiciosCategoria(categoriaId) {
    $.ajax({
        url: 'catalogos/servicios/por-categoria',
        type: 'GET',
        data: { categoria_id: categoriaId },
        success: function(response) {
            $('.servicios-select[data-categoria="' + categoriaId + '"]').html(response);
        },
        error: function() {
            $('.servicios-select[data-categoria="' + categoriaId + '"]').html('<option value="">Error al cargar servicios</option>');
        }
    });
}

// Eliminar categoría
$(document).on('click', '.eliminar-categoria', function() {
    var categoriaId = $(this).data('categoria');
    var categoriaNombre = $(this).closest('.nav-link').find('i.fa-tag').next().text().trim();
    
    if (confirm('¿Está seguro de que desea eliminar la categoría "' + categoriaNombre + '" y todos sus servicios seleccionados?')) {
        // Remover pestaña y contenido
        var tabId = 'categoria-' + categoriaId;
        $('#' + tabId + '-tab').remove();
        $('#' + tabId).remove();
        
        // Remover de arrays
        var index = categoriasAgregadas.indexOf(categoriaId);
        if (index > -1) {
            categoriasAgregadas.splice(index, 1);
        }
        delete serviciosSeleccionados[categoriaId];
        
        // Actualizar servicios seleccionados
        actualizarServiciosSeleccionados();
        
        // Si no hay más categorías, mostrar instrucciones
        if (categoriasAgregadas.length === 0) {
            $('#instrucciones-tab').tab('show');
        }
    }
});

// Manejar selección de servicios
$(document).on('change', '.servicios-select', function() {
    var categoriaId = $(this).data('categoria');
    var servicios = [];
    
    $(this).find('option:selected').each(function() {
        if ($(this).val()) {
            servicios.push({
                id: $(this).val(),
                nombre: $(this).text()
            });
        }
    });
    
    serviciosSeleccionados[categoriaId] = servicios;
    actualizarServiciosSeleccionados();
});

function actualizarServiciosSeleccionados() {
    const contenedor = document.getElementById('servicios_seleccionados');
    let todosLosServicios = [];
    
    // Consolidar todos los servicios seleccionados
    Object.keys(serviciosSeleccionados).forEach(categoriaId => {
        serviciosSeleccionados[categoriaId].forEach(servicio => {
            todosLosServicios.push(servicio);
        });
    });
    
    if (todosLosServicios.length === 0) {
        contenedor.innerHTML = '<span class="text-muted">Ningún servicio seleccionado</span>';
        $('#total_servicios').text('0');
        return;
    }
    
    let html = '';
    todosLosServicios.forEach((servicio, index) => {
        html += `<div class="mb-1">
                    <span class="badge badge-primary">${servicio.nombre}</span>
                    <input type="hidden" name="servicios[]" value="${servicio.id}">
                    ${index < todosLosServicios.length - 1 ? '<br>' : ''}
                  </div>`;
    });
    
    contenedor.innerHTML = html;
    $('#total_servicios').text(todosLosServicios.length);
    actualizarVistaPreviaNumeroContrato();
}

function obtenerIdsServiciosSeleccionados() {
    var ids = [];
    Object.keys(serviciosSeleccionados).forEach(function (key) {
        serviciosSeleccionados[key].forEach(function (s) {
            if (s.id) {
                ids.push(s.id);
            }
        });
    });
    return ids;
}

function actualizarVistaPreviaNumeroContrato() {
    var ejercicio = parseInt(document.getElementById('ejercicio_contrato').value, 10) || new Date().getFullYear();
    var areaNegocio = document.getElementById('area_negocio').value;
    var $input = $('#numero_contrato');

    if (!areaNegocio) {
        $input.val('');
        $input.attr('placeholder', 'Seleccione un área de negocio…');
        return;
    }

    var params = new URLSearchParams();
    params.set('ejercicio', String(ejercicio));
    params.set('area_negocio', areaNegocio);

    fetch('/contratos/numero/preview?' + params.toString())
        .then(function (r) { return r.json(); })
        .then(function (data) {
            if (data.success) {
                $input.val(data.numero_contrato);
            }
        })
        .catch(function () { /* silencioso */ });
}

$(document).ready(function () {
    $('#ejercicio_contrato, #area_negocio').on('change input', actualizarVistaPreviaNumeroContrato);
    actualizarVistaPreviaNumeroContrato();
});

// Validación del formulario
$('#contratoForm').on('submit', function(e) {
    var totalServicios = Object.values(serviciosSeleccionados).reduce((total, servicios) => total + servicios.length, 0);
    
    if (totalServicios === 0) {
        e.preventDefault();
        alert('Debe seleccionar al menos un servicio');
        return false;
    }
});

// Gestión de monedas duales
document.getElementById('moneda').addEventListener('change', function() {
    const moneda = this.value;
    const simboloMoneda = document.getElementById('simbolo_moneda');
    const tipoCambioGroup = document.getElementById('tipo_cambio_group');
    const valorEquivalenteGroup = document.getElementById('valor_equivalente_group');
    
    if (moneda === 'USD') {
        simboloMoneda.textContent = '$';
        tipoCambioGroup.style.display = 'block';
        valorEquivalenteGroup.style.display = 'block';
        calcularValorEquivalente();
    } else {
        simboloMoneda.textContent = '₲';
        tipoCambioGroup.style.display = 'none';
        valorEquivalenteGroup.style.display = 'none';
        document.getElementById('valor_equivalente').value = '';
    }
});

// Formatear valor contratado con puntos de miles
document.getElementById('valor_contratado_display').addEventListener('input', function(e) {
    let valor = e.target.value.replace(/[^\d]/g, ''); // Solo números
    
    if (valor) {
        // Formatear con puntos de miles
        valor = parseInt(valor).toLocaleString('es-PY');
        e.target.value = valor;
        
        // Actualizar campo hidden con valor sin formato
        document.getElementById('valor_contratado').value = valor.replace(/[^\d]/g, '');
    } else {
        document.getElementById('valor_contratado').value = '';
    }
    
    // Calcular valor equivalente
    calcularValorEquivalente();
});

document.getElementById('tipo_cambio').addEventListener('input', calcularValorEquivalente);

function calcularValorEquivalente() {
    const moneda = document.getElementById('moneda').value;
    const valor = parseFloat(document.getElementById('valor_contratado_display').value.replace(/[^\d]/g, '')) || 0;
    const tipoCambio = parseFloat(document.getElementById('tipo_cambio').value) || 7000;
    const valorEquivalente = document.getElementById('valor_equivalente');
    
    if (moneda === 'USD' && valor > 0 && tipoCambio > 0) {
        const equivalente = valor * tipoCambio;
        valorEquivalente.value = equivalente.toLocaleString('es-PY', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        });
    } else {
        valorEquivalente.value = '';
    }
}

// Gestión del equipo asignado
document.getElementById('equipo_asignado').addEventListener('change', function() {
    actualizarUsuariosSeleccionados();
});

function actualizarUsuariosSeleccionados() {
    const select = document.getElementById('equipo_asignado');
    const contenedor = document.getElementById('usuarios_seleccionados');
    const seleccionados = Array.from(select.selectedOptions);
    
    if (seleccionados.length === 0) {
        contenedor.innerHTML = '<span class="text-muted">Ningún usuario seleccionado</span>';
        return;
    }
    
    let html = '';
    seleccionados.forEach((option, index) => {
        html += `<div class="mb-1">
                    <span class="badge badge-primary">${option.text}</span>
                    ${index < seleccionados.length - 1 ? '<br>' : ''}
                  </div>`;
    });
    
    contenedor.innerHTML = html;
}

// Inicializar al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    actualizarUsuariosSeleccionados();
    
    // Inicializar campos de moneda
    const moneda = document.getElementById('moneda').value;
    if (moneda === 'USD') {
        document.getElementById('tipo_cambio_group').style.display = 'block';
        document.getElementById('valor_equivalente_group').style.display = 'block';
        calcularValorEquivalente();
    }
    
    // Inicializar campo hidden del valor contratado
    const valorDisplay = document.getElementById('valor_contratado_display').value;
    if (valorDisplay) {
        document.getElementById('valor_contratado').value = valorDisplay.replace(/[^\d]/g, '');
    }
});
