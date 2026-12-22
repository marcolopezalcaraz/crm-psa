<?php
$root = dirname(__DIR__, 2);
require_once $root.'/app/Ui/AlertMessages.php';
foreach (['contactos_actualizar.php' => 'contactos.edit', 'contactos-eliminar.php' => 'contactos.delete'] as $file => $permission) {
    $source = file_get_contents($root.'/app/Http/Actions/'.$file);
    if (!str_contains($source, "hasPermission('".$permission."')") || str_contains($source, 'getPagePermissions(')) {
        throw new RuntimeException('Permiso incorrecto para '.$file);
    }
    if (!str_contains($source, 'AuthRoutes::accesoDenegado()')) {
        throw new RuntimeException('La denegación debe usar una ruta pública válida');
    }
}
$source = file_get_contents($root.'/app/Http/Actions/contactos-editar.php');
if (!str_contains($source, "\$error=is_string(\$_GET['error']??null)?\$_GET['error']:'';")) {
    throw new RuntimeException('La edición debe pasar el error al componente de alertas');
}
$contactActions = [
    'contactos-dashboard.php', 'contactos-agregar.php', 'contactos-editar.php',
    'contactos_insertar.php', 'contactos_actualizar.php', 'contactos-eliminar.php',
];
foreach ($contactActions as $file) {
    $source = file_get_contents($root.'/app/Http/Actions/'.$file);
    if (!str_contains($source, 'CrmVisibility::contactScope($auth)')) {
        throw new RuntimeException("{$file} debe utilizar el alcance global de Contactos");
    }
}
$visibility = file_get_contents($root.'/app/Crm/CrmVisibility.php');
if (!str_contains($visibility, 'function contactScope') || !preg_match('/function contactScope\([^)]*\).*?return null;/s', $visibility)) {
    throw new RuntimeException('El directorio de Contactos debe ser global para todos los roles autorizados');
}
$endpoint = file_get_contents($root.'/app/Http/Endpoints/get_contactos_entidad.php');
foreach (['contactos.view', 'contactos.create', 'contactos.edit'] as $permission) {
    if (!str_contains($endpoint, "'{$permission}'")) {
        throw new RuntimeException("El endpoint de contactos no acepta {$permission}");
    }
}
$dashboard = file_get_contents($root.'/views/contactos/contactos-dashboard.php');
foreach (['contactos.create', 'contactos.edit', 'contactos.delete'] as $permission) {
    if (!str_contains($dashboard, "hasPermission('{$permission}')")) {
        throw new RuntimeException("La vista no controla {$permission}");
    }
}
$rbacConfig = file_get_contents($root.'/includes/rbac_config.php');
foreach (['agente', 'usuario'] as $role) {
    if (!preg_match("/'{$role}'\\s*=>\\s*\\[(.*?)\\]/s", $rbacConfig, $match)) {
        throw new RuntimeException("No se encontró la configuración del rol {$role}");
    }
    foreach (['contactos.view', 'contactos.create', 'contactos.edit'] as $permission) {
        if (!str_contains($match[1], "'{$permission}'")) {
            throw new RuntimeException("El rol {$role} no incluye {$permission}");
        }
    }
    if (str_contains($match[1], "'contactos.delete'")) {
        throw new RuntimeException("El rol {$role} no debe eliminar contactos");
    }
}
$alertMessages = AlertMessages::fromVariables(['error' => '<script>mensaje</script>']);
ob_start();
require $root.'/views/components/alerts.php';
$html = ob_get_clean();
if (!str_contains($html, '&lt;script&gt;mensaje&lt;/script&gt;') || str_contains($html, '<script>mensaje')) {
    throw new RuntimeException('El mensaje debe mostrarse escapado');
}
echo "ContactoCorrecciones: OK\n";
