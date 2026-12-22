// Funciones para manejar modales

// Función para mostrar modal de confirmación
function showConfirmationModal(message, callback, title = 'Confirmar Acción') {
    $('#confirmationModalLabel').text(title);
    $('#confirmationModalBody').text(message);
    
    $('#confirmationModalConfirm').off('click').on('click', function() {
        $('#confirmationModal').modal('hide');
        if (callback) callback();
    });
    
    $('#confirmationModal').modal('show');
}

// Función para mostrar modal de eliminación
function showDeleteModal(message, callback, itemName = 'elemento') {
    $('#deleteModalBody').text(message || `¿Estás seguro de que deseas eliminar este ${itemName}? Esta acción no se puede deshacer.`);
    
    $('#deleteModalConfirm').off('click').on('click', function() {
        $('#deleteModal').modal('hide');
        if (callback) callback();
    });
    
    $('#deleteModal').modal('show');
}

// Función para mostrar modal de loading
function showLoadingModal(message = 'Procesando...') {
    $('#loadingModalText').text(message);
    $('#loadingModal').modal('show');
}

// Función para ocultar modal de loading
function hideLoadingModal() {
    $('#loadingModal').modal('hide');
}

// Función para mostrar modal de error
function showErrorModal(message, title = 'Error') {
    $('#errorModalLabel').html(`<i class="fas fa-exclamation-triangle"></i> ${title}`);
    $('#errorModalBody').text(message);
    $('#errorModal').modal('show');
}

// Función para mostrar modal de éxito
function showSuccessModal(message, title = 'Éxito') {
    $('#successModalLabel').html(`<i class="fas fa-check-circle"></i> ${title}`);
    $('#successModalBody').text(message);
    $('#successModal').modal('show');
}

// Función para mostrar modal de información
function showInfoModal(message, title = 'Información') {
    $('#infoModalLabel').html(`<i class="fas fa-info-circle"></i> ${title}`);
    $('#infoModalBody').text(message);
    $('#infoModal').modal('show');
}

// Función para mostrar modal de advertencia
function showWarningModal(message, title = 'Advertencia') {
    $('#warningModalLabel').html(`<i class="fas fa-exclamation-triangle"></i> ${title}`);
    $('#warningModalBody').text(message);
    $('#warningModal').modal('show');
}

// Función para mostrar modal de formulario
function showFormModal(title, content, submitCallback) {
    $('#formModalLabel').text(title);
    $('#formModalBody').html(content);
    
    $('#formModalSubmit').off('click').on('click', function() {
        if (submitCallback) submitCallback();
    });
    
    $('#formModal').modal('show');
}

// Función para cerrar todos los modales
function closeAllModals() {
    $('.modal').modal('hide');
}

// Función para confirmar acción con callback
function confirmAction(message, callback, title = 'Confirmar') {
    showConfirmationModal(message, callback, title);
}

// Función para eliminar con confirmación
function deleteWithConfirmation(url, itemName = 'elemento', successCallback = null) {
    showDeleteModal(null, function() {
        // Mostrar loading
        showLoadingModal('Eliminando...');
        
        // Hacer petición AJAX
        fetch(url, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': window.APP_CONFIG.csrfToken,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            hideLoadingModal();
            
            if (data.success) {
                showSuccessModal(`${itemName} eliminado exitosamente.`);
                if (successCallback) successCallback(data);
            } else {
                showErrorModal(data.message || 'Error al eliminar el elemento.');
            }
        })
        .catch(error => {
            hideLoadingModal();
            showErrorModal('Error de conexión. Intente nuevamente.');
        });
    }, itemName);
}

// Inicialización cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    // Configurar eventos para modales
    $('.modal').on('hidden.bs.modal', function() {
        // Limpiar eventos al cerrar modal
        $(this).find('button[type="button"]').off('click');
    });
    
    // Configurar scroll to top
    $(window).scroll(function() {
        if ($(this).scrollTop() > 100) {
            $('.scroll-to-top').fadeIn();
        } else {
            $('.scroll-to-top').fadeOut();
        }
    });
    
    $('.scroll-to-top').click(function() {
        $('html, body').animate({scrollTop: 0}, 800);
        return false;
    });
});
