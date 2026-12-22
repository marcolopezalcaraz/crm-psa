<?php
require_once __DIR__.'/../app/Contactos/ContactosMultipleViewModel.php';
$contactosView = new ContactosMultipleViewModel(get_defined_vars());
require __DIR__.'/../views/components/contactos/formulario_multiple.php';
