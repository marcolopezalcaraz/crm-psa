<?php
declare(strict_types=1);

$root=dirname(__DIR__,2);
$controlador=(string)file_get_contents($root.'/app/Dashboards/AdminDashboardController.php');
$vista=(string)file_get_contents($root.'/views/dashboards/admin.php');
$css=(string)file_get_contents($root.'/assets/css/dashboard-admin.css');
$errores=[];

foreach(["COALESCE(NULLIF(TRIM(moneda), ''), 'Sin especificar')","COALESCE(NULLIF(TRIM(etapa), ''), 'Sin especificar')","COALESCE(NULLIF(TRIM(estado), ''), 'Sin especificar')",'$formatear_entero','$formatear_pyg','$formatear_usd'] as $marca)if(!str_contains($controlador,$marca))$errores[]='Falta normalización del dashboard: '.$marca;
foreach(['c.valor_contratado, c.moneda, c.estado','cli.nombre cliente_nombre','empresa, estado, valor_estimado'] as $marca)if(!str_contains($controlador,$marca))$errores[]='Falta dato en los listados destacados: '.$marca;
if(!str_contains($controlador,"LOWER(TRIM(COALESCE(estado, ''))) <> 'convertido'"))$errores[]='Top prospectos no excluye los prospectos convertidos';
foreach(['dashboard-summary-card','dashboard-client-name','dashboard-prospect-status','dashboard-contract-meta','cliente_nombre','$formatear_pyg','$formatear_usd'] as $marca)if(!str_contains($vista,$marca))$errores[]='Falta ajuste visual del dashboard: '.$marca;
foreach(['dashboard-primary-card--blue','dashboard-primary-card--navy','dashboard-primary-card--slate','dashboard-primary-card--steel','dashboard-primary-card__label','dashboard-primary-card__icon'] as $marca)if(!str_contains($vista,$marca))$errores[]='Falta jerarquía corporativa de las métricas principales: '.$marca;
foreach(['dashboard-hero-clock','dashboardCurrentDate','dashboardCurrentTime'] as $marca)if(str_contains($vista,$marca))$errores[]='La cabecera conserva la fecha u hora retirada: '.$marca;
foreach(['.dashboard-summary-card','.dashboard-client-name','.dashboard-chart-empty','.dashboard-status-badge','.dashboard-contract-meta','.dashboard-contract-client'] as $marca)if(!str_contains($css,$marca))$errores[]='Falta estilo UX del dashboard: '.$marca;
foreach(['.dashboard-primary-card','.dashboard-primary-card__label','.dashboard-primary-card__icon'] as $marca)if(!str_contains($css,$marca))$errores[]='Falta estilo corporativo de las métricas principales: '.$marca;
foreach(['dashboard-operational-card--normal','dashboard-operational-card--warning','dashboard-operational-card--danger','dashboard-operational-card__title','dashboard-executive-alert--warning','dashboard-executive-alert--danger'] as $marca)if(!str_contains($vista,$marca))$errores[]='Falta jerarquía corporativa en el resumen operativo: '.$marca;
foreach(['.dashboard-operational-card__title','.dashboard-operational-card__value','.dashboard-executive-alert','border-left: 5px solid var(--dashboard-alert-accent)'] as $marca)if(!str_contains($css,$marca))$errores[]='Falta estilo ejecutivo del resumen operativo: '.$marca;
if(!str_contains($css,'--dashboard-operational-accent: #8a3048')||!str_contains($css,'--dashboard-alert-accent: #8a3048'))$errores[]='Las alertas críticas no usan el bordó ejecutivo definido para la marca.';
foreach(['.dashboard-hero-clock','.dashboard-hero-clock__date','.dashboard-hero-clock__time'] as $marca)if(str_contains($css,$marca))$errores[]='Quedó CSS obsoleto del reloj retirado: '.$marca;
if(str_contains($css,'#9a3597 34% 67%'))$errores[]='La línea decorativa conserva el fucsia anterior';
if(str_contains($vista,"htmlentities(\$prospecto['empresa'])"))$errores[]='Top prospectos sigue repitiendo el nombre de empresa';
if(str_contains($vista,'Accesos Rápidos')||str_contains($vista,'dashboard-quick-grid'))$errores[]='El dashboard todavía muestra la sección de accesos rápidos';
$pipeline=strpos($vista,'id="pipelineChart"');$operativo=strpos($vista,'Resumen operativo de contratos');
if($pipeline===false||$operativo===false||$pipeline>$operativo)$errores[]='Los gráficos principales deben aparecer antes del resumen operativo';
if(substr_count($vista,'id="pipelineChart"')!==1||substr_count($vista,'id="contratosEstadoChart"')!==1)$errores[]='Los gráficos principales están ausentes o duplicados';

if($errores){fwrite(STDERR,implode(PHP_EOL,$errores).PHP_EOL);exit(1);}
echo "AdminDashboardUx: OK\n";
