<?php

final class AlertMessages
{
    public static function fromVariables(array $variables): array
    {
        $value = static function (array $names) use ($variables): mixed {
            foreach ($names as $name) {
                if (isset($variables[$name]) && $variables[$name] !== '') return $variables[$name];
            }
            return '';
        };
        $text = static fn(mixed $item): string => is_array($item) ? implode(', ', $item) : (string)$item;

        $error = $text($value(['mensaje_error', 'error']));
        $success = $text($value(['mensaje_exito', 'success']));
        $warning = $text($value(['warning']));
        // "info" es un nombre demasiado genérico y suele usarse como variable
        // temporal en controladores. Solo un mensaje explícito debe generar alerta.
        $info = $text($value(['mensaje_info']));

        return compact('error', 'success', 'warning', 'info');
    }
}
