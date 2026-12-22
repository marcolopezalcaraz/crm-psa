<?php

require_once __DIR__.'/../app/Security/SecurityAuditRepository.php';
require_once __DIR__.'/../app/Security/SuperAdminService.php';

function security_audit_repository(PDO $pdo): SecurityAuditRepository
{
    return new SecurityAuditRepository($pdo);
}

function super_admin_service(PDO $pdo): SuperAdminService
{
    require_once __DIR__.'/usuarios_module.php';
    return new SuperAdminService(usuarios_repository($pdo), security_audit_repository($pdo));
}
