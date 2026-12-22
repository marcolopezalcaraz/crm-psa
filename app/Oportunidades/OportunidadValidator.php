<?php

final class OportunidadValidator
{
    public function validar(array $datos): void
    {
        if ($datos['titulo'] === '') throw new InvalidArgumentException('Error: El título es obligatorio.');
        if (!$datos['servicios']) throw new InvalidArgumentException('Error: Debe seleccionar al menos un servicio.');
        if (!in_array($datos['etapa'], OportunidadConfig::ETAPAS, true)) throw new InvalidArgumentException('Etapa de oportunidad no válida.');
        if ($datos['fuente_oportunidad'] === '') throw new InvalidArgumentException('Error: La fuente de oportunidad es obligatoria.');
        if ($datos['prioridad'] === '') throw new InvalidArgumentException('Error: La prioridad es obligatoria.');
        if (!in_array($datos['tipo_cliente'], OportunidadConfig::TIPOS_CLIENTE, true)) throw new InvalidArgumentException('Tipo de cliente no válido.');
        if ($datos['tipo_cliente'] === 'cliente_existente' && !$datos['cliente_id']) throw new InvalidArgumentException('Error: Debe seleccionar un cliente existente.');
        if ($datos['tipo_cliente'] === 'prospecto' && !$datos['cliente_potencial_id']) throw new InvalidArgumentException('Error: Debe seleccionar un prospecto.');
        if (!in_array($datos['estado_seguimiento'], OportunidadConfig::ESTADOS_SEGUIMIENTO, true)) throw new InvalidArgumentException('Estado de seguimiento no válido.');
        if (!in_array($datos['tipo_documento'], OportunidadConfig::TIPOS_DOCUMENTO, true)) throw new InvalidArgumentException('Tipo de documento no válido.');
    }
}
