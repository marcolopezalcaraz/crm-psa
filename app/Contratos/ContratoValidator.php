<?php
final class ContratoValidator
{
    public function validar(array $d):void
    {
        if($d['cliente_id']<1)throw new InvalidArgumentException('Selecciona un cliente.');
        if($d['ejercicio']<2000||$d['ejercicio']>2100)throw new InvalidArgumentException('El ejercicio/año no es válido.');
        if(!contratos_area_negocio_es_valida($d['area_negocio']))throw new InvalidArgumentException('Seleccione un área de negocio.');
        if(!$d['servicios'])throw new InvalidArgumentException('Debe seleccionar al menos un servicio.');
        if(!in_array($d['moneda'],ContratoConfig::MONEDAS,true))throw new InvalidArgumentException('La moneda no es válida.');
        if($d['valor_contratado']<=0)throw new InvalidArgumentException('El valor contratado debe ser mayor a 0.');
        if($d['moneda']==='USD'&&$d['tipo_cambio']<=0)throw new InvalidArgumentException('El tipo de cambio debe ser mayor a 0.');
        if(!$d['fecha_inicio']||!$d['fecha_fin_estimada'])throw new InvalidArgumentException('Las fechas de inicio y fin son obligatorias.');
        if($d['fecha_fin_estimada']<$d['fecha_inicio'])throw new InvalidArgumentException('La fecha de fin no puede ser anterior a la fecha de inicio.');
        if(!in_array($d['estado'],ContratoConfig::ESTADOS,true))throw new InvalidArgumentException('El estado no es válido.');
        if(!in_array($d['prioridad'],ContratoConfig::PRIORIDADES,true))throw new InvalidArgumentException('La prioridad no es válida.');
        if($d['responsable_id']<1)throw new InvalidArgumentException('Selecciona un responsable.');
    }
}
