<?php
final class PasswordPolicy
{
    public static function validar(string$nueva,string$confirmacion):void
    {
        if(strlen($nueva)<10)throw new InvalidArgumentException('La nueva contraseña debe tener al menos 10 caracteres.');
        if(!preg_match('/[A-Z]/',$nueva)||!preg_match('/[a-z]/',$nueva)||!preg_match('/[0-9]/',$nueva))throw new InvalidArgumentException('Debe incluir al menos una mayúscula, una minúscula y un número.');
        if($nueva!==$confirmacion)throw new InvalidArgumentException('Las contraseñas no coinciden.');
    }
}
