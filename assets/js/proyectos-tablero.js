(function() {
    var dragged = null;
    var kanban = document.querySelector('.pm-kanban');
    if (!kanban) return;
    var proyectoId = kanban.getAttribute('data-proyecto-id');
    var estadoUrl = kanban.getAttribute('data-estado-url');
    var msgEl = document.getElementById('pmKanbanMsg');

    function showMsg(text, ok) {
        msgEl.className = 'alert alert-' + (ok ? 'success' : 'danger');
        msgEl.textContent = text;
        msgEl.classList.remove('d-none');
        setTimeout(function() { msgEl.classList.add('d-none'); }, 3000);
    }

    document.querySelectorAll('.pm-kanban-card').forEach(function(card) {
        card.addEventListener('dragstart', function(e) {
            dragged = card;
            card.classList.add('dragging');
            e.dataTransfer.setData('text/plain', card.getAttribute('data-tarea-id'));
        });
        card.addEventListener('dragend', function() {
            card.classList.remove('dragging');
            document.querySelectorAll('.pm-kanban-col').forEach(function(c) { c.classList.remove('drag-over'); });
        });
    });

    document.querySelectorAll('.pm-kanban-list').forEach(function(list) {
        list.addEventListener('dragover', function(e) {
            e.preventDefault();
            list.closest('.pm-kanban-col').classList.add('drag-over');
        });
        list.addEventListener('dragleave', function() {
            list.closest('.pm-kanban-col').classList.remove('drag-over');
        });
        list.addEventListener('drop', function(e) {
            e.preventDefault();
            list.closest('.pm-kanban-col').classList.remove('drag-over');
            if (!dragged) return;
            var nuevoEstado = list.getAttribute('data-estado');
            var tareaId = dragged.getAttribute('data-tarea-id');
            var anterior = dragged.parentElement;
            list.appendChild(dragged);

            var fd = new FormData();
            fd.append('tarea_id', tareaId);
            fd.append('estado', nuevoEstado);
            fd.append('proyecto_id', proyectoId);

            fetch(estadoUrl, { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (!data.ok) {
                        anterior.appendChild(dragged);
                        showMsg(data.error || 'No se pudo actualizar', false);
                    }
                })
                .catch(function() {
                    anterior.appendChild(dragged);
                    showMsg('Error de conexión', false);
                });
        });
    });
})();
