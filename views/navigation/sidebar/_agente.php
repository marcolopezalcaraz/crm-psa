    <!-- Para AGENTE: Estructura simplificada -->
    <?php if ($user_role === 'agente'): ?>
        
        <!-- Dashboard Detallado -->
        <?php if (hasPagePermission($auth, 'actividades/detallado')): ?>
        <li class="nav-item <?= $current_route === 'actividades/detallado' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= ActividadRoutes::detallado() ?>">
                <i class="fas fa-fw fa-chart-bar"></i>
                <span>Dashboard Detallado</span>
            </a>
        </li>
        <?php endif; ?>
        
        <!-- Registros -->
        <?php if (hasPagePermission($auth, 'actividades/registros')): ?>
        <li class="nav-item <?= $current_route === 'actividades/registros' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= ActividadRoutes::registros() ?>">
                <i class="fas fa-fw fa-list"></i>
                <span>Ver Registros</span>
            </a>
        </li>
        <?php endif; ?>
        <hr class="sidebar-divider">
        <!-- Actividades -->
        <?php if (hasPagePermission($auth, 'catalogos/actividades')): ?>
        <li class="nav-item <?= $current_route === 'catalogos/actividades' ? 'active' : '' ?>">
            <a class="nav-link" href="<?=CatalogoRoutes::actividades()?>">
                <i class="fas fa-fw fa-clipboard-list"></i>
                <span>+ Actividades</span>
            </a>
        </li>
        <?php endif; ?>
        
        <!-- Clientes -->
        <?php if (hasPagePermission($auth, 'administracion/clientes')): ?>
        <li class="nav-item <?= $current_route === 'administracion/clientes' ? 'active' : '' ?>">
            <a class="nav-link" href="<?=ClienteRoutes::catalogo()?>">
                <i class="fas fa-fw fa-user-plus"></i>
                <span>+ Clientes</span>
            </a>
        </li>
        <?php endif; ?>
        
        <?php if (modulo_contratos_asignaciones_disponible() && hasPagePermission($auth, 'contratos/asignaciones')): ?>
        <li class="nav-item <?= str_starts_with($current_route, 'contratos/asignaciones') ? 'active' : '' ?>">
            <a class="nav-link" href="<?=ContratoRoutes::asignaciones()?>">
                <i class="fas fa-fw fa-file-signature"></i>
                <span>Asignación por Contrato</span>
            </a>
        </li>
        <?php endif; ?>
        <hr class="sidebar-divider">
        <!-- Mi Perfil -->
        <?php if (hasPagePermission($auth, 'perfil')): ?>
        <li class="nav-item <?= $current_route === 'perfil' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= ActividadRoutes::perfil() ?>">
                <i class="fas fa-fw fa-user"></i>
                <span>Mi Perfil</span>
            </a>
        </li>
        <?php endif; ?>
        

        
    <?php endif; ?>
