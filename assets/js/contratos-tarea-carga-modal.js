(function(){
    'use strict';
    const modal=window.jQuery&&window.jQuery('#modalCargaTareaContractual');
    const iframe=document.getElementById('iframeCargaTareaContractual');
    const espera=document.getElementById('modalCargaTareaContractualEspera');
    const nombre=document.getElementById('modalCargaTareaContractualNombre');
    if(!modal||!modal.length||!iframe)return;

    document.addEventListener('click',function(event){
        const boton=event.target.closest('a[title="Cargar actividad"],a[title="Actualizar tarea"]');
        if(!boton||!boton.href)return;
        event.preventDefault();
        const url=new URL(boton.href,window.location.href);
        url.searchParams.set('modal','1');
        url.searchParams.set('_v',Date.now().toString());
        const fila=boton.closest('tr');
        const tarea=fila&&fila.cells[1]?fila.cells[1].querySelector('strong'):null;
        nombre.textContent=tarea?tarea.textContent.trim():'';
        espera.style.display='block';iframe.style.display='none';
        iframe.src=url.toString();
        modal.modal('show');
    });

    iframe.addEventListener('load',function(){espera.style.display='none';iframe.style.display='block';});
    modal.on('hidden.bs.modal',function(){iframe.src='about:blank';iframe.style.display='none';espera.style.display='block';nombre.textContent='';});
    window.addEventListener('message',function(event){
        if(event.origin!==window.location.origin||!event.data||event.data.tipo!=='actividad-registrada')return;
        modal.modal('hide');
        const destino=new URL(window.location.href);destino.searchParams.set('success','1');destino.searchParams.set('message','Tarea actualizada correctamente.');window.location.assign(destino.toString());
    });
})();
