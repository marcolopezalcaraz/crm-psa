<?php

$root = dirname(__DIR__, 2);
require_once $root.'/app/Contactos/ContactoFormViewModel.php';
require_once $root.'/app/Contactos/ContactosMultipleViewModel.php';
require_once $root.'/app/Http/RouteRegistry.php';

$routes = RouteRegistry::routes();
foreach ([
    'contactos' => 'app/Http/Actions/contactos-dashboard.php',
    'contactos/nuevo' => 'app/Http/Actions/contactos-agregar.php',
    'contactos/editar' => 'app/Http/Actions/contactos-editar.php',
    'contactos/eliminar' => 'app/Http/Actions/contactos-eliminar.php',
    'contactos/guardar' => 'app/Http/Actions/contactos_insertar.php',
    'contactos/actualizar' => 'app/Http/Actions/contactos_actualizar.php',
    'contactos/entidad' => 'app/Http/Endpoints/get_contactos_entidad.php',
] as $route => $target) {
    assert(($routes[$route] ?? null) === $target);
}

$create = new ContactoFormViewModel(null, [['id' => 1]], [['id' => 2]]);
assert($create->editing === false);
assert($create->action === '/contactos/guardar');
assert($create->values['canal_preferido'] === 'email');
assert(count($create->clientes) === 1 && count($create->prospectos) === 1);

$edit = new ContactoFormViewModel(['id' => 8, 'nombre' => '<Marco>', 'tipo_cliente' => 'cliente'], [], []);
assert($edit->editing === true);
assert($edit->action === '/contactos/actualizar');
assert($edit->value('nombre') === '&lt;Marco&gt;');
assert($edit->selected('tipo_cliente', 'cliente') === 'selected');

$multiple = new ContactosMultipleViewModel(['contactos' => [], 'contactos_modo_agregar' => true]);
assert($multiple->addMode === true);
assert(count($multiple->blocks) === 1);
assert($multiple->escape('<script>') === '&lt;script&gt;');

$formView = file_get_contents($root.'/views/contactos/_formulario.php');
assert(str_contains($formView, 'data-contacto-form'));
assert(str_contains($formView, '$contactoFormId'));
assert(str_contains($formView, '$contactoDataId'));
assert(!str_contains(file_get_contents($root.'/views/contactos/contactos-agregar.php'), '<form action='));
assert(!str_contains(file_get_contents($root.'/views/contactos/contactos-editar.php'), '<form action='));

$dashboardView = file_get_contents($root.'/views/contactos/contactos-dashboard.php');
assert(str_contains($dashboardView, 'id="contactoCrearModal"'));
assert(str_contains($dashboardView, 'id="contactoEditarModal"'));
assert(str_contains($dashboardView, 'class="btn btn-warning btn-sm js-editar-contacto"'));
assert(str_contains($dashboardView, 'data-contacto='));
assert(str_contains($dashboardView, 'contactos-formulario.js'));

$insertAction = file_get_contents($root.'/app/Http/Actions/contactos_insertar.php');
$updateAction = file_get_contents($root.'/app/Http/Actions/contactos_actualizar.php');
assert(str_contains($insertAction, "'modal'=>'crear'"));
assert(str_contains($updateAction, "'modal'=>'editar'"));

echo "ContactoFormViewModel: OK\n";
