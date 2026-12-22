(function(){
    'use strict';
    const modal=window.jQuery&&window.jQuery('#modalGestionTareaContractual');
    const iframe=document.getElementById('iframeGestionTareaContractual');
    const espera=document.getElementById('modalGestionTareaContractualEspera');
    const titulo=document.getElementById('modalGestionTareaContractualTitulo');
    if(!modal||!modal.length||!iframe)return;

    document.addEventListener('click',function(event){
        const boton=event.target.closest('[data-task-modal]');
        if(!boton||!boton.href)return;
        event.preventDefault();
        const url=new URL(boton.href,window.location.href);
        url.searchParams.set('modal','1');
        url.searchParams.set('_v',Date.now().toString());
        titulo.textContent=boton.dataset.modalTitle||'Tarea contractual';
        espera.style.display='block';
        iframe.style.display='none';
        iframe.src=url.toString();
        modal.modal('show');
    });

    iframe.addEventListener('load',function(){espera.style.display='none';iframe.style.display='block';});
    modal.on('hidden.bs.modal',function(){iframe.src='about:blank';iframe.style.display='none';espera.style.display='block';titulo.textContent='Tarea contractual';});
    window.addEventListener('message',function(event){
        if(event.origin!==window.location.origin||!event.data||event.data.tipo!=='contrato-tarea-guardada')return;
        modal.modal('hide');
        const destino=new URL(window.location.href);
        destino.searchParams.set('mensaje',event.data.codigo||'tarea_actualizada');
        window.location.assign(destino.toString());
    });

    const tareaId=new URL(window.location.href).searchParams.get('tarea_id');
    if(/^\d+$/.test(tareaId||'')){
        const boton=Array.from(document.querySelectorAll('[data-task-modal]')).find(function(enlace){
            const destino=new URL(enlace.href,window.location.href);
            return destino.pathname.indexOf('/contratos/asignaciones/ver')!==-1&&destino.searchParams.get('id')===tareaId;
        });
        const fila=boton?boton.closest('tr'):null;
        if(fila){fila.scrollIntoView({behavior:'smooth',block:'center'});fila.classList.add('table-warning');}
        if(boton)window.setTimeout(function(){boton.click();},150);
    }
})();
