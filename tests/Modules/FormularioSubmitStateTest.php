<?php
$root=dirname(__DIR__,2);$errors=[];
$forms=[
    'views/prospectos/_formulario.php'=>'prospectoForm',
    'views/oportunidades/agregar.php'=>'oportunidadForm',
    'views/oportunidades/editar.php'=>'oportunidadForm',
    'views/clientes/agregar.php'=>'clienteForm',
    'views/clientes/editar.php'=>'clienteForm',
    'views/contratos/agregar.php'=>'contratoForm',
    'views/contratos/editar.php'=>'contratoForm',
];
foreach($forms as$file=>$id){$content=file_get_contents($root.'/'.$file);if(!str_contains($content,'id="'.$id.'"'))$errors[]="{$file} no identifica su formulario principal";}
$scripts=[
    'assets/js/prospectos-servicios.js'=>'#prospectoForm',
    'assets/js/clientes-formulario.js'=>'#clienteForm',
    'assets/js/clientes-editar.js'=>'#clienteForm',
    'assets/js/contratos-agregar.js'=>'#contratoForm',
    'assets/js/contratos-editar.js'=>'#contratoForm',
    'assets/js/oportunidades-editar.js'=>'#oportunidadForm',
];
foreach($scripts as$file=>$selector){$content=file_get_contents($root.'/'.$file);if(!str_contains($content,$selector))$errors[]="{$file} no limita la validación a {$selector}";}
$global=file_get_contents($root.'/assets/js/common.js');foreach(['restoreFormSubmitState','submit-state:restore','pageshow','checkValidity']as$required)if(!str_contains($global,$required))$errors[]="Falta restauración global: {$required}";
if($errors){fwrite(STDERR,implode(PHP_EOL,$errors).PHP_EOL);exit(1);}echo "FormularioSubmitState: OK\n";
