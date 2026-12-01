# CRUD maestro-detalle: Cursos y Asignaturas

Aplicación en PHP (PDO + Bootstrap 4) hecha a partir de la plantilla CRUD de Tutorial Republic.

- **Tabla maestra:** `cursos`
- **Tabla de detalle:** `asignaturas`, enlazada con `cursos` mediante la clave foránea `curso_id`
- En la lista de cursos, el icono del **ojo** abre las asignaturas de ese curso. Desde ahí se pueden crear, ver, editar y borrar.
- Los cursos también tienen su propio CRUD (crear, editar y borrar).

## Extras incluidos

- Imágenes en las asignaturas. En la base de datos solo se guarda la ruta (`uploads/...`).
- Login con sesiones y contraseña cifrada con `password_hash` / `password_verify`.
- `install.php`: crea la estructura de la base de datos y el `config.php` con los datos que se escriben en un formulario.
- Si se borra un curso, se borran sus asignaturas (`ON DELETE CASCADE`) y también sus imágenes.

## Instalación en local (Docker)

1. Copia la carpeta en la raíz web.
2. En phpMyAdmin, como root, ejecuta `bbdd/crear_bd_local.sql`.
3. Selecciona la base de datos `instituto` e importa `bbdd/instituto.sql`.
4. Entra en `login.php` con **admin / abc123.**

## Instalación en el hosting

1. Crea la base de datos y su usuario desde el panel del hosting.
2. Sube todos los archivos por FTP, incluida la carpeta `uploads`.
3. Elige una de estas dos opciones:
   - Abre `install.php` en el navegador y rellena los datos. Después borra `install.php`.
   - O importa `bbdd/instituto.sql` en phpMyAdmin y cambia los datos de `config.php` a mano.
4. La carpeta `uploads` necesita permisos de escritura para poder subir imágenes.

## Estructura

| Archivo | Función |
|---|---|
| `index.php` | Lista de cursos (tabla maestra) |
| `curso_create.php`, `curso_update.php`, `curso_delete.php` | CRUD de cursos |
| `asignaturas.php` | Asignaturas de un curso (tabla de detalle) |
| `asignatura_create.php`, `asignatura_read.php`, `asignatura_update.php`, `asignatura_delete.php` | CRUD de asignaturas |
| `login.php`, `logout.php`, `protect.php` | Control de acceso |
| `config.php` | Conexión PDO |
| `lib.php` | Funciones comunes (escapar HTML, subir y borrar imágenes) |
| `header.php`, `footer.php` | Cabecera y pie comunes |
| `install.php` | Instalador |
| `bbdd/` | Volcado de la base de datos |
