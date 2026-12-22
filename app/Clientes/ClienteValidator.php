<?php
final class ClienteValidator{
    public function validar(array $d):void{
        if($d['ruc']===''||$d['nombre']==='')throw new InvalidArgumentException('El RUC y el nombre son obligatorios.');
        if(!in_array($d['estado'],ClienteConfig::ESTADOS,true))throw new InvalidArgumentException('Estado de cliente no válido.');
        if(!$d['servicios'])throw new InvalidArgumentException('Debe seleccionar al menos un servicio.');
        if($d['email']!==''&&!filter_var($d['email'],FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('El correo del cliente no es válido.');
    }
}
