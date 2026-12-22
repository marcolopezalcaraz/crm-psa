<?php

final class SuperAdminService
{
    public function __construct(
        private UsuarioRepository $users,
        private SecurityAuditRepository $audit
    ) {}

    public function enable(int $targetUserId, ?int $actorUserId = null, string $origin = 'cli'): string
    {
        $user = $this->requireEligibleAdmin($targetUserId);
        if (!empty($user['es_super_admin'])) {
            return 'El usuario ya es superadministrador.';
        }

        $this->users->setSuperAdmin($targetUserId, true);
        $this->audit->record($actorUserId, 'super_admin.enabled', $targetUserId, [
            'origin' => $origin,
            'email' => (string) $user['email'],
        ], $this->requestIp());

        return 'Superadministrador habilitado correctamente.';
    }

    public function disable(int $targetUserId, ?int $actorUserId = null, string $origin = 'cli'): string
    {
        $user = $this->users->buscar($targetUserId);
        if (!$user) {
            throw new InvalidArgumentException('El usuario no existe.');
        }
        if (empty($user['es_super_admin'])) {
            return 'El usuario no es superadministrador.';
        }
        if (!empty($user['activo']) && $this->users->superAdministradoresActivos() <= 1) {
            throw new InvalidArgumentException('No se puede quitar el último superadministrador activo.');
        }

        $this->users->setSuperAdmin($targetUserId, false);
        $this->audit->record($actorUserId, 'super_admin.disabled', $targetUserId, [
            'origin' => $origin,
            'email' => (string) $user['email'],
        ], $this->requestIp());

        return 'Superadministrador deshabilitado correctamente.';
    }

    private function requireEligibleAdmin(int $targetUserId): array
    {
        $user = $this->users->buscar($targetUserId);
        if (!$user) {
            throw new InvalidArgumentException('El usuario no existe.');
        }
        if (empty($user['activo']) || (string) $user['rol'] !== 'admin') {
            throw new InvalidArgumentException('El superadministrador debe ser un administrador activo.');
        }
        return $user;
    }

    private function requestIp(): ?string
    {
        $ip = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        return $ip === '' ? null : $ip;
    }
}
