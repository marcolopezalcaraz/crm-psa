# Frente público progresivo

Esta carpeta permite probar rutas limpias sin modificar todavía el DocumentRoot ni las URLs históricas. Durante esta etapa redirige a la entrada compatible de la raíz para conservar correctamente CSS, JavaScript e imágenes.

Ejemplos locales:

- `/diseno/public/?route=clientes`
- `/diseno/public/contactos`
- `/diseno/public/oportunidades`

No se debe apuntar producción a `public/` hasta migrar también los recursos estáticos (`assets`, `css`, `js`, `img`, `vendor`) y comprobar todos los enlaces relativos. Mientras tanto, las entradas PHP de la raíz son adaptadores compatibles y este enrutador funciona como transición.
