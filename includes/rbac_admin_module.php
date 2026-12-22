<?php
require_once __DIR__.'/../app/Rbac/RbacAdminRepository.php';
require_once __DIR__.'/../app/Rbac/RbacAdminService.php';
function rbac_admin_repository(PDO$pdo):RbacAdminRepository{return new RbacAdminRepository($pdo);}
function rbac_admin_service(PDO$pdo):RbacAdminService{return new RbacAdminService(rbac_admin_repository($pdo));}
