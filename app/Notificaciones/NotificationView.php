<?php

final class NotificationView
{
    public static function typeBadge(string $type): string
    {
        return match ($type) {
            'recordatorio' => 'warning',
            'actividad_nueva' => 'success',
            'actividad_editada' => 'info',
            'actividad_eliminada' => 'danger',
            'sistema' => 'secondary',
            default => 'primary',
        };
    }

    public static function statusBadge(string $status): string
    {
        return match ($status) {
            'pendiente' => 'warning',
            'enviada' => 'success',
            'fallida' => 'danger',
            'cancelada' => 'secondary',
            default => 'primary',
        };
    }
}
