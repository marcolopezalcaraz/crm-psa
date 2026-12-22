// Función para mostrar alertas dinámicas
function showAlert(message, type = 'info', duration = 5000) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'danger' ? 'exclamation-triangle' : 
                 type === 'warning' ? 'exclamation-triangle' : 'info-circle';
    
    alertDiv.innerHTML = `
        <i class="fas fa-${icon}"></i> ${message}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    `;
    
    // Insertar al inicio del contenido principal
    const content = document.querySelector('#content .container-fluid');
    if (content) {
        content.insertBefore(alertDiv, content.firstChild);
    }
    
    // Auto-dismiss después del tiempo especificado
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, duration);
}

// Función para mostrar alertas de confirmación
function showConfirmAlert(message, callback, type = 'warning') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    
    const icon = type === 'success' ? 'check-circle' : 
                 type === 'danger' ? 'exclamation-triangle' : 
                 type === 'warning' ? 'exclamation-triangle' : 'info-circle';
    
    alertDiv.innerHTML = `
        <i class="fas fa-${icon}"></i> ${message}
        <div class="mt-2">
            <button type="button" class="btn btn-sm btn-${type} mr-2" onclick="confirmAction(true)">Confirmar</button>
            <button type="button" class="btn btn-sm btn-secondary" onclick="confirmAction(false)">Cancelar</button>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    `;
    
    // Insertar al inicio del contenido principal
    const content = document.querySelector('#content .container-fluid');
    if (content) {
        content.insertBefore(alertDiv, content.firstChild);
    }
    
    // Función para manejar la confirmación
    window.confirmAction = function(confirmed) {
        if (confirmed && callback) {
            callback();
        }
        if (alertDiv.parentNode) {
            alertDiv.remove();
        }
    };
}

// Auto-dismiss para alertas existentes
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert.parentNode && !alert.querySelector('.btn')) {
                alert.remove();
            }
        }, 5000);
    });
});
