(function () {
    'use strict';
    const catalogo = document.getElementById('tarea_catalogo_id');
    if (!catalogo) return;
    catalogo.addEventListener('change', function () {
        const opcion = catalogo.options[catalogo.selectedIndex];
        if (!opcion || !opcion.value) return;
        const titulo = document.getElementById('titulo');
        const descripcion = document.getElementById('descripcion');
        if (titulo && !titulo.value.trim()) titulo.value = opcion.dataset.titulo || '';
        if (descripcion && !descripcion.value.trim()) descripcion.value = opcion.dataset.descripcion || '';
    });

    const formulario = document.getElementById('formTareaContractual');
    if (formulario) {
        formulario.addEventListener('submit', function (event) {
            if (formulario.dataset.enviando === '1') {
                event.preventDefault();
                return;
            }
            formulario.dataset.enviando = '1';
            const boton = document.getElementById('crearTareaContractual');
            if (boton) {
                boton.disabled = true;
                boton.setAttribute('aria-busy', 'true');
                boton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creando tarea…';
            }
        });
    }
})();
