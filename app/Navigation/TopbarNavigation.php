<?php

final class TopbarNavigation
{
    public static function profileLink(string $role): string
    {
        require_once __DIR__.'/../Actividades/ActividadRoutes.php';
        return $role === 'admin' ? ActividadRoutes::perfilAdmin() : ActividadRoutes::perfil();
    }

    public static function initials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name), 2) ?: [];
        $initials = count($parts) >= 2
            ? mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1)
            : mb_substr($name, 0, 2);
        return mb_strtoupper($initials);
    }

    public static function notificationIcon(string $type): string
    {
        return match ($type) {
            'recordatorio' => 'clock', 'actividad_nueva' => 'plus-circle',
            'actividad_editada' => 'edit', 'actividad_eliminada' => 'trash',
            'sistema' => 'cog', default => 'bell',
        };
    }

    public static function notificationColor(string $type): string
    {
        return match ($type) {
            'recordatorio' => 'warning', 'actividad_nueva' => 'success',
            'actividad_editada' => 'info', 'actividad_eliminada' => 'danger',
            'sistema' => 'secondary', default => 'primary',
        };
    }
}
