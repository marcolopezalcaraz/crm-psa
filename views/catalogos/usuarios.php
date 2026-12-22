<!DOCTYPE html>
<html lang="es">
<?php include 'components/head.php'; ?>
<body id="page-top">

    <div id="wrapper">
        <?php include 'components/sidebar-dynamic.php'; ?>
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php include 'components/topbar-dynamic.php'; ?>
                
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Catálogo de Usuarios</h1>
                        <a href="<?=SidebarNavigation::dashboardForRole($user_role)?>" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
                            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver al Dashboard
                        </a>
                    </div>
                    <div class="row">
                        <!-- Formulario de Usuario -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">
                                        <?= $usuario_editar ? 'Editar Usuario' : 'Agregar Nuevo Usuario' ?>
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <?php if ($mensaje_error): ?>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i> <?= htmlentities($mensaje_error) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($mensaje_exito): ?>
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="fas fa-check-circle"></i> <?= htmlentities($mensaje_exito) ?>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                    <form action="<?=UsuarioRoutes::dashboard($usuario_editar?['editar'=>(int)$usuario_editar['id']]:[])?>" method="POST">
                                        <input type="hidden" name="accion" value="guardar">
                                        <?php if ($usuario_editar): ?>
                                            <input type="hidden" name="usuario_id" value="<?= $usuario_editar['id'] ?>">
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label for="name" class="font-weight-bold text-primary">Nombre *</label>
                                            <input type="text" name="name" id="name" class="form-control" 
                                                   value="<?= $usuario_editar ? htmlentities($usuario_editar['name']) : '' ?>" 
                                                   required>
                                        </div>
                                        <div class="form-group">
                                            <label for="email" class="font-weight-bold text-primary">Email *</label>
                                            <input type="email" name="email" id="email" class="form-control" 
                                                   value="<?= $usuario_editar ? htmlentities($usuario_editar['email']) : '' ?>" 
                                                   required>
                                        </div>
                                        <?php if ($usuario_editar): ?>
                                            <div class="form-group">
                                                <label for="password" class="font-weight-bold text-primary">Nueva contraseña (dejar vacío para no cambiar)</label>
                                                <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password">
                                                <small class="form-text text-muted">Si se establece una nueva, el usuario deber&aacute; cambiarla en su pr&oacute;ximo ingreso.</small>
                                            </div>
                                        <?php else: ?>
                                            <div class="alert alert-info">
                                                <i class="fas fa-envelope"></i>
                                                El sistema generará una contraseña temporal y la enviará al correo indicado.
                                            </div>
                                        <?php endif; ?>
                                        <div class="form-group">
                                            <label for="rol" class="font-weight-bold text-primary">Rol *</label>
                                            <?php if ($usuario_editar && !empty($usuario_editar['es_super_admin'])): ?>
                                            <input type="hidden" name="rol" value="admin">
                                            <input type="text" class="form-control" value="Superadministrador (Admin protegido)" readonly>
                                            <small class="form-text text-muted">La condición de superadministrador solo puede modificarse mediante el comando interno del servidor.</small>
                                            <?php else: ?>
                                            <select name="rol" id="rol" class="form-control" required>
                                                <option value="">Seleccione un rol</option>
                                                <option value="usuario" <?= $usuario_editar && $usuario_editar['rol'] === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                                                <option value="admin" <?= $usuario_editar && $usuario_editar['rol'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="agente" <?= $usuario_editar && $usuario_editar['rol'] === 'agente' ? 'selected' : '' ?>>Agente</option>
                                            </select>
                                            <?php endif; ?>
                                        </div>
                                        <div class="form-group">
                                            <label for="departamento_id" class="font-weight-bold text-primary">Departamento</label>
                                            <select name="departamento_id" id="departamento_id" class="form-control">
                                                <option value="">Sin departamento</option>
                                                <?php foreach ($departamentos as $departamento): ?>
                                                    <option value="<?= $departamento['id'] ?>" <?= $usuario_editar && $usuario_editar['departamento_id'] == $departamento['id'] ? 'selected' : '' ?>><?= htmlentities($departamento['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label for="cargo_profesional_id" class="font-weight-bold text-primary">Cargo profesional</label>
                                            <select name="cargo_profesional_id" id="cargo_profesional_id" class="form-control">
                                                <option value="">Sin cargo profesional</option>
                                                <?php foreach ($cargos_profesionales as $cargo): ?>
                                                    <option value="<?= (int)$cargo['id'] ?>" <?= $usuario_editar && (int)($usuario_editar['cargo_profesional_id'] ?? 0) === (int)$cargo['id'] ? 'selected' : '' ?>><?= htmlentities($cargo['nombre']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <small class="form-text text-muted">Es obligatorio para el rol Usuario y determina su jerarquía operativa, no sus módulos generales.</small>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary btn-block">
                                                <i class="fas fa-save"></i> 
                                                <?= $usuario_editar ? 'Actualizar Usuario' : 'Agregar Usuario' ?>
                                            </button>
                                        </div>
                                        <?php if ($usuario_editar): ?>
                                            <div class="form-group">
                                                <a href="<?=UsuarioRoutes::dashboard()?>" class="btn btn-secondary btn-block">
                                                    <i class="fas fa-times"></i> Cancelar Edición
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- Lista de Usuarios -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Lista de Usuarios</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="usuariosTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Email</th>
                                                    <th>Rol</th>
                                                    <th>Departamento</th>
                                                    <th>Cargo</th>
                                                    <th>Estado</th>
                                                    <th>Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php if (empty($usuarios)): ?>
                                                    <tr>
                                                        <td colspan="7" class="text-center text-muted">
                                                            <i class="fas fa-info-circle"></i> No hay usuarios registrados
                                                        </td>
                                                    </tr>
                                                <?php else: ?>
                                                    <?php foreach ($usuarios as $usuario): ?>
                                                        <tr>
                                                            <td><?= htmlentities($usuario['name']) ?></td>
                                                            <td><?= htmlentities($usuario['email']) ?></td>
                                                            <td>
                                                                <?php if ($usuario['rol'] === 'admin'): ?>
                                                                    <span class="badge badge-danger">Admin</span>
                                                                <?php elseif ($usuario['rol'] === 'agente'): ?>
                                                                    <span class="badge badge-info">Agente</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary">Usuario</span>
                                                                <?php endif; ?>
                                                                <?php if (!empty($usuario['es_super_admin'])): ?>
                                                                    <span class="badge badge-dark"><i class="fas fa-shield-alt"></i> Superadmin</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?= $usuario['departamento_nombre'] ? htmlentities($usuario['departamento_nombre']) : '<span class="text-muted">-</span>' ?></td>
                                                            <td><?= $usuario['cargo_profesional_nombre'] ? htmlentities($usuario['cargo_profesional_nombre']) : '<span class="text-muted">-</span>' ?></td>
                                                            <td>
                                                                <?php if ($usuario['activo']): ?>
                                                                    <span class="badge badge-success">Activo</span>
                                                                <?php else: ?>
                                                                    <span class="badge badge-secondary">Inactivo</span>
                                                                <?php endif; ?>
                                                            </td>
                                                            <td>
                                                                <?php $puede_gestionar_usuario = empty($usuario['es_super_admin']) || $actor_es_super_admin; ?>
                                                                <?php if ($puede_gestionar_usuario): ?>
                                                                <a href="<?=UsuarioRoutes::dashboard(['editar'=>(int)$usuario['id']])?>"
                                                                   class="btn btn-sm btn-info" title="Editar">
                                                                    <i class="fas fa-edit"></i>
                                                                </a>
                                                                <?php if ((int)$usuario['id'] !== (int)$user_id): ?>
                                                                <form method="POST" action="<?=UsuarioRoutes::dashboard()?>" class="d-inline" onsubmit="return confirm('¿Estás seguro de que quieres <?= $usuario['activo'] ? 'desactivar' : 'activar' ?> este usuario?');">
                                                                    <input type="hidden" name="accion" value="alternar">
                                                                    <input type="hidden" name="usuario_id" value="<?= (int)$usuario['id'] ?>">
                                                                    <button type="submit" class="btn btn-sm <?= $usuario['activo'] ? 'btn-warning' : 'btn-success' ?>" title="<?= $usuario['activo'] ? 'Desactivar' : 'Activar' ?> usuario"><i class="fas fa-power-off"></i></button>
                                                                </form>
                                                                <?php endif; ?>
                                                                <?php else: ?>
                                                                <span class="text-muted small"><i class="fas fa-lock"></i> Cuenta protegida</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include 'components/footer.php'; ?>
        </div>
    </div>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <?php include 'components/modals.php'; ?>
    <?php include 'components/scripts.php'; ?>
    <script src="assets/js/usuarios-catalogo.js?v=<?= (int) (@filemtime(dirname(__DIR__,2).'/assets/js/usuarios-catalogo.js') ?: 1) ?>"></script>
</body>
</html> 
