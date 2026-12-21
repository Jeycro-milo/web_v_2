# Manual del software

## Resguardo Indígena de Yascual

Este manual describe las funciones identificadas en el proyecto. El sistema es un sitio institucional con páginas públicas y un panel privado para administrar contenidos, solicitudes y cuentas. Las opciones del panel dependen del rol, los permisos y el estado activo de cada cuenta.

> **Importante:** la integración para importar publicaciones de Facebook aparece como una sección informativa en progreso. No se encontró una conexión implementada con la API de Facebook; el enlace permite visitar la página externa.

## 1. Funciones para visitantes

Las páginas públicas no requieren iniciar sesión.

| Sección | Dirección | Función |
| --- | --- | --- |
| Inicio | `/` | Presenta el sitio, muestra el carrusel vigente y los próximos eventos. |
| Cultura | `/cultura` | Presenta contenidos culturales, el himno con reproductor de audio y la agenda de eventos. |
| Historia | `/historia` | Muestra información institucional editable y lugares sagrados con mapas o rutas. |
| Contactos | `/contactos` | Muestra el directorio, enlaces para llamar, ubicación general y horario de atención. |
| Autoridades y comunidad | `/proyectos` | Presenta las autoridades vigentes y conserva los periodos anteriores como memorias consultables. |
| Galería | `/galeria` | Muestra imágenes cargadas al sitio y permite buscar por texto y filtrar por evento. Incluye una sección visual de Facebook sin importación automática. |
| Documentos | `/documentos` | Permite buscar y filtrar documentos institucionales por categoría y descargar sus archivos. |
| PQRS | `/pqrs` | Permite enviar peticiones, quejas, reclamos y sugerencias. |
| Eventos | `/eventos` | Redirige a la agenda de Cultura. |

Las páginas públicas comparten navegación, información de ubicación, acceso a Contactos, enlace a Facebook y mapa de Yascual. Los títulos, descripciones, URL canónicas y metadatos para compartir en redes se generan desde el layout público.

### Galería e imágenes

- Las imágenes se administran desde el panel y pueden relacionarse con un evento.
- Cada registro de imagen puede tener una imagen principal y hasta dos imágenes adicionales.
- La galería pública muestra hasta 12 imágenes por carga, permite buscar por título o descripción y filtrar por evento.
- Las imágenes se sirven desde el disco público configurado en Laravel.
- La sección de Facebook es solo informativa mientras no se implemente y configure su integración.

### Documentos

- El repositorio público permite buscar por título o descripción y filtrar por categoría.
- Los documentos se descargan desde el sitio.
- Los archivos cargados se guardan en el disco público configurado.

### Solicitudes PQRS

El formulario público recibe los datos y el mensaje de la persona solicitante. El equipo autorizado puede revisar y actualizar la solicitud desde el panel.

## 2. Cuentas y acceso

### Registro y activación

1. La persona solicita una cuenta desde `/register`.
2. El registro queda pendiente y la cuenta permanece inactiva.
3. Un superadministrador revisa la solicitud y genera o regenera un código de activación.
4. La persona utiliza su correo y código en `/verify-code`.
5. Los códigos de activación vencen a los cinco días. Las cuentas inactivas no pueden utilizar las funciones protegidas.

El sitio también cuenta con inicio y cierre de sesión, verificación de correo y recuperación de contraseña mediante enlaces temporales de Laravel. Para enviar mensajes de recuperación, el servidor debe tener un proveedor de correo SMTP configurado.

### Roles

- **Administrador (`admin`):** accede a las funciones de administración permitidas para su cuenta.
- **Superadministrador (`super_admin`):** además de la administración ordinaria, puede gestionar usuarios y permisos, consultar auditoría y restaurar o eliminar definitivamente determinados registros.

Las rutas protegidas requieren autenticación, cuenta activa y, según la operación, el rol o permiso correspondiente.

## 3. Panel de administración

El acceso habitual al panel es desde el menú de usuario después de iniciar sesión. La dirección principal es `/admin/panel`. El panel incluye accesos a las herramientas disponibles para la cuenta.

### Panel de control

Presenta conteos de usuarios, documentos, eventos y PQRS, actividad administrativa reciente y accesos directos.

### Documentos y categorías

1. Crea una categoría desde la administración de Categorías.
2. En Documentos, agrega el título y la descripción, selecciona una categoría y carga el archivo PDF.
3. Guarda el documento para incorporarlo al repositorio público.

Las categorías y documentos existentes se pueden administrar desde el panel. Las acciones de creación, edición o eliminación están sujetas a permisos.

### Contactos

En **Contactos**, el administrador puede agregar y actualizar el nombre, cargo, teléfono y orden de aparición de cada persona. Desmarca **Mostrar en la página pública** para ocultar un contacto; el registro permanece en la base de datos y se puede volver a activar. El directorio público muestra solo los contactos activos.

### Autoridades y comunidad

En **Autoridades y comunidad**, el administrador registra con anticipación el nuevo gobernador, la Corporación y la Guardia Indígena, y define la fecha y hora oficial del cambio. Hasta entonces, el nuevo periodo queda pendiente y la página pública mantiene visibles las autoridades vigentes. Al llegar el momento, el equipo nuevo aparece con el diseño elegido y el anterior pasa automáticamente a ser un álbum publicado al final de la página. Los periodos pueden editarse o eliminarse desde el panel. El formulario ofrece tres diseños y una previsualización que muestra solo las secciones con fotos seleccionadas. El gobernador admite hasta dos fotos, incluida la portada; la Corporación y la Guardia Indígena admiten hasta tres cada una. Al reemplazar fotos, deja vacío el campo de las secciones que quieras conservar; también puedes marcar fotos actuales para retirarlas. Los archivos de imágenes cargadas se borran al reemplazarlas o retirarlas, pero las imágenes compartidas del periodo inicial 2026 se conservan.

### Eventos

Registra el título, descripción, lugar y fecha de inicio. La fecha de finalización es opcional. Los eventos futuros pueden aparecer en Inicio y en la agenda de Cultura; los eventos también pueden relacionarse con imágenes.

### Imágenes

Agrega un título y una descripción, selecciona una fecha si corresponde y, opcionalmente, relaciona la imagen con un evento. Carga la imagen principal y hasta dos imágenes adicionales. Las imágenes pueden mostrarse en Galería y en las secciones que usen sus relaciones.

### Carruseles de Inicio

1. Abre **Carruseles** y asigna un nombre.
2. Define la fecha y hora de inicio; opcionalmente, agrega una fecha y hora de finalización.
3. Carga de 1 a 20 imágenes o videos admitidos.
4. Define la duración de cada elemento, entre 1 y 300 segundos.
5. Guarda y habilita el carrusel.

Límites y comportamiento:

- Tamaño máximo por archivo: 50 MB.
- Formatos: JPG, JPEG, PNG, WEBP, GIF, MP4, WEBM y OGV.
- Se muestra en Inicio el carrusel habilitado que ya inició y que tiene elementos. Si hay varios elegibles, se selecciona el de inicio más reciente.
- La fecha de finalización es opcional. Al vencer, el carrusel deja de mostrarse en Inicio, pero conserva su registro y archivos en el panel.
- Deshabilitarlo lo retira de Inicio sin borrar su contenido.
- Eliminarlo borra el registro y sus archivos.
- El carrusel permite avanzar, retroceder, seleccionar una diapositiva, cerrar y volver a abrir la presentación. Los elementos avanzan según su duración; los videos se reproducen silenciados y en bucle.

### PQRS

El personal autorizado puede revisar los datos de contacto y el mensaje, asignar una persona encargada cuando aplique, cambiar el estado a pendiente, confirmado o respondido y guardar los cambios. También puede eliminar solicitudes.

### Información cultural

Permite crear o editar claves y contenidos que se muestran en Historia.

### Usuarios y permisos (superadministrador)

El superadministrador puede revisar registros pendientes, generar códigos de activación, cambiar roles y permisos y actualizar datos de usuario. Los códigos deben entregarse solo a la persona solicitante.

### Auditoría (superadministrador)

Permite consultar los registros de actividad administrativa y revisar el detalle de eventos registrados.

### Papelera y restauración (superadministrador)

Para ciertos documentos, imágenes y eventos, el superadministrador puede restaurar registros eliminados o eliminarlos definitivamente. La eliminación definitiva no debe usarse si se necesita recuperar el contenido.

### Perfil

La persona autenticada puede actualizar la información de su perfil y contraseña. En equipos compartidos, debe cerrar sesión al terminar.

## 4. Automatizaciones y mantenimiento

El scheduler de Laravel incluye tareas horarias para podar registros antiguos de auditoría y PQRS. La aplicación debe ejecutar el scheduler regularmente en el servidor para que esas tareas se procesen.

Los archivos públicos usan el disco `public` de Laravel. De forma predeterminada, la raíz es `storage/app/public`; el entorno puede cambiarla con `PUBLIC_DISK_ROOT`. Las rutas de imágenes y elementos de carrusel se guardan como rutas relativas y Laravel genera las URL públicas. Cambiar la raíz no mueve por sí mismo los archivos ya existentes.

El proyecto tiene soporte para metadatos SEO, datos estructurados de la organización, `public/robots.txt` y `/sitemap.xml`. Laravel genera el sitemap con las rutas públicas y los álbumes guardados.

## 5. Tecnología y requisitos

- PHP 8.2 o superior y Laravel 12.
- Vistas renderizadas en el servidor con Blade.
- Alpine.js para interacciones ligeras del navegador.
- Vite y Tailwind CSS para los recursos de frontend.
- Composer, Node.js y npm para instalar dependencias y compilar recursos.
- MySQL/MariaDB recomendado para producción; Laravel admite otras bases de datos configuradas.

Para desarrollo, el flujo general es instalar dependencias con Composer y npm, configurar `.env` y la base de datos, ejecutar migraciones, compilar el frontend y levantar Laravel. Los comandos detallados están en [README.md](./README.md).

## 6. Seguridad y operación

- Nunca publiques `.env`, contraseñas, tokens ni credenciales de producción.
- No ejecutes seeders en la base de datos de producción: pueden crear cuentas de desarrollo.
- Antes de migrar una base de datos de producción, realiza una copia de seguridad.
- Mantén `APP_DEBUG=false` en producción y configura `APP_URL` con el dominio correcto.
- Verifica que el proceso PHP pueda leer y escribir en la raíz configurada para los archivos públicos.
- No uses permisos `777`.
- En el despliegue reportado para Hostinger, la aplicación Laravel se mantiene fuera de `public_html`; revisa las rutas reales del servidor antes de copiar o actualizar archivos.
- La carpeta `public/build` debe corresponder a los recursos compilados de la versión desplegada.
- Configura el cron del servidor para ejecutar el scheduler de Laravel.

## 7. Funciones pendientes o que dependen del entorno

- **Facebook:** la interfaz y el enlace externo existen; no se identificó un cliente de Graph API ni una carga automática de publicaciones. Para integrar esta función se requieren configuración de Meta, permisos, credenciales protegidas en el servidor y lógica backend que entregue publicaciones a la vista.
- **Correo:** la recuperación de contraseña depende de la configuración SMTP del entorno.
- **Archivos:** que los archivos cargados sean accesibles depende de que el disco público, `PUBLIC_DISK_ROOT`, `APP_URL` y los permisos estén configurados correctamente.
- **Tareas periódicas:** la limpieza programada depende de que el cron ejecute el scheduler.
- **Despliegue:** los detalles de Hostinger reflejan una configuración reportada y deben contrastarse con el entorno real antes de ejecutar cambios.

## Prompt para pedirle a ChatGPT que genere o actualice el manual

Puedes copiar el siguiente texto y adjuntar o proporcionar el repositorio actualizado:

```text
Actúa como redactor técnico y analiza el código fuente del proyecto antes de escribir.

Genera o actualiza un manual completo en español para el software "Resguardo Indígena de Yascual", una aplicación Laravel 12 con PHP 8.2 o superior.

Requisitos:
1. Usa el repositorio actual como fuente de verdad. Revisa las rutas, controladores, modelos, vistas, migraciones, middleware, comandos programados, configuración y README.
2. Documenta por separado las funciones para visitantes, el acceso y las cuentas, el panel administrativo, los permisos por rol, los archivos, las automatizaciones, los requisitos técnicos y el mantenimiento.
3. Para cada función, indica qué puede hacer la persona usuaria y, cuando sea útil, la ruta o los pasos para utilizarla.
4. Distingue claramente entre funciones implementadas, funciones incompletas y funciones que dependen de la configuración del servidor. No presentes enlaces o pantallas informativas como integraciones funcionales.
5. No inventes rutas, límites, roles, flujos, formatos admitidos, credenciales ni capacidades. Si algo no se puede comprobar en el código, indícalo expresamente como no verificado.
6. Conserva las advertencias de seguridad: no revelar secretos, no usar credenciales de desarrollo en producción, respaldar la base de datos antes de migrar y no ejecutar seeders en producción.
7. Describe el frontend según el proyecto: Blade para las vistas, Alpine.js para interacciones ligeras, Vite y Tailwind CSS. No describas el carrusel como Vue.
8. Explica las variables y configuraciones de entorno solo si aparecen en el proyecto; nunca escribas valores secretos ni rutas de producción supuestas.
9. Escribe en español claro, con títulos, tablas y listas que faciliten la consulta. Incluye una introducción, guía de uso, guía administrativa, solución básica de problemas y una sección de limitaciones o funciones pendientes.
10. Entrega el resultado como Markdown listo para guardarse en manual.md. Antes de finalizar, comprueba que cada afirmación funcional esté respaldada por el código o identifícala como información por verificar.
```
