<?php
require_once __DIR__.'/../app/Auth/AuthRepository.php';
require_once __DIR__.'/../app/Auth/PasswordPolicy.php';
require_once __DIR__.'/../app/Auth/AuthService.php';
require_once __DIR__.'/../app/Auth/AuthRoutes.php';
require_once __DIR__.'/../app/Actividades/ActividadRoutes.php';
require_once __DIR__.'/../app/Auth/PasswordResetRepository.php';
require_once __DIR__.'/../app/Auth/PasswordResetService.php';
require_once __DIR__.'/email_service.php';
function auth_repository(PDO $pdo):AuthRepository{return new AuthRepository($pdo);}
function auth_service(PDO $pdo):AuthService{return new AuthService(auth_repository($pdo));}
function password_reset_repository(PDO$pdo):PasswordResetRepository{return new PasswordResetRepository($pdo);}
function password_reset_service(PDO$pdo):PasswordResetService{return new PasswordResetService($pdo,password_reset_repository($pdo));}
