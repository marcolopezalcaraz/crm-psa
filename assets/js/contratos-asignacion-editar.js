function toggleBloqueCancelacion() {
        const esCancelada = document.getElementById('estado').value === 'cancelada';
        const bloque = document.getElementById('bloque_cancelacion_horas');
        bloque.style.display = esCancelada ? 'block' : 'none';
    }
    document.getElementById('estado').addEventListener('change', toggleBloqueCancelacion);
    toggleBloqueCancelacion();

    document.getElementById('departamento_id').addEventListener('change', function() {
        const dep = this.value;
        const actSel = document.getElementById('actividad_id');
        if (!dep) return;
        fetch('/actividades/catalogo/buscar?departamento_id=' + dep)
            .then(r => r.json())
            .then(data => {
                const current = actSel.value;
                actSel.innerHTML = '<option value="">— Opcional —</option>';
                (data || []).forEach(a => {
                    const o = document.createElement('option');
                    o.value = a.id;
                    o.textContent = a.descripcion;
                    if (String(a.id) === current) o.selected = true;
                    actSel.appendChild(o);
                });
            });
    });
