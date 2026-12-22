    <!-- Para ADMIN: Estructura completa como el original -->
    <?php if ($user_role === 'admin'): ?>
        
        <!-- CRM Section -->
        <?php if (hasModulePermission($auth, 'crm')): ?>
        <?php
        $crm_menu_abierto = preg_match('#^(prospectos|oportunidades|clientes|contratos|conversiones|contactos|seguimientos)(/|$)#', $current_route) === 1;
        $oportunidades_dashboard_activo = str_starts_with($current_route, 'oportunidades')
            && $current_route !== 'oportunidades/propuestas';
        $oportunidades_propuestas_activo = ($current_route === 'oportunidades/propuestas');
        $oportunidades_submenu_abierto = $oportunidades_propuestas_activo;
        ?>
        <li class="nav-item sidebar-section-crm <?= $crm_menu_abierto ? 'active' : '' ?>">
            <a class="nav-link collapsed"
               href="#"
               data-toggle="collapse"
               data-target="#collapseCRM"
               aria-expanded="false"
               aria-controls="collapseCRM">
                <i class="fas fa-fw fa-database"></i>
                <span>CRM</span>
            </a>
            <div id="collapseCRM"
                 class="collapse"
                 aria-labelledby="headingCRM"
                 data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <?php if ($auth->hasPermission('prospectos.view')): ?>
                    <a class="collapse-item <?= str_starts_with($current_route, 'prospectos') ? 'active' : '' ?>" href="<?= ProspectoRoutes::dashboard() ?>">
                        <i class="fas fa-fw fa-user-plus"></i> Prospectos
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('oportunidades.view')): ?>
                    <div class="sidebar-oportunidades-wrap">
                        <div class="sidebar-oportunidades-row">
                            <a class="collapse-item sidebar-oportunidades-link <?= $oportunidades_dashboard_activo ? 'active' : '' ?>"
                               href="<?= OportunidadRoutes::dashboard() ?>">
                                <i class="fas fa-fw fa-bullseye"></i> Oportunidades
                            </a>
                            <button type="button"
                                    class="sidebar-oportunidades-toggle <?= $oportunidades_submenu_abierto ? '' : 'collapsed' ?>"
                                    data-toggle="collapse"
                                    data-target="#collapseOportunidadesCRM"
                                    aria-expanded="<?= $oportunidades_submenu_abierto ? 'true' : 'false' ?>"
                                    aria-controls="collapseOportunidadesCRM"
                                    title="Mostrar propuestas">
                                <i class="fas fa-chevron-down" aria-hidden="true"></i>
                                <span class="sr-only">Propuestas</span>
                            </button>
                        </div>
                        <div id="collapseOportunidadesCRM"
                             class="collapse sidebar-oportunidades-submenu<?= $oportunidades_submenu_abierto ? ' show' : '' ?>">
                            <a class="collapse-item <?= $oportunidades_propuestas_activo ? 'active' : '' ?>"
                               href="<?= OportunidadRoutes::propuestas() ?>">
                                <i class="fas fa-fw fa-file-alt"></i> Propuestas
                            </a>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('clientes.view')): ?>
                    <a class="collapse-item <?= str_starts_with($current_route, 'clientes') ? 'active' : '' ?>" href="<?= ClienteRoutes::dashboard() ?>">
                        <i class="fas fa-fw fa-users"></i> Clientes
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('contratos.view')): ?>
                    <a class="collapse-item <?= $current_route === 'contratos' ? 'active' : '' ?>" href="<?= ContratoRoutes::dashboard() ?>">
                        <i class="fas fa-fw fa-file-contract"></i> Contratos
                    </a>
                    <?php endif; ?>
                    <?php if (modulo_contratos_asignaciones_disponible() && $auth->hasPermission('contratos_asignaciones.view')): ?>
                    <a class="collapse-item <?= str_starts_with($current_route, 'contratos/asignaciones') ? 'active' : '' ?>" href="<?=ContratoRoutes::asignaciones()?>">
                        <i class="fas fa-fw fa-file-signature"></i> Asignación por Contrato
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('conversiones.view')): ?>
                    <a class="collapse-item <?= $current_route === 'conversiones' ? 'active' : '' ?>" href="<?=ConversionRoutes::dashboard()?>">
                        <i class="fas fa-fw fa-exchange-alt"></i> Conversiones
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('contactos.view')): ?>
                    <a class="collapse-item <?= str_starts_with($current_route, 'contactos') ? 'active' : '' ?>" href="<?=ContactoRoutes::dashboard()?>">
                        <i class="fas fa-fw fa-address-book"></i> Contactos
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('seguimiento.view')): ?>
                    <a class="collapse-item <?= str_starts_with($current_route, 'seguimientos') ? 'active' : '' ?>" href="<?=SeguimientoRoutes::dashboard()?>">
                        <i class="fas fa-fw fa-chart-line"></i> Seguimiento
                    </a>
                    <?php endif; ?>
                    
                </div>
            </div>
        </li>
        <?php endif; ?>
        
        <hr class="sidebar-divider">
        
        <!-- Catálogos Section -->
        <?php if (hasModulePermission($auth, 'administracion')): ?>
        <?php
        $administracion_menu_abierto = str_starts_with($current_route, 'administracion/')
            || str_starts_with($current_route, 'catalogos/')
            || $current_route === 'usuarios'
            || $current_route === 'cotizador';
        ?>
        <li class="nav-item sidebar-section-administracion <?= $administracion_menu_abierto ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseCatalogos" aria-expanded="false" aria-controls="collapseCatalogos">
                <i class="fas fa-fw fa-folder"></i>
                <span>Administración</span>
            </a>
            <div id="collapseCatalogos" class="collapse" aria-labelledby="headingCatalogos" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <?php if ($auth->hasPermission('actividades.catalogo')): ?>
                    <a class="collapse-item <?= $current_route === 'catalogos/actividades' ? 'active' : '' ?>" href="<?=CatalogoRoutes::actividades()?>">
                        <i class="fas fa-fw fa-clipboard-list"></i> + Actividades
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('servicios.catalogo')): ?>
                    <a class="collapse-item <?= $current_route === 'catalogos/servicios' ? 'active' : '' ?>" href="<?=CatalogoRoutes::servicios()?>">
                        <i class="fas fa-fw fa-cogs"></i> + Servicios
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('categorias.manage')): ?>
                    <a class="collapse-item <?= $current_route === 'administracion/categorias' ? 'active' : '' ?>" href="<?=CatalogoRoutes::categorias()?>">
                        <i class="fas fa-fw fa-tags"></i> + Categorías
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('usuarios.manage')): ?>
                    <a class="collapse-item <?= $current_route === 'usuarios' ? 'active' : '' ?>" href="<?=UsuarioRoutes::dashboard()?>">
                        <i class="fas fa-fw fa-users-cog"></i> + Usuarios
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->isAdmin()): ?>
                    <a class="collapse-item <?= $current_route === 'administracion/tareas-contractuales' ? 'active' : '' ?>" href="<?=ContratoRoutes::catalogoTareas()?>">
                        <i class="fas fa-fw fa-tasks"></i> + Tareas contractuales
                    </a>
                    <a class="collapse-item <?= $current_route === 'administracion/control-economico' ? 'active' : '' ?>" href="<?=ContratoEconomicoRoutes::administracion()?>">
                        <i class="fas fa-fw fa-coins"></i> + Control económico
                    </a>
                    <a class="collapse-item <?= $current_route === 'cotizador' ? 'active' : '' ?>" href="<?=CotizadorRoutes::dashboard()?>">
                        <i class="fas fa-fw fa-calculator"></i> + Cotizador
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('clientes.catalogo')): ?>
                    <a class="collapse-item <?= $current_route === 'administracion/clientes' ? 'active' : '' ?>" href="<?=ClienteRoutes::catalogo()?>">
                        <i class="fas fa-fw fa-building"></i> + Clientes
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('entes.manage')): ?>
                    <a class="collapse-item <?= $current_route === 'administracion/entes' ? 'active' : '' ?>" href="<?=CatalogoRoutes::entes()?>">
                        <i class="fas fa-fw fa-university"></i> + Entes
                    </a>
                    <?php endif; ?>
                    <?php if ($auth->hasPermission('rubros.manage')): ?>
                    <a class="collapse-item <?= $current_route === 'administracion/rubros' ? 'active' : '' ?>" href="<?=CatalogoRoutes::rubros()?>">
                        <i class="fas fa-fw fa-industry"></i> + Rubros
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </li>
        <?php endif; ?>
        
        <hr class="sidebar-divider">
        
        <!-- Control de Actividades Section -->
        <?php
        $actividades_menu_abierto = $current_route === 'perfil'
            || $current_route === 'dashboard-actividades'
            || str_starts_with($current_route, 'actividades/detallado')
            || str_starts_with($current_route, 'actividades/registros')
            || $current_route === 'reportes/clientes';
        ?>
        <li class="nav-item sidebar-section-actividades <?= $actividades_menu_abierto ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseActividades" aria-expanded="false" aria-controls="collapseActividades">
                <i class="fas fa-fw fa-tasks"></i>
                <span>Control de Actividades</span>
            </a>
            <div id="collapseActividades" class="collapse" aria-labelledby="headingActividades" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= $current_route === 'perfil' ? 'active' : '' ?>" href="<?= ActividadRoutes::perfil() ?>">
                        <i class="fas fa-fw fa-tasks"></i> Mis Actividades
                    </a>
                    <a class="collapse-item <?= $current_route === 'dashboard-actividades' ? 'active' : '' ?>" href="<?= ActividadRoutes::dashboardAgente() ?>">
                        <i class="fas fa-fw fa-user-tie"></i> Dashboard Principal
                    </a>
                    <a class="collapse-item <?= $current_route === 'actividades/detallado/admin' ? 'active' : '' ?>" href="<?= ActividadRoutes::detallado(true) ?>">
                        <i class="fas fa-fw fa-chart-pie"></i> Dashboard Histórico
                    </a>
                    <a class="collapse-item <?= $current_route === 'actividades/registros/admin' ? 'active' : '' ?>" href="<?= ActividadRoutes::registros(true) ?>">
                        <i class="fas fa-fw fa-clipboard-list"></i> Ver Registros
                    </a>
                    <a class="collapse-item <?= $current_route === 'reportes/clientes' ? 'active' : '' ?>" href="<?= ClienteRoutes::reporte() ?>">
                        <i class="fas fa-fw fa-chart-bar"></i> Reporte de Clientes
                    </a>
                </div>
            </div>
        </li>
        
        <hr class="sidebar-divider">
        
        <!-- Perfil Section -->
        <?php $perfil_menu_abierto = in_array($current_route, ['perfil/admin', 'actividades/crm'], true); ?>
        <li class="nav-item sidebar-section-perfil <?= $perfil_menu_abierto ? 'active' : '' ?>">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePerfil" aria-expanded="false" aria-controls="collapsePerfil">
                <i class="fas fa-fw fa-user"></i>
                <span>Perfil</span>
            </a>
            <div id="collapsePerfil" class="collapse" aria-labelledby="headingPerfil" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item <?= $current_route === 'perfil/admin' ? 'active' : '' ?>" href="<?= ActividadRoutes::perfilAdmin() ?>">
                        <i class="fas fa-fw fa-user-edit"></i> Mi Perfil
                    </a>
                <a class="collapse-item <?= $current_route === 'actividades/crm' ? 'active' : '' ?>" href="<?=ActividadRoutes::crm()?>">
                        <i class="fas fa-fw fa-tasks"></i> Actividades CRM
                    </a>
                </div>
            </div>
        </li>
        
    <?php endif; ?>
