    <!-- Para USUARIO: Estructura simplificada -->
    <?php if ($user_role === 'usuario'): ?>

        <!-- Mi Perfil -->
        <?php if (hasPagePermission($auth, 'perfil')): ?>
        <li class="nav-item sidebar-section-mi-perfil <?= $current_route === 'perfil' ? 'active' : '' ?>">
            <a class="nav-link" href="<?= ActividadRoutes::perfil() ?>">
                <i class="fas fa-fw fa-user"></i>
                <span>Mi Perfil</span>
            </a>
        </li>
        <?php endif; ?>
        
        <?php if (modulo_contratos_asignaciones_disponible() && hasPagePermission($auth, 'mis-asignaciones')): ?>
        <li class="nav-item sidebar-section-asignacion <?= $current_route === 'mis-asignaciones' ? 'active' : '' ?>">
            <a class="nav-link" href="<?=ContratoRoutes::misAsignaciones()?>">
                <i class="fas fa-fw fa-file-signature"></i>
                <span>Asignación por Contrato</span>
            </a>
        </li>
        <?php endif; ?>
        
    <?php endif; ?>
