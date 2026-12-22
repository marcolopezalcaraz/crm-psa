// Configuración global de DataTables (si está incluido)


// Función para formatear moneda en DataTables
function formatCurrencyDataTable(data, type, row) {
    if (type === 'display') {
        return formatCurrency(data);
    }
    return data;
}

// Función para formatear fecha en DataTables
function formatDateDataTable(data, type, row) {
    if (type === 'display' && data) {
        return formatDate(data);
    }
    return data;
}

// Función para mostrar estado con badge en DataTables
function formatStatusDataTable(data, type, row) {
    if (type === 'display') {
        const statusColors = {
            'Activo': 'success',
            'Inactivo': 'secondary',
            'Pendiente': 'warning',
            'Cancelado': 'danger',
            'Vencido': 'danger',
            'Nuevo': 'primary',
            'Contactado': 'info',
            'Calificado': 'success',
            'Descartado': 'secondary',
            'Convertido': 'success'
        };
        
        const color = statusColors[data] || 'secondary';
        return `<span class="badge badge-${color}">${data}</span>`;
    }
    return data;
}

// Función para exportar datos de DataTables
function exportTableData(table, format) {
    if (table && table.buttons) {
        table.button(format).trigger();
    }
}

// Función para refrescar DataTables
function refreshDataTable(table) {
    if (table) {
        table.ajax.reload(null, false);
    }
}

// Función para limpiar filtros de DataTables
function clearDataTableFilters(table) {
    if (table) {
        table.search('').columns().search('').draw();
    }
}

// Configuración de Chart.js (si está incluido)


// Función para validar formularios
function validateForm(form) {
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Función para limpiar formularios
function clearForm(form) {
    form.reset();
    form.querySelectorAll('.is-invalid').forEach(field => {
        field.classList.remove('is-invalid');
    });
}

// Función para mostrar/ocultar campos según selección
function toggleFields(triggerField, targetFields, showValue) {
    const trigger = document.getElementById(triggerField);
    if (trigger) {
        trigger.addEventListener('change', function() {
            const shouldShow = this.value === showValue;
            targetFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (field) {
                    const fieldGroup = field.closest('.form-group');
                    if (fieldGroup) {
                        fieldGroup.style.display = shouldShow ? 'block' : 'none';
                    }
                }
            });
        });
    }
}

// Función para cargar datos dinámicamente
function loadData(url, targetElement, loadingText = 'Cargando...') {
    const element = document.getElementById(targetElement);
    if (element) {
        element.innerHTML = `<div class="text-center"><div class="loading"></div><p>${loadingText}</p></div>`;
        
        fetch(url)
            .then(response => response.text())
            .then(data => {
                element.innerHTML = data;
            })
            .catch(error => {
                element.innerHTML = '<div class="alert alert-danger">Error al cargar los datos.</div>';
            });
    }
}

// Función para hacer peticiones AJAX
function ajaxRequest(url, method = 'GET', data = null, options = {}) {
    const defaultOptions = {
        headers: {
            'X-CSRF-TOKEN': window.APP_CONFIG.csrfToken,
            'Content-Type': 'application/json'
        }
    };
    
    const finalOptions = Object.assign({}, defaultOptions, options);
    
    return new Promise((resolve, reject) => {
        const xhr = new XMLHttpRequest();
        xhr.open(method, url, true);
        
        Object.keys(finalOptions.headers).forEach(key => {
            xhr.setRequestHeader(key, finalOptions.headers[key]);
        });
        
        xhr.onload = function() {
            if (xhr.status >= 200 && xhr.status < 300) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    resolve(response);
                } catch (e) {
                    resolve(xhr.responseText);
                }
            } else {
                reject(new Error('Request failed with status: ' + xhr.status));
            }
        };
        
        xhr.onerror = function() {
            reject(new Error('Request failed'));
        };
        
        if (data) {
            xhr.send(JSON.stringify(data));
        } else {
            xhr.send();
        }
    });
}

// Función para manejar errores de AJAX
function handleAjaxError(error) {
    showAlert('Error de conexión. Intente nuevamente.', 'danger');
}

// Función para confirmar acciones
function confirmAction(message, callback, title = 'Confirmar') {
    if (typeof showConfirmationModal === 'function') {
        showConfirmationModal(message, callback, title);
    } else {
        if (confirm(message)) {
            callback();
        }
    }
}

// Función para mostrar notificaciones
function showNotification(message, type = 'info', duration = 5000) {
    if (typeof showAlert === 'function') {
        showAlert(message, type, duration);
    } else {
        alert(message);
    }
}

// Función para formatear números
function formatNumber(number, decimals = 0) {
    return new Intl.NumberFormat('es-PY', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
    }).format(number);
}

// Función para formatear porcentajes
function formatPercentage(value, decimals = 1) {
    return formatNumber(value, decimals) + '%';
}

// Función para validar email
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Función para validar RUC paraguayo
function validateRUC(ruc) {
    if (!/^\d{8}$/.test(ruc)) {
        return false;
    }
    
    const digits = ruc.split('').map(Number);
    const weights = [3, 4, 5, 6, 7, 2, 3, 4];
    
    let sum = 0;
    for (let i = 0; i < 7; i++) {
        sum += digits[i] * weights[i];
    }
    
    const remainder = sum % 11;
    const checkDigit = (11 - remainder) % 10;
    
    return digits[7] === checkDigit;
}

// Función para validar teléfono paraguayo
function validatePhone(phone) {
    const cleanPhone = phone.replace(/\D/g, '');
    return /^(\+5959\d{8}|09\d{8})$/.test(cleanPhone);
}

// Función para formatear teléfono
function formatPhone(phone) {
    const cleanPhone = phone.replace(/\D/g, '');
    
    if (cleanPhone.startsWith('0')) {
        return '+595' + cleanPhone.substring(1);
    } else if (cleanPhone.startsWith('595')) {
        return '+' + cleanPhone;
    }
    
    return phone;
}

// Función para generar slug
function generateSlug(text) {
    return text
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/[\s-]+/g, '-')
        .trim('-');
}

// Función para copiar al portapapeles
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Copiado al portapapeles', 'success');
        }).catch(() => {
            fallbackCopyToClipboard(text);
        });
    } else {
        fallbackCopyToClipboard(text);
    }
}

function fallbackCopyToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    document.body.appendChild(textArea);
    textArea.select();
    try {
        document.execCommand('copy');
        showNotification('Copiado al portapapeles', 'success');
    } catch (err) {
        showNotification('Error al copiar', 'danger');
    }
    document.body.removeChild(textArea);
}

// Función para descargar archivo
function downloadFile(url, filename) {
    const link = document.createElement('a');
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Función para imprimir página
function printPage() {
    window.print();
}

// Función para exportar tabla a CSV
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    if (!table) return;
    
    const rows = table.querySelectorAll('tr');
    let csv = [];
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];
        cols.forEach(col => {
            rowData.push('"' + col.textContent.replace(/"/g, '""') + '"');
        });
        csv.push(rowData.join(','));
    });
    
    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = filename;
    link.click();
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Configurar tooltips de Bootstrap
    $('[data-toggle="tooltip"]').tooltip();
    
    // Configurar popovers de Bootstrap
    $('[data-toggle="popover"]').popover();
    
    // Configurar validación de formularios
    $('form[data-validate]').on('submit', function(e) {
        if (!validateForm(this)) {
            e.preventDefault();
            showNotification('Por favor, complete todos los campos requeridos.', 'warning');
        }
    });
    
    // Configurar auto-hide para alertas
    $('.alert-dismissible').each(function() {
        const alert = $(this);
        setTimeout(() => {
            alert.fadeOut();
        }, 5000);
    });
    
    // Configurar confirmación para enlaces de eliminación
    $('a[data-confirm]').on('click', function(e) {
        const message = $(this).data('confirm');
        if (!confirm(message)) {
            e.preventDefault();
        }
    });
    
    // Configurar loading para botones de envío
    function restoreSubmitState(form) {
        $(form).find('button[type="submit"], input[type="submit"]').each(function() {
            const button = $(this);
            if (button.data('submit-original-html') !== undefined) button.html(button.data('submit-original-html'));
            if (button.data('submit-original-value') !== undefined) button.val(button.data('submit-original-value'));
            button.prop('disabled', false).removeData('submit-locked');
        });
    }
    window.restoreFormSubmitState = restoreSubmitState;

    $('form').on('submit', function(event) {
        if ($(this).is('[data-manage-submit-state]')) return;
        const form = this;
        setTimeout(function() {
            if (event.isDefaultPrevented() || !form.checkValidity()) {
                restoreSubmitState(form);
                return;
            }
            $(form).find('button[type="submit"], input[type="submit"]').each(function() {
                const button = $(this);
                if (button.data('submit-locked')) return;
                if (this.tagName === 'INPUT') {
                    button.data('submit-original-value', button.val()).val('Enviando...');
                } else {
                    button.data('submit-original-html', button.html()).html('<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span> Enviando...');
                }
                button.data('submit-locked', true).prop('disabled', true);
            });
        }, 0);
    });
    document.addEventListener('invalid', function(event) {
        if (event.target && event.target.form) restoreSubmitState(event.target.form);
    }, true);
    $('form').on('submit-state:restore', function() { restoreSubmitState(this); });
    window.addEventListener('pageshow', function() { $('form').each(function() { restoreSubmitState(this); }); });
    
    // Configurar auto-save para formularios
    $('form[data-autosave]').on('input', function() {
        const form = $(this);
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);
        
        localStorage.setItem('form_autosave_' + form.attr('id'), JSON.stringify(data));
    });
    
    // Restaurar datos auto-guardados
    $('form[data-autosave]').each(function() {
        const form = $(this);
        const savedData = localStorage.getItem('form_autosave_' + form.attr('id'));
        
        if (savedData) {
            const data = JSON.parse(savedData);
            Object.keys(data).forEach(key => {
                const field = form.find(`[name="${key}"]`);
                if (field.length && !field.val()) {
                    field.val(data[key]);
                }
            });
        }
    });
    
    // Configurar lazy loading para imágenes
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
});

// Función para limpiar datos auto-guardados
function clearFormAutosave(formId) {
    localStorage.removeItem('form_autosave_' + formId);
}

// Función para obtener parámetros de URL
function getUrlParameter(name) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(name);
}

// Función para actualizar parámetros de URL
function updateUrlParameter(name, value) {
    const url = new URL(window.location);
    url.searchParams.set(name, value);
    window.history.pushState({}, '', url);
}

// Función para remover parámetros de URL
function removeUrlParameter(name) {
    const url = new URL(window.location);
    url.searchParams.delete(name);
    window.history.pushState({}, '', url);
}
