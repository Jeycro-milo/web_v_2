# Resguardo Indígena de Yascual

Sitio web institucional para compartir información del Resguardo Indígena de Yascual, su territorio, cultura, agenda y servicios comunitarios. También incluye un panel privado para administrar contenidos, usuarios y solicitudes.

## Contenido del sitio

| Sección | Ruta | Contenido y funciones |
| --- | --- | --- |
| Inicio | `/` | Presentación institucional, carrusel programado de portada y próximos eventos. |
| Cultura | `/cultura` | Himno del Resguardo con reproductor de audio, historia, territorio, tradiciones, lengua ancestral y agenda cultural. |
| Historia | `/historia` | Información institucional editable y lugares sagrados con mapas y rutas. |
| Contactos | `/contactos` | Directorio de funcionarios, enlaces para llamar, ubicación general y horario de atención. |
| Autoridades y comunidad | `/proyectos` | Muestra las autoridades vigentes y conserva automáticamente los periodos anteriores como memorias consultables. |
| Galería | `/galeria` | Separa las fotografías publicadas en el sitio del espacio preparado para integrar publicaciones de Facebook; permite buscar y filtrar las imágenes del sitio. La integración con Facebook está en progreso (15 %) y aún no trae ni publica contenido automáticamente. |
| Documentos | `/documentos` | Repositorio de documentos institucionales PDF, con categorías, búsqueda, filtros y descarga. |
| PQRS | `/pqrs` | Formulario público para enviar peticiones, quejas, reclamos y sugerencias. |
| Eventos | `/eventos` | Redirige a Cultura, donde se presenta la agenda de eventos. |

Las páginas públicas comparten navegación, identidad visual, información de ubicación, acceso a Contactos, enlace a Facebook y mapa de Yascual.

## Guía paso a paso para administrar el sitio

### 1. Ingresar al panel

1. Abre `/login` e inicia sesión con una cuenta activa.
2. Si tu cuenta tiene rol de administrador, entra al **Panel** desde el menú de usuario. También puedes abrir `/admin/panel`.
3. Usa el menú lateral para ir a Contactos, Autoridades y comunidad, Documentos, Eventos, Imágenes, Carruseles, PQRS o Información cultural.
4. Super Admin también dispone de **Usuarios** y **Auditoría**. Las opciones visibles dependen del rol y los permisos de la cuenta.

Guarda los cambios desde el formulario de cada sección. El sitio público refleja el contenido según las reglas descritas abajo; si no ves un cambio, vuelve a cargar la página.

### 2. Publicar contenido

- **Organizar documentos:** primero entra a **Categorías** y crea una categoría. Luego ve a **Documentos**, selecciona esa categoría, escribe el título y la descripción, carga el PDF y pulsa **Subir documento**. Los PDF aparecen en la página pública **Documentos** y se pueden descargar.
- **Publicar imágenes:** ve a **Imágenes**, agrega un título descriptivo y una descripción, selecciona una fecha si corresponde y, opcionalmente, relaciona la imagen con un evento. Carga la imagen principal y, si lo necesitas, hasta dos imágenes adicionales. Pulsa **Subir imagen**. El nombre de cada archivo nuevo se genera a partir del título; si editas una imagen ya publicada y quieres cambiar su nombre, vuelve a cargar el archivo. Las imágenes pueden aparecer en **Galería** y en las secciones relacionadas con su evento.
- **Crear un evento:** en **Eventos**, completa el título, descripción, lugar y fecha de inicio. La fecha de finalización es opcional. Al pulsar **Crear evento**, los eventos futuros se muestran en la portada y en la agenda de **Cultura**. Puedes editar sus datos desde la lista o eliminarlos.
- **Administrar Contactos:** abre **Contactos** en el panel para agregar o modificar nombre, cargo, teléfono y orden. Desmarca **Mostrar en la página pública** para ocultar a una persona sin borrar su registro.
- **Programar autoridades por periodo:** abre **Autoridades y comunidad**, registra el nuevo equipo y define la fecha y hora oficial de inicio. El cambio queda pendiente y oculto hasta esa fecha. Al llegar, el nuevo equipo aparece automáticamente en la página con el diseño elegido y el periodo anterior pasa a ser un álbum publicado al final de la página; ambos periodos se pueden editar o eliminar desde el panel. El formulario permite elegir uno de tres diseños y previsualizarlos con las fotos seleccionadas. Cada gobernador admite dos fotos contando la portada; Corporación y Guardia admiten hasta tres cada una. Cargar fotos nuevas reemplaza las fotos anteriores de esa sección; dejar el campo vacío las conserva. También puedes marcar fotos actuales para retirarlas. Al reemplazar o retirar imágenes cargadas se borran sus archivos; las imágenes compartidas del periodo 2026 se conservan.
- **Administrar carruseles de Inicio:** consulta la siguiente sección antes de cargar una promoción o cambiar sus fechas.
- **Editar la información de Historia:** abre **Info cultural**, crea o modifica la clave y su contenido y guarda los cambios. Revisa **Historia** para confirmar el resultado.

### 3. Programar y retirar un carrusel

1. Entra a **Carruseles** y escribe un nombre.
2. Selecciona la fecha y hora de inicio. Si quieres que deje de mostrarse automáticamente, indica también la fecha y hora de finalización.
3. Agrega entre 1 y 20 imágenes o videos admitidos y define cuánto dura cada elemento en pantalla. El límite es 50 MB por archivo y de 1 a 300 segundos por elemento.
4. Guarda el carrusel. Se mostrará en Inicio cuando esté habilitado, haya llegado su fecha de inicio y todavía no haya llegado su fecha de finalización. Si hay más de uno disponible, se elige el que tenga el inicio más reciente.
5. Cuando llega la fecha de finalización, el carrusel deja de mostrarse en Inicio, pero permanece en **Carruseles guardados** con sus archivos. Puedes ajustar su fecha o deshabilitarlo desde allí.

La fecha de finalización es opcional: si no la defines, el carrusel seguirá disponible hasta que lo deshabilites o lo reemplace otro carrusel elegible. **Eliminar** sí borra el registro y sus archivos; úsalo solo si deseas eliminarlos definitivamente.

### 4. Atender solicitudes y gestionar cuentas

- **PQRS:** abre **PQRS**, revisa el mensaje y los datos de contacto, asigna el identificador de la persona encargada si aplica y cambia el estado a pendiente, confirmado o respondido. Pulsa **Actualizar** para guardar. Eliminar una solicitud la retira del sistema.
- **Activaciones:** cuando una persona se registra, Super Admin puede revisar su solicitud en **Usuarios**, generar un código de activación y entregárselo. El usuario activa su cuenta en `/verify-code`; los códigos vencen a los cinco días. Super Admin también administra roles y permisos desde esta sección.
- **Auditoría:** Super Admin puede consultar la actividad administrativa desde **Auditoría**.
- **Perfil y seguridad:** mantén segura tu contraseña y cierra sesión al terminar, especialmente en equipos compartidos. No compartas códigos de activación ni credenciales.

### 5. Qué verá la comunidad

- **Inicio** muestra la presentación, el carrusel vigente y los próximos eventos.
- **Galería** separa las imágenes cargadas al sitio de la sección destinada a publicaciones de Facebook. La integración con la API de Facebook está en progreso (15 %); todavía no trae ni publica contenido automáticamente.
- **Cultura** presenta el himno y la agenda cultural; **Historia** contiene información cultural y lugares sagrados; **Juegos** reúne las actividades disponibles.
- Los cambios de imágenes y videos dependen de que sus archivos se hayan cargado correctamente en el disco público configurado.

## Funciones del panel

El panel requiere iniciar sesión. Las acciones disponibles dependen del rol (`admin` o `super_admin`) y de los permisos del usuario.

- **Panel de control:** conteos de usuarios, documentos, eventos y PQRS, con actividad reciente y accesos directos.
- **Documentos y categorías:** crear y administrar categorías y documentos institucionales.
- **Eventos:** administrar agenda, fechas, ubicación, descripciones e imágenes relacionadas.
- **Imágenes:** cargar y administrar imágenes asociadas opcionalmente a eventos; se permiten hasta tres imágenes por registro.
- **Carruseles:** crear, programar, habilitar, deshabilitar o eliminar carruseles con imágenes y videos; al llegar a la fecha de finalización dejan de mostrarse en Inicio y permanecen guardados en el panel.
- **PQRS:** revisar solicitudes recibidas, actualizar su estado y encargado, y eliminarlas.
- **Información cultural:** administrar secciones de información que se muestran en Historia.
- **Usuarios (superadmin):** revisar registros pendientes, generar códigos de activación, cambiar roles y permisos, y actualizar datos de usuario.
- **Auditoría (superadmin):** consultar registros de actividad administrativa.
- **Papelera y restauración (superadmin):** restaurar o eliminar definitivamente ciertos registros eliminados.
- **Perfil:** actualizar la información de la propia cuenta y su contraseña.

## Tecnología

- PHP 8.2 o superior y Laravel 12.
- Vistas del servidor con Blade.
- Alpine.js para interacciones del navegador; Vite y Tailwind CSS para los recursos de frontend.
- MySQL/MariaDB recomendado para producción.

> El proyecto no usa Vue para el carrusel. Este se renderiza en Blade y sus interacciones se controlan con Alpine.js.

## Requisitos

- PHP 8.2 o superior con las extensiones requeridas por Laravel y GD habilitada para procesar imágenes.
- Composer.
- Node.js y npm.
- MySQL/MariaDB u otra base de datos soportada por Laravel.

## Instalar y ejecutar en desarrollo

Desde la carpeta del proyecto:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

En Windows PowerShell, el segundo comando se puede reemplazar por:

```powershell
Copy-Item .env.example .env
```

Configura la conexión a la base de datos en `.env`, luego instala y compila los recursos:

```bash
php artisan migrate
npm install
npm run build
php artisan serve
```

Para desarrollar con recarga automática de frontend, ejecuta `npm run dev` en otra terminal.

### Pruebas

```bash
php artisan test
npm run build
```

Las pruebas del carrusel están en `tests/Feature/CarouselTest.php`.

## Registro, activación y acceso

1. El usuario completa el formulario de `/register`.
2. El sistema guarda un registro pendiente y crea una cuenta inactiva.
3. Un superadministrador genera o regenera el código de activación desde la gestión de usuarios y lo entrega al solicitante.
4. El usuario inicia sesión y completa la activación desde `/verify-code` con su correo y código.
5. Los códigos vencen a los cinco días. Los registros pendientes expirados se eliminan mediante el comando programado.

Las cuentas inactivas no pueden usar las funciones protegidas hasta activarse. El inicio de sesión, cierre de sesión y recuperación de contraseña están disponibles en las rutas de autenticación.

La recuperación usa enlaces temporales con token de Laravel. La respuesta del formulario es la misma exista o no una cuenta para ese correo, y las pantallas para solicitar el enlace y guardar la contraseña nueva están disponibles en español. Para que los mensajes lleguen a los usuarios, configura un proveedor SMTP en el `.env` del servidor. Por ejemplo, con Gmail:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=tu-cuenta@gmail.com
MAIL_PASSWORD=CONTRASENA_DE_APLICACION
MAIL_FROM_ADDRESS=tu-cuenta@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

En Gmail se requiere una contraseña de aplicación (con la verificación en dos pasos activada); no uses la contraseña normal de la cuenta. Guarda estos valores solo en el `.env` de Hostinger y nunca en el repositorio. Después de cambiarlos, limpia y vuelve a generar la caché de configuración de Laravel.

### Cuentas de prueba

Los seeders de desarrollo contienen usuarios y contraseñas predeterminadas. No se documentan aquí como credenciales de producción. `php artisan db:seed` puede crear esas cuentas; **no ejecutes seeders en la base de datos pública**. Crea las cuentas administrativas de producción con contraseñas fuertes, únicas y bajo control del responsable del sitio.

## Eventos

- La portada muestra hasta diez eventos futuros, ordenados por fecha de inicio.
- Cultura presenta la agenda de eventos registrados.
- Los eventos pueden incluir fecha, ubicación, descripción e imágenes.
- Cada evento tiene una página pública en `/eventos/{id}/{slug}`; las imágenes asociadas enlazan a ella y el slug se redirige a su versión canónica si cambia el título.
- Las imágenes asociadas guardan texto alternativo (por defecto, el título del evento) y su nombre de archivo usa el slug del evento.

## Carruseles de portada

- Se administran en `/admin/carruseles`.
- Cada carrusel tiene nombre, fecha y hora de inicio, y entre 1 y 20 archivos.
- Formatos admitidos: JPG, JPEG, PNG, WEBP, GIF, MP4, WEBM y OGV.
- Tamaño máximo: 50 MB por archivo. Duración por elemento: de 1 a 300 segundos.
- Las imágenes se redimensionan a un máximo de 1600 px de ancho y se comprimen con GD. Los videos no se modifican. Las animaciones GIF, PNG y WebP se conservan sin reescribir; si superan 1600 px de ancho, hay que reducirlas antes de subirlas. Un GIF estático se guarda como PNG.
- La hora se elige en la zona horaria local del navegador y el formulario la envía en UTC.
- En la portada se muestra automáticamente el carrusel habilitado que ya llegó a su hora de inicio y tiene elementos. Si hay varios disponibles, se elige el de inicio más reciente.
- La fecha de finalización es opcional y se puede asignar o cambiar desde el panel. Al vencer, el carrusel deja de mostrarse en Inicio, pero permanece guardado con sus archivos.
- Deshabilitar un carrusel lo retira de Inicio sin borrar su contenido. Eliminarlo desde el panel sí elimina el registro y sus archivos.
- El modal permite avanzar, retroceder, seleccionar una diapositiva, cerrarse o volver a abrirse. Las diapositivas avanzan automáticamente al terminar su duración; los videos se reproducen silenciados y en bucle.
- `carousel_items.file_path` guarda rutas relativas, por ejemplo `carousels/archivo.jpg`. Laravel genera las URL con el disco `public`; no se almacenan URLs completas en esa columna.

## Imágenes y documentos

Los archivos cargados se guardan mediante el disco público de Laravel. Los documentos se ofrecen para descarga desde el repositorio; las imágenes pueden aparecer en la galería, la sección Cultura, Autoridades y comunidad y eventos según sus asociaciones y ubicación.

En la tabla `images`, un registro puede tener una imagen principal y dos imágenes adicionales. La galería pública permite buscar imágenes y filtrarlas por evento.

Las imágenes de eventos, carruseles y álbumes se procesan con GD nativo, sin paquetes adicionales de Composer. Las dimensiones de las nuevas cargas se guardan para evitar saltos de diseño y mostrar los atributos `width` y `height`. Las columnas nuevas son nullable para conservar compatibilidad con los archivos ya existentes.

## SEO e indexación

- Las páginas públicas utilizan título, descripción, URL canónica y metadatos Open Graph y Twitter. Las páginas de evento tienen además datos estructurados `Event` con sus fechas, lugar e imágenes.
- La portada tiene como título principal **“Resguardo Indígena de Yascual | Yascual, Nariño, Colombia”**.
- El layout público incluye datos estructurados JSON-LD para la organización.
- `public/robots.txt` permite rastrear las páginas públicas, excluye rutas privadas conocidas y anuncia el sitemap.
- `/sitemap.xml` se genera desde Laravel con las páginas públicas, los álbumes guardados y las páginas de eventos. Incluye también las imágenes de eventos con el espacio de nombres `image:` de Google.

Estos elementos facilitan que los buscadores comprendan y presenten el sitio, pero no garantizan aparecer en la primera posición. La indexación y el posicionamiento dependen también del contenido, la competencia, la autoridad, la calidad técnica y el tiempo de rastreo.

## Despliegue reportado en Hostinger

La estructura indicada para el hosting es:

```text
~/domains/cabildoyascual.com/web_v_2       # Aplicación Laravel
~/domains/cabildoyascual.com/public_html   # Raíz pública del dominio
```

El código de Laravel se mantiene fuera de `public_html`. El punto de entrada `public/index.php` de este repositorio detecta una carpeta vecina `web_v_2` cuando existe; en desarrollo local usa la raíz normal del proyecto. Revisa que las rutas reales del hosting coincidan antes de desplegar.

Según el despliegue reportado:

- Se copiaron los recursos públicos compilados, incluida la carpeta `build`, a `public_html` para que cargaran los estilos.
- Se conservó un `index.php` personalizado en `public_html`; el del repositorio ahora detecta la estructura `web_v_2` descrita arriba.
- Como el enlace simbólico de `storage` producía errores 403, se copiaron los archivos públicos a `public_html/storage`.
- El servidor se configuró con `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://cabildoyascual.com` y `APP_NAME="Resguardo Indígena de Yascual"`, y se limpiaron las cachés.

Los cambios efectuados manualmente en Hostinger no alteran automáticamente la copia local. No sobrescribas el `.env` del servidor con `.env.example`, no publiques sus secretos y no copies una versión antigua del punto de entrada. Tras actualizar el código, compila y copia los recursos de `public/` actualizados —incluido `public/build`— sin borrar archivos operativos de `public_html`.

### Despliegue desde SSH

Haz una copia de seguridad de la base de datos antes de migrar. Desde el directorio de Laravel:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache
```

Comprueba que el `.env` de Hostinger mantenga los valores de producción y la conexión correcta a la base de datos. No ejecutes `php artisan db:seed` en el sitio público.
Confirma también que GD esté habilitada para la versión de PHP que usa el sitio (por ejemplo, con `php -m | grep -i '^gd$'`). La migración añade columnas nullable; no requiere paquetes nuevos de Composer.

### Archivos públicos en Hostinger

Por defecto, el disco `public` usa `storage/app/public`. Este proyecto permite sobrescribir esa ubicación mediante `PUBLIC_DISK_ROOT`, sin cambiar la ruta local por defecto. En Hostinger, si la ruta coincide con la estructura real, añade al `.env` del servidor:

```dotenv
PUBLIC_DISK_ROOT=/home/USUARIO/domains/cabildoyascual.com/public_html/storage
```

Sustituye `USUARIO` por el usuario real del hosting y confirma la ruta desde SSH. Debe existir y permitir lectura al servidor web y escritura al proceso PHP. Esta opción afecta a todos los archivos nuevos que se guarden en el disco `public`, no solo al carrusel. Cambiarla no traslada los archivos existentes: sincroniza por separado `web_v_2/storage/app/public` con `public_html/storage`. El enlace simbólico `storage:link` no se usa en la configuración reportada. Evita permisos `777`.

Las URL públicas se generan con `APP_URL` más `/storage`. Si el servidor conserva `APP_URL=http://127.0.0.1:8000`, puede producir enlaces que no son accesibles desde Internet. Después de modificar `APP_URL` o `PUBLIC_DISK_ROOT`, reconstruye la caché:

```bash
php artisan optimize:clear
php artisan config:cache
```

### Tareas programadas

Configura en Hostinger un cron que ejecute el scheduler cada minuto; reemplaza `USUARIO` por el usuario real:

```cron
* * * * * cd /home/USUARIO/domains/cabildoyascual.com/web_v_2 && php artisan schedule:run >> /dev/null 2>&1
```

El scheduler incluye tareas periódicas de mantenimiento, como la limpieza de registros pendientes vencidos y la poda de registros de auditoría y PQRS.

### Consultar rutas del carrusel en la base de datos

La primera consulta muestra elementos, orden, tipo y ruta almacenada:

```sql
SELECT ci.id, ci.carousel_id, c.name AS carrusel, ci.position,
       ci.original_name, ci.media_type, ci.file_path
FROM carousel_items AS ci
JOIN carousels AS c ON c.id = ci.carousel_id
ORDER BY ci.carousel_id, ci.position;
```

La segunda busca registros que apunten a la misma ruta:

```sql
SELECT file_path, COUNT(*) AS cantidad
FROM carousel_items
GROUP BY file_path
HAVING COUNT(*) > 1;
```

Estas consultas no comprueban si existe el archivo físico. Si una diapositiva aparece negra, revisa en el navegador el `src` generado y confirma que el archivo esté en la raíz pública configurada.

## Estructura de carpetas destacada

```text
app/                 Controladores, modelos, middleware y lógica de negocio
bootstrap/           Inicialización de Laravel
config/              Configuración de Laravel y discos de archivos
database/            Migraciones, seeders y factories
public/              Punto de entrada y archivos públicos compilados
resources/views/     Vistas Blade públicas, de autenticación y administración
resources/css/       Estilos de la aplicación
resources/js/        JavaScript de la aplicación
routes/              Rutas web y de consola
tests/               Pruebas automatizadas
```

## Mantenimiento

- Conserva las credenciales y secretos solo en el `.env` del entorno correspondiente.
- Mantén los recursos compilados desplegados en `public_html/build`.
- Verifica periódicamente permisos y sincronización de `public_html/storage`.
- Haz copias de seguridad antes de migraciones y operaciones de mantenimiento.
- Actualiza el sitemap cuando se agreguen, retiren o cambien rutas públicas.
