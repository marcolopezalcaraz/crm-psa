-- Acceso compartido al módulo Contactos.
-- Administrador conserva eliminación; agente y usuario pueden consultar,
-- agregar y editar.

START TRANSACTION;

INSERT INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p
  ON p.name IN ('contactos.view', 'contactos.create', 'contactos.edit')
WHERE r.name IN ('agente', 'usuario')
  AND NOT EXISTS (
      SELECT 1
      FROM role_permissions rp
      WHERE rp.role_id = r.id
        AND rp.permission_id = p.id
  );

DELETE rp
FROM role_permissions rp
JOIN roles r ON r.id = rp.role_id
JOIN permissions p ON p.id = rp.permission_id
WHERE r.name IN ('agente', 'usuario')
  AND p.name = 'contactos.delete';

COMMIT;
