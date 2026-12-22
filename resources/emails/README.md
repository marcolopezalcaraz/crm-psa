# Plantillas corporativas de correo

Las plantillas HTML se versionan en este directorio. Cada plantilla devuelve la
configuración consumida por `layouts/corporate.php`; la configuración operativa
de los envíos permanece fuera de las vistas.

Estructura:

- `auth/`: acceso temporal y recuperación de contraseña.
- `contratos/`: asignaciones, estados, vencimientos y renovaciones.
- `oportunidades/`: propuestas, cambios de etapa y vencimientos.
- `actividades/`: recordatorios y reportes filtrados enviados desde el perfil.
- `reportes/`: reportes diarios, semanales y mensuales.
- `layouts/`: estructura visual compartida.
- `examples/`: vistas previas sin envío real.

Los envíos manuales de actividades y documentos de oportunidades también usan
estas plantillas. Los destinatarios, copias y adjuntos siguen siendo gestionados
por sus respectivos servicios; la plantilla solo define la presentación.

No incluir credenciales, destinatarios fijos ni lógica de negocio en las
plantillas.
