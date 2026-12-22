<?php
require_once __DIR__.'/../app/Crm/CrmVisibility.php';
require_once __DIR__.'/../app/Contactos/ContactoRoutes.php';
require_once __DIR__.'/../app/Contactos/ContactoRepository.php';
require_once __DIR__.'/../app/Contactos/ContactoService.php';
function contactos_repository(PDO $pdo): ContactoRepository { return new ContactoRepository($pdo); }
function contactos_service(PDO $pdo): ContactoService { return new ContactoService(contactos_repository($pdo)); }
