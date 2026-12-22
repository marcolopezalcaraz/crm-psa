<?php

final class UsuarioService
{
    private const ROLES = ['admin', 'agente', 'usuario'];

    public function __construct(
        private PDO $pdo,
        private UsuarioRepository $repo,
        private ?SecurityAuditRepository $audit = null
    ) {}

    public function guardar(array $post, int $actorUserId = 0, bool $actorIsSuperAdmin = false): string
    {
        $id = (int)($post['usuario_id'] ?? 0);
        $nombre = trim((string)($post['name'] ?? ''));
        $email = trim((string)($post['email'] ?? ''));
        $rol = (string)($post['rol'] ?? '');
        $departamento = ($post['departamento_id'] ?? '') === '' ? null : (int)$post['departamento_id'];
        $cargoProfesional = ($post['cargo_profesional_id'] ?? '') === '' ? null : (int)$post['cargo_profesional_id'];
        if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array($rol, self::ROLES, true)) {
            throw new InvalidArgumentException('Nombre, correo y rol válidos son obligatorios.');
        }
        if (!$this->repo->departamentoExiste($departamento)) {
            throw new InvalidArgumentException('El departamento seleccionado no existe.');
        }
        if (!$this->repo->cargoProfesionalExiste($cargoProfesional)) {
            throw new InvalidArgumentException('El cargo profesional seleccionado no existe o está inactivo.');
        }
        if ($rol === 'usuario' && $cargoProfesional === null) {
            throw new InvalidArgumentException('El cargo profesional es obligatorio para los usuarios operativos.');
        }
        if ($id) {
            $actual = $this->repo->buscar($id);
            if (!$actual) throw new InvalidArgumentException('El usuario no existe.');
            $this->assertCanManageProtectedUser($actual, $actorUserId, $actorIsSuperAdmin, 'update');
            if (!empty($actual['es_super_admin']) && $rol !== 'admin') {
                $this->denyProtectedAction($actorUserId, $id, 'role_change', 'Un superadministrador debe conservar el rol admin.');
            }
            if ($actual['rol'] === 'admin' && $rol !== 'admin' && !empty($actual['activo']) && $this->repo->administradoresActivos() <= 1) {
                throw new InvalidArgumentException('No se puede quitar el rol al último administrador activo.');
            }
            $password = trim((string)($post['password'] ?? ''));
            if ($password !== '' && strlen($password) < 8) {
                throw new InvalidArgumentException('La nueva contraseña debe tener al menos 8 caracteres.');
            }
            $this->repo->actualizar($id, ['name'=>$nombre,'email'=>$email,'rol'=>$rol,'departamento_id'=>$departamento,'cargo_profesional_id'=>$cargoProfesional,'password'=>$password===''?null:password_hash($password,PASSWORD_DEFAULT)]);
            if (!empty($actual['es_super_admin'])) {
                $this->record($actorUserId, 'super_admin.account_updated', $id);
            }
            return $password === '' ? 'Usuario actualizado exitosamente.' : 'Usuario actualizado. Deberá cambiar la contraseña en su próximo ingreso.';
        }
        $temporal = usuarios_generar_password_temporal();
        $this->pdo->beginTransaction();
        try {
            $this->repo->crear(['name'=>$nombre,'email'=>$email,'rol'=>$rol,'departamento_id'=>$departamento,'cargo_profesional_id'=>$cargoProfesional,'password'=>password_hash($temporal,PASSWORD_DEFAULT)]);
            if (!usuarios_enviar_acceso_temporal($email, $nombre, $temporal)) {
                throw new RuntimeException('No se pudo enviar el correo con el acceso temporal. No se creó el usuario.');
            }
            $this->pdo->commit();
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) $this->pdo->rollBack();
            throw $error;
        }
        return 'Usuario agregado y acceso temporal enviado por correo.';
    }

    public function alternar(int $id, int $usuarioActual, bool $actorIsSuperAdmin = false): string
    {
        if ($id < 1) throw new InvalidArgumentException('Usuario inválido.');
        if ($id === $usuarioActual) throw new InvalidArgumentException('No puedes desactivar tu propio usuario.');
        $usuario = $this->repo->buscar($id);
        if (!$usuario) throw new InvalidArgumentException('El usuario no existe.');
        $this->assertCanManageProtectedUser($usuario, $usuarioActual, $actorIsSuperAdmin, 'status_change');
        $activar = empty($usuario['activo']);
        if (!$activar && !empty($usuario['es_super_admin']) && $this->repo->superAdministradoresActivos() <= 1) {
            $this->denyProtectedAction($usuarioActual, $id, 'deactivate_last', 'No se puede desactivar al último superadministrador activo.');
        }
        if (!$activar && $usuario['rol'] === 'admin' && $this->repo->administradoresActivos() <= 1) {
            throw new InvalidArgumentException('No se puede desactivar al último administrador activo.');
        }
        $this->repo->cambiarEstado($id, $activar);
        if (!empty($usuario['es_super_admin'])) {
            $this->record($usuarioActual, $activar ? 'super_admin.account_enabled' : 'super_admin.account_disabled', $id);
        }
        return $activar ? 'Usuario activado exitosamente.' : 'Usuario desactivado exitosamente.';
    }

    private function assertCanManageProtectedUser(array $target, int $actorUserId, bool $actorIsSuperAdmin, string $action): void
    {
        if (!empty($target['es_super_admin']) && !$actorIsSuperAdmin) {
            $this->denyProtectedAction($actorUserId, (int)$target['id'], $action, 'Solo otro superadministrador puede modificar esta cuenta protegida.');
        }
    }

    private function denyProtectedAction(int $actorUserId, int $targetUserId, string $action, string $message): never
    {
        $this->record($actorUserId, 'super_admin.'.$action.'_denied', $targetUserId);
        throw new InvalidArgumentException($message);
    }

    private function record(int $actorUserId, string $event, int $targetUserId): void
    {
        $this->audit?->record(
            $actorUserId > 0 ? $actorUserId : null,
            $event,
            $targetUserId,
            [],
            trim((string)($_SERVER['REMOTE_ADDR'] ?? '')) ?: null
        );
    }
}
