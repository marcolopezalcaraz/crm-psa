(function(){
    'use strict';
    const modal=$('#modalEditarActividad'),form=document.querySelector('#modalEditarActividad form');
    if(!modal.length||!form)return;
    const id=x=>document.getElementById(x);
    let esperaActividad,esperaCliente,contextoEdicion=null;
    const validarHorario=window.ActividadHorario.integrar(id('edit_fecha_actividad'),id('edit_hora_inicio'),id('edit_hora_fin'));
    async function leerJson(r){const tipo=(r.headers.get('content-type')||'').toLowerCase();if(!tipo.includes('application/json')){if(r.redirected||r.url.includes('/acceso'))throw new Error('La sesión venció. Recargue la página e inicie sesión nuevamente.');throw new Error('El servidor devolvió una respuesta inesperada. Recargue la página y vuelva a intentar.');}try{return await r.json();}catch(e){throw new Error('El servidor devolvió una respuesta incompleta. Vuelva a intentar.');}}
    function mostrar(contenedor,items,texto,seleccionar){
        contenedor.replaceChildren();
        if(items.length){
            items.forEach(item=>{
                const boton=document.createElement('button');
                boton.type='button';
                boton.className='list-group-item list-group-item-action';
                boton.dataset.id=String(Number(item.id));
                const etiqueta=document.createElement('span');
                etiqueta.textContent=String(item[texto]||'');
                const flecha=document.createElement('i');
                flecha.className='fas fa-chevron-right';
                flecha.setAttribute('aria-hidden','true');
                boton.append(etiqueta,flecha);
                boton.addEventListener('click',()=>seleccionar(item));
                contenedor.appendChild(boton);
            });
        }else{
            const vacio=document.createElement('div');
            vacio.className='activity-picker-modal__empty';
            vacio.textContent='No se encontraron resultados';
            contenedor.appendChild(vacio);
        }
        contenedor.style.display='block';
        const contador=contenedor.closest('.activity-picker-modal')?.querySelector('.js-picker-result-count');
        if(contador)contador.textContent=`${items.length} ${items.length===1?'resultado':'resultados'}`;
    }
    function elegirActividad(a){id('edit_actividad_id_form').value=a?a.id:'';id('edit_actividad_search').value=a?a.descripcion:'';id('edit_actividades_results').style.display='none';}
    function elegirCliente(c){id('edit_cliente_id').value=c?c.id:'';id('edit_cliente_search').value=c?c.nombre:'';id('edit_clientes_results').style.display='none';}
    async function cargarContextoEdicion(){if(contextoEdicion)return contextoEdicion;const r=await fetch('/actividades/registro/contexto',{headers:{Accept:'application/json'}}),d=await leerJson(r);if(!r.ok)throw new Error(d.error||'No se pudieron cargar las ejecuciones');contextoEdicion=d;const select=id('edit_contrato_asignacion_id');select.innerHTML='<option value="">Actividad general (sin contrato)</option>'+d.ejecuciones.map(x=>`<option value="${Number(x.asignacion_id)}">${String(x.titulo||x.numero_contrato||'')} - ${String(x.cliente_nombre||'')}</option>`).join('');return d;}
    function cambiarEjecucionEdicion(){const select=id('edit_contrato_asignacion_id'),ejecucion=(contextoEdicion?.ejecuciones||[]).find(x=>Number(x.asignacion_id)===Number(select.value));id('edit_tipo_registro').value=ejecucion?'contrato':'general';id('edit_contrato_id').value=ejecucion?ejecucion.contrato_id:'';id('edit_cliente_search').readOnly=!!ejecucion;id('edit_ejercicio_anio').readOnly=!!ejecucion;if(ejecucion){elegirCliente({id:ejecucion.cliente_id,nombre:ejecucion.cliente_nombre});id('edit_ejercicio_anio').value=ejecucion.ejercicio||'';}}
    async function actividades(busqueda='',contenedor=id('edit_actividades_results'),departamentoId=id('edit_departamento_id').value){const p=new URLSearchParams();if(departamentoId)p.set('departamento_id',departamentoId);if(busqueda)p.set('search',busqueda);const r=await fetch('/actividades/catalogo/buscar?'+p,{headers:{Accept:'application/json'}}),d=await leerJson(r);if(!r.ok||!Array.isArray(d))throw new Error(d.error||'No se pudieron cargar las actividades');mostrar(contenedor,d,'descripcion',a=>{if(a&&a.departamento_id)id('edit_departamento_id').value=a.departamento_id;elegirActividad(a);$('#modalBuscadorActividadesEdicion').modal('hide');});}
    async function clientes(busqueda='',contenedor=id('edit_clientes_results')){const r=await fetch('clientes/buscar?search='+encodeURIComponent(busqueda),{headers:{Accept:'application/json'}}),d=await leerJson(r);if(!r.ok||!Array.isArray(d))throw new Error(d.error||'No se pudieron cargar los clientes');mostrar(contenedor,d,'nombre',c=>{elegirCliente(c);$('#modalBuscadorClientesEdicion').modal('hide');});}
    window.editarActividad=async function(registroId){try{await cargarContextoEdicion();const r=await fetch('/actividades/registro/detalle?id='+Number(registroId),{headers:{Accept:'application/json'}}),d=await leerJson(r);if(!r.ok||d.success===false)throw new Error(d.message||d.error||'No se pudo cargar la actividad');const a=d.actividad||d;id('edit_actividad_id').value=a.id;id('edit_fecha_actividad').value=a.fecha_actividad;id('edit_departamento_id').value=a.departamento_id;id('edit_ejercicio_anio').value=a.ejercicio_anio||'';id('edit_mes').value=a.mes||'';id('edit_hora_inicio').value=(a.hora_inicio||'').slice(0,5);id('edit_hora_fin').value=(a.hora_fin||'').slice(0,5);id('edit_comentario_adicional').value=a.comentario_adicional||'';id('edit_enlace').value=a.enlace||'';elegirCliente({id:a.cliente_id,nombre:a.cliente_nombre||''});elegirActividad({id:a.actividad_id,descripcion:a.actividad_nombre||''});id('edit_contrato_asignacion_id').value=a.contrato_asignacion_id||'';cambiarEjecucionEdicion();validarHorario();modal.modal('show');}catch(e){alert(e.message);}};
    id('edit_actividad_search').addEventListener('input',function(){elegirActividad(null);clearTimeout(esperaActividad);const q=this.value.trim();if(q.length<2)return;esperaActividad=setTimeout(()=>actividades(q).catch(e=>alert(e.message)),300);});
    id('edit_cliente_search').addEventListener('input',function(){elegirCliente(null);clearTimeout(esperaCliente);const q=this.value.trim();if(q.length<2)return;esperaCliente=setTimeout(()=>clientes(q).catch(e=>alert(e.message)),300);});
    id('clear_edit_search').addEventListener('click',()=>elegirActividad(null));id('clear_edit_client_search').addEventListener('click',()=>elegirCliente(null));
    id('edit_departamento_id').addEventListener('change',()=>elegirActividad(null));
    id('edit_contrato_asignacion_id').addEventListener('change',cambiarEjecucionEdicion);
    $('#modalBuscadorActividadesEdicion').on('show.bs.modal',()=>{id('modal_departamento_id').value=id('edit_departamento_id').value;id('modal_activity_search').value='';actividades('',id('modal_actividades_list'),id('modal_departamento_id').value).catch(e=>alert(e.message));});
    $('#modalBuscadorClientesEdicion').on('show.bs.modal',()=>clientes('',id('modal_clientes_list')).catch(e=>alert(e.message)));
    id('modal_departamento_id').addEventListener('change',()=>actividades(id('modal_activity_search').value.trim(),id('modal_actividades_list'),id('modal_departamento_id').value).catch(e=>alert(e.message)));
    id('modal_activity_search').addEventListener('input',function(){actividades(this.value.trim(),id('modal_actividades_list'),id('modal_departamento_id').value).catch(e=>alert(e.message));});
    id('modal_client_search').addEventListener('input',function(){clientes(this.value.trim(),id('modal_clientes_list')).catch(e=>alert(e.message));});
    form.addEventListener('submit',function(e){if(!id('edit_cliente_id').value||!id('edit_actividad_id_form').value||!id('edit_departamento_id').value||!id('edit_hora_inicio').value||!id('edit_hora_fin').value){e.preventDefault();alert('Cliente, departamento, actividad y horario son obligatorios.');return;}if(!validarHorario()){e.preventDefault();id('edit_hora_fin').focus();}});
    modal.on('hidden.bs.modal',()=>{form.reset();id('edit_cliente_search').readOnly=false;id('edit_ejercicio_anio').readOnly=false;elegirCliente(null);elegirActividad(null);validarHorario();});
})();
