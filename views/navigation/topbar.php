<!-- Topbar -->
<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
        <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto">

        <!-- Nav Item - Notifications -->
        <?php include 'components/notifications-dropdown.php'; ?>

        <!-- Nav Item - User Information -->
        <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-700 font-weight-bold js-current-user-name" style="font-size: 0.95rem;"><?= htmlentities($user_name) ?></span>
                <?php if ($user_is_super_admin): ?>
                <span class="badge badge-dark mr-2 d-none d-lg-inline"><i class="fas fa-shield-alt"></i> Superadmin</span>
                <?php endif; ?>
                <span class="mr-2 d-lg-none text-gray-700 font-weight-bold js-current-user-initials" style="font-size: 0.9rem;"><?= htmlentities($user_initials) ?></span>
                <img class="img-profile rounded-circle js-user-profile-image" src="<?=htmlspecialchars($profile_photo_url,ENT_QUOTES,'UTF-8')?>" alt="Foto de <?=htmlspecialchars($user_name,ENT_QUOTES,'UTF-8')?>" onerror="this.onerror=null;this.src='img/undraw_profile.svg';">
            </a>
            <!-- Dropdown - User Information -->
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                aria-labelledby="userDropdown">
                <button class="dropdown-item" type="button" data-toggle="modal" data-target="#userProfileModal">
                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                    Mi Perfil
                </button>
                
                <!-- Opciones adicionales según el rol -->
                <?php if ($user_role === 'admin'): ?>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?=UsuarioRoutes::permisos()?>">
                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                    Administración de Permisos
                </a>
                <?php endif; ?>
                
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="<?=AuthRoutes::logout()?>">
                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Cerrar Sesión
                </a>
            </div>

            <aside class="user-profile-intro js-user-profile-intro" aria-labelledby="userProfileIntroTitle" hidden>
                <span class="user-profile-intro__arrow" aria-hidden="true"></span>
                <button class="user-profile-intro__close js-user-profile-intro-dismiss" type="button" aria-label="Cerrar aviso">&times;</button>
                <span class="user-profile-intro__badge"><i class="fas fa-star mr-1"></i>NUEVO</span>
                <strong id="userProfileIntroTitle">Personalizá tu perfil</strong>
                <p>Ahora podés agregar tu foto y cambiar tu contraseña desde este menú.</p>
                <div class="user-profile-intro__actions">
                    <button class="btn btn-sm user-profile-intro__secondary js-user-profile-intro-dismiss" type="button">Ahora no</button>
                    <button class="btn btn-sm user-profile-intro__primary js-user-profile-intro-configure" type="button"><i class="fas fa-user-cog mr-1"></i>Configurar ahora</button>
                </div>
            </aside>
        </li>

    </ul>

</nav>
<!-- End of Topbar -->

<?php require dirname(__DIR__).'/components/user-profile-modal.php'; ?>
