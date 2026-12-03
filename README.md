# Stranger Things – Programación Web II (Segundo Parcial)

Sitio dinámico en PHP + MySQL. Rama elegida: **Opción B – Panel de administración y CRUD**
(con login de administrador por sesión).

## Funcionalidades
- **Elenco dinámico** (`pages/elenco.php`): lectura desde MySQL con `mysqli_fetch_assoc()`, filtro por rol y buscador por `$_GET`.
- **Panel admin** (`admin/`): alta, edición y baja de personajes, con buscador y confirmación al eliminar.
- **Login / logout** de administrador con `session_start()`, `session_regenerate_id()` y `password_verify()`.
- **Mensajes flash** en `$_SESSION` (se muestran una sola vez).
- **Cookies**: `last_role` (última categoría consultada) y `remembered_user` ("Recordarme" en el login).
- **Seguridad**: consultas preparadas en todas las operaciones con parámetros, `htmlspecialchars()` (función `e()`) en toda salida, `trim()`/`empty()` y validaciones en servidor, token CSRF en los formularios POST.
- **Navegación dinámica**: el menú cambia según haya o no sesión iniciada.

## Estructura
```
admin/        login, logout, panel, formulario alta/edición, eliminar
components/   head.php, header.php, footer.php
css/          estilos (admin.css nuevo)
data/         contenido estático (temporadas, eventos, curiosidades, etc.)
database/     database.sql (estructura + registros de prueba)
includes/     connection.php, config.php, session.php, functions.php, character_model.php
pages/        páginas públicas
img/          (imágenes del sitio; no incluidas en este zip)
```

## Instalación local (XAMPP)
1. Copiar la carpeta del proyecto dentro de `htdocs`.
2. En phpMyAdmin, importar `database/database.sql` (crea la base `stranger_things`).
3. Revisar `includes/config.php` (por defecto: `root` sin contraseña).
4. Abrir `http://localhost/<carpeta>/index.php`.

Usuario admin de prueba: `admin` / `Admin123!`

## Despliegue en InfinityFree
1. Crear la base desde el panel (MySQL Databases) y anotar host, usuario y nombre de la base.
2. En phpMyAdmin, seleccionar esa base, **borrar** las líneas `CREATE DATABASE` y `USE` de `database.sql` e importarlo.
3. Editar `includes/config.php` con los datos del hosting (el archivo no se sube a GitHub; usar `config.example.php` como modelo).
4. Subir todo el contenido a `htdocs/` por FTP o el administrador de archivos.
