// Manejar cambios en checkboxes de permisos
        $('.permission-checkbox').change(function() {
            const roleId = $(this).data('role-id');
            const permissionId = $(this).data('permission-id');
            const isChecked = $(this).is(':checked');
            
            $('#formAction').val(isChecked ? 'asignar_permiso' : 'remover_permiso');
            $('#formRoleId').val(roleId);
            $('#formPermissionId').val(permissionId);
            
            // Enviar formulario automáticamente
            $('#rbacForm').submit();
        });
