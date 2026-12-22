(function () {
    'use strict';
    document.addEventListener('DOMContentLoaded', function () {
    const modal = window.jQuery('#modalRegistroUnificado');
    const form = document.getElementById('formRegistroUnificado');
    if (!modal.length || !form) return;
    let contexto = null;
    let preseleccion = 0;
    let actividadBusquedaSecuencia = 0;
    const byId = id => document.getElementById(id);
    const validarHorario = window.ActividadHorario.integrar(byId('aru_fecha'), byId('aru_inicio'), byId('aru_fin'));
    const escapeHtml = value => String(value ?? '').replace(/[&<>'"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c]));
    const horasTexto = horas => `${Math.floor(Number(horas)||0)}h ${Math.round(((Number(horas)||0)%1)*60)}m`;
    const fechaTexto = fecha => fecha ? fecha.split('-').reverse().join('/') : '';
    const actualizarLimpiador = (inputId, botonId) => {
        const input = byId(inputId);
        byId(botonId).hidden = input.readOnly || input.value.trim() === '';
    };
    const actualizarLimpiadores = () => {
        actualizarLimpiador('aru_cliente_buscar', 'aru_limpiar_cliente');
        actualizarLimpiador('aru_actividad_buscar', 'aru_limpiar_actividad');
    };
    const etiquetaEjecucion = ejecucion => {
        const orden = Number(ejecucion.orden_ejecucion || 1);
        const tipo = orden === 1 ? 'Principal' : `Adicional #${orden - 1}`;
        const periodo = ejecucion.periodo_desde || ejecucion.periodo_hasta
            ? `${fechaTexto(ejecucion.periodo_desde) || 'sin inicio'}–${fechaTexto(ejecucion.periodo_hasta) || 'sin cierre'}`
            : 'Sin período definido';
        const estado = ejecucion.ejecucion_estado === 'pausada' ? '⏸ PAUSADO | ' : '';
        return `${estado}${tipo} | ${periodo} | ${ejecucion.numero_contrato} | ${ejecucion.cliente_nombre}`;
    };
    const endpointContexto = () => window.location.pathname.includes('/public/') || !document.querySelector('base')
        ? '/actividades/registro/contexto' : '/actividades/registro/contexto';

    function resultados(contenedor, items, seleccionar) {
        contenedor.innerHTML = items.length
            ? items.map(x => `<button type="button" class="list-group-item list-group-item-action" data-id="${Number(x.id)}"><span>${escapeHtml(x.nombre || x.descripcion)}</span><i class="fas fa-chevron-right" aria-hidden="true"></i></button>`).join('')
            : '<div class="activity-picker-modal__empty">No se encontraron resultados</div>';
        contenedor.style.display = 'block';
        contenedor.querySelectorAll('button').forEach(b => b.addEventListener('click', () => seleccionar(items.find(x => Number(x.id) === Number(b.dataset.id)))));
        const contador = contenedor.closest('.activity-picker-modal')?.querySelector('.js-picker-result-count');
        if (contador) contador.textContent = `${items.length} ${items.length === 1 ? 'resultado' : 'resultados'}`;
    }
    function cerrarResultados(tipo = '') {
        if (tipo !== 'cliente') byId('aru_clientes_resultados').style.display = 'none';
        if (tipo !== 'actividad') {
            actividadBusquedaSecuencia += 1;
            byId('aru_actividades_resultados').style.display = 'none';
        }
    }
    function elegirCliente(cliente) {
        byId('aru_cliente_id').value = cliente ? cliente.id : '';
        byId('aru_cliente_buscar').value = cliente ? cliente.nombre : '';
        byId('aru_clientes_resultados').style.display = 'none';
        actualizarLimpiador('aru_cliente_buscar', 'aru_limpiar_cliente');
    }
    function buscarClientes(todos) {
        const q = todos ? '' : byId('aru_cliente_buscar').value.trim().toLowerCase();
        cerrarResultados('cliente');
        resultados(byId('aru_clientes_resultados'), contexto.clientes.filter(x => !q || x.nombre.toLowerCase().includes(q)).slice(0, 80), elegirCliente);
    }
    function cargarClientesModal() {
        const q = byId('aru_modal_cliente_buscar').value.trim().toLowerCase();
        const items = contexto.clientes.filter(x => !q || x.nombre.toLowerCase().includes(q));
        resultados(byId('aru_modal_clientes_lista'), items, cliente => {
            elegirCliente(cliente);
            window.jQuery('#modalBuscadorClientesUnificado').modal('hide');
        });
    }
    async function buscarActividades(todas) {
        cerrarResultados('actividad');
        const secuencia = ++actividadBusquedaSecuencia;
        const params = new URLSearchParams();
        if (byId('aru_departamento').value) params.set('departamento_id', byId('aru_departamento').value);
        if (!todas && byId('aru_actividad_buscar').value.trim()) params.set('search', byId('aru_actividad_buscar').value.trim());
        const response = await fetch(`/actividades/catalogo/buscar?${params}`, {headers:{'Accept':'application/json'}});
        const data = await response.json();
        if (!response.ok || !Array.isArray(data)) throw new Error(data.error || 'Error al cargar las actividades');
        if (secuencia !== actividadBusquedaSecuencia) return;
        resultados(byId('aru_actividades_resultados'), data, actividad => {
            byId('aru_actividad_id').value = actividad.id;
            byId('aru_actividad_buscar').value = actividad.descripcion;
            byId('aru_actividades_resultados').style.display = 'none';
            actualizarLimpiador('aru_actividad_buscar', 'aru_limpiar_actividad');
        });
    }
    async function cargarActividadesModal() {
        const params = new URLSearchParams();
        if (byId('aru_modal_departamento').value) params.set('departamento_id', byId('aru_modal_departamento').value);
        if (byId('aru_modal_actividad_buscar').value.trim()) params.set('search', byId('aru_modal_actividad_buscar').value.trim());
        const response = await fetch(`/actividades/catalogo/buscar?${params}`, {headers:{'Accept':'application/json'}});
        const data = await response.json();
        if (!response.ok || !Array.isArray(data)) throw new Error(data.error || 'Error al cargar las actividades');
        resultados(byId('aru_modal_actividades_lista'), data, actividad => {
            byId('aru_actividad_id').value = actividad.id;
            byId('aru_actividad_buscar').value = actividad.descripcion;
            actualizarLimpiador('aru_actividad_buscar', 'aru_limpiar_actividad');
            window.jQuery('#modalBuscadorActividadesUnificado').modal('hide');
        });
    }
    function cambiarEjecucion() {
        const ejecucion = contexto.ejecuciones.find(x => Number(x.asignacion_id) === Number(byId('aru_ejecucion').value));
        byId('aru_tipo_registro').value = ejecucion ? 'contrato' : 'general';
        byId('aru_asignacion_id').value = ejecucion ? ejecucion.asignacion_id : '';
        byId('aru_contrato_id').value = ejecucion ? ejecucion.contrato_id : '';
        byId('aru_ejercicio').value = ejecucion ? (ejecucion.ejercicio || '') : '';
        byId('aru_ejercicio').readOnly = !!ejecucion;
        byId('aru_cliente_buscar').readOnly = !!ejecucion;
        if (ejecucion) elegirCliente({id:ejecucion.cliente_id,nombre:ejecucion.cliente_nombre}); else elegirCliente(null);
        actualizarLimpiadores();
    }
    async function preparar() {
        byId('aru_alerta').style.display = 'none';
        const response = await fetch(endpointContexto(), {headers:{'Accept':'application/json'}});
        contexto = await response.json();
        if (!response.ok) throw new Error(contexto.error || 'No se pudo cargar el formulario');
        byId('aru_fecha').value = contexto.fecha; byId('aru_fecha').readOnly = true;
        byId('aru_actividades_hoy').textContent = contexto.actividades_hoy;
        byId('aru_horas_hoy').textContent = horasTexto(contexto.horas_hoy);
        byId('aru_departamento').innerHTML = '<option value="">Seleccione un departamento</option>' + contexto.departamentos.map(x => `<option value="${Number(x.id)}">${escapeHtml(x.nombre)}</option>`).join('');
        if (contexto.departamento_usuario_id) byId('aru_departamento').value = String(contexto.departamento_usuario_id);
        byId('aru_modal_departamento').innerHTML = '<option value="">Todos los departamentos</option>' + contexto.departamentos.map(x => `<option value="${Number(x.id)}">${escapeHtml(x.nombre)}</option>`).join('');
        byId('aru_modal_departamento').value = byId('aru_departamento').value;
        byId('aru_ejecucion').innerHTML = '<option value="">Actividad general (sin contrato)</option>' + contexto.ejecuciones.map(x => `<option value="${Number(x.asignacion_id)}"${x.ejecucion_estado === 'pausada' ? ' class="aru-ejecucion-pausada" disabled' : ''}>${escapeHtml(etiquetaEjecucion(x))}</option>`).join('');
        if (preseleccion) byId('aru_ejecucion').value = String(preseleccion);
        cambiarEjecucion();
    }
    document.addEventListener('click', e => {
        const boton=e.target.closest('.btn-registro-unificado'); if(!boton) return;
        e.preventDefault(); preseleccion=Number(boton.dataset.asignacionId||0); modal.modal('show');
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('#aru_cliente_buscar, #aru_clientes_resultados')) {
            byId('aru_clientes_resultados').style.display = 'none';
        }
        if (!e.target.closest('#aru_actividad_buscar, #aru_actividades_resultados')) {
            byId('aru_actividades_resultados').style.display = 'none';
        }
    });
    document.addEventListener('keydown', e => {
        if (e.key !== 'Escape' || !modal.hasClass('show')) return;
        const hayResultados = byId('aru_clientes_resultados').style.display !== 'none'
            || byId('aru_actividades_resultados').style.display !== 'none';
        if (!hayResultados) return;
        e.preventDefault();
        e.stopImmediatePropagation();
        cerrarResultados();
    }, true);
    modal.on('show.bs.modal', () => { form.reset(); validarHorario(); elegirCliente(null); byId('aru_actividad_id').value=''; byId('aru_clientes_resultados').style.display='none'; byId('aru_actividades_resultados').style.display='none'; actualizarLimpiadores(); preparar().then(() => { validarHorario(); actualizarLimpiadores(); }).catch(e => { byId('aru_alerta').textContent=e.message; byId('aru_alerta').style.display='block'; }); });
    byId('aru_ejecucion').addEventListener('change', cambiarEjecucion);
    byId('aru_cliente_buscar').addEventListener('input', () => {
        byId('aru_cliente_id').value='';
        actualizarLimpiador('aru_cliente_buscar', 'aru_limpiar_cliente');
        if (byId('aru_cliente_buscar').value.trim() === '') { cerrarResultados(); return; }
        buscarClientes(false);
    });
    byId('aru_ver_clientes').addEventListener('click', () => { byId('aru_modal_cliente_buscar').value=''; cargarClientesModal(); });
    byId('aru_limpiar_cliente').addEventListener('click', () => { elegirCliente(null); byId('aru_cliente_buscar').focus(); });
    byId('aru_actividad_buscar').addEventListener('input', () => {
        byId('aru_actividad_id').value='';
        actualizarLimpiador('aru_actividad_buscar', 'aru_limpiar_actividad');
        if (byId('aru_actividad_buscar').value.trim() === '') { cerrarResultados(); return; }
        buscarActividades(false).catch(e=>alert(e.message));
    });
    byId('aru_ver_actividades').addEventListener('click', () => { byId('aru_modal_departamento').value=byId('aru_departamento').value; byId('aru_modal_actividad_buscar').value=''; cargarActividadesModal().catch(e=>alert(e.message)); });
    byId('aru_limpiar_actividad').addEventListener('click', () => { byId('aru_actividad_id').value=''; byId('aru_actividad_buscar').value=''; byId('aru_actividades_resultados').style.display='none'; actualizarLimpiador('aru_actividad_buscar', 'aru_limpiar_actividad'); byId('aru_actividad_buscar').focus(); });
    byId('aru_modal_cliente_buscar').addEventListener('input', cargarClientesModal);
    byId('aru_modal_departamento').addEventListener('change', () => cargarActividadesModal().catch(e=>alert(e.message)));
    byId('aru_modal_actividad_buscar').addEventListener('input', () => cargarActividadesModal().catch(e=>alert(e.message)));
    window.jQuery('#modalBuscadorClientesUnificado,#modalBuscadorActividadesUnificado').on('hidden.bs.modal', function () { document.body.classList.add('modal-open'); });
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (!validarHorario()) {
            byId('aru_fin').focus();
            return;
        }
        const boton=byId('aru_guardar'), original=boton.innerHTML; boton.disabled=true; boton.innerHTML='<i class="fas fa-spinner fa-spin"></i> Enviando...';
        byId('aru_alerta').style.display='none';
        try {
            const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}});
            const data=await response.json(); if(!response.ok||!data.success) throw new Error(data.error||'No se pudo registrar la actividad.');
            modal.modal('hide');
            const destino = new URL(window.location.href);
            destino.searchParams.delete('error');
            destino.searchParams.set('success', '1');
            destino.searchParams.set('message', 'Actividad agregada exitosamente.');
            window.location.assign(destino.toString());
        } catch(error) { byId('aru_alerta').textContent=error.message; byId('aru_alerta').style.display='block'; byId('aru_alerta').scrollIntoView({block:'nearest'}); }
        finally { boton.disabled=false; boton.innerHTML=original; }
    });
    });
})();

