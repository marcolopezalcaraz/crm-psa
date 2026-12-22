<?php

final class ProspectoValidator
{
    public function validar(array $datos): void
    {
        crm_validar_estado_prospecto_editable($datos['estado']);
        if ($datos['ruc'] === '' || $datos['empresa'] === '') {
            throw new InvalidArgumentException('El RUC y empresa son obligatorios.');
        }
        if ($datos['ciudad'] === '') {
            throw new InvalidArgumentException('La ciudad es obligatoria.');
        }
        if ($datos['fuente_contacto'] === '') {
            throw new InvalidArgumentException('La fuente de contacto es obligatoria.');
        }
        if (!$datos['servicios']) {
            throw new InvalidArgumentException('Debe seleccionar al menos un servicio de interés.');
        }
        if ($datos['fecha_contacto'] === '' || strtotime($datos['fecha_contacto']) === false) {
            throw new InvalidArgumentException('La fecha de contacto no es válida.');
        }
    }
}
