<?php
/*
 * install.php
 * Crea la estructura de la base de datos y el archivo config.php
 * con los datos que se escriben en el formulario.
 * Cuando termina deja un archivo "instalado.lock" para que no se pueda volver a usar.
 * Después de instalar, lo mejor es borrar este archivo del servidor.
 */
require_once "lib.php";

$lock = __DIR__ . "/instalado.lock";
$mensaje = "";
$error = "";

$datos = [
    "host"     => $_POST["host"] ?? "mysql",
    "port"     => $_POST["port"] ?? "3306",
    "dbname"   => $_POST["dbname"] ?? "instituto",
    "user"     => $_POST["user"] ?? "",
    "password" => $_POST["password"] ?? "",
    "admin"    => $_POST["admin"] ?? "admin",
];

if (file_exists($lock)) {
    $error = "La aplicación ya está instalada. Si quieres repetir la instalación, borra el archivo instalado.lock.";
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_pass = $_POST["admin_pass"] ?? "";

    if (!preg_match('/^[A-Za-z0-9_]+$/', $datos["dbname"])) {
        $error = "El nombre de la base de datos solo puede tener letras, números y guion bajo.";
    } elseif (!ctype_digit($datos["port"])) {
        $error = "El puerto tiene que ser un número.";
    } elseif ($datos["host"] === "" || $datos["user"] === "" || $datos["admin"] === "" || $admin_pass === "") {
        $error = "Rellena todos los campos.";
    } else {
        try {
            // 1. Conexión al servidor (todavía sin base de datos)
            $pdo = new PDO(
                "mysql:host=" . $datos["host"] . ";port=" . $datos["port"] . ";charset=utf8mb4",
                $datos["user"],
                $datos["password"]
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 2. Se intenta crear la base de datos. En los hostings normalmente
            //    ya existe y el usuario no puede crearla, así que si falla se sigue.
            try {
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `" . $datos["dbname"] . "` CHARACTER SET utf8mb4");
            } catch (PDOException $e) {
                // No pasa nada: se usará la que ya existe
            }
            $pdo->exec("USE `" . $datos["dbname"] . "`");

            // 3. Tablas
            $pdo->exec("CREATE TABLE IF NOT EXISTS cursos (
                id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                nombre VARCHAR(100) NOT NULL,
                descripcion VARCHAR(255) NOT NULL,
                turno ENUM('Mañana', 'Tarde') NOT NULL DEFAULT 'Mañana'
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $pdo->exec("CREATE TABLE IF NOT EXISTS asignaturas (
                id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
                curso_id INT NOT NULL,
                nombre VARCHAR(100) NOT NULL,
                profesor VARCHAR(100) NOT NULL,
                horas INT NOT NULL,
                imagen VARCHAR(255) NULL,
                CONSTRAINT fk_asignaturas_cursos
                    FOREIGN KEY (curso_id) REFERENCES cursos(id)
                    ON DELETE CASCADE ON UPDATE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            $pdo->exec("CREATE TABLE IF NOT EXISTS accounts (
                user VARCHAR(50) NOT NULL PRIMARY KEY,
                password VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

            // 4. Datos de ejemplo, solo si la tabla de cursos está vacía
            if ((int)$pdo->query("SELECT COUNT(*) FROM cursos")->fetchColumn() === 0) {
                $pdo->exec("INSERT INTO cursos (id, nombre, descripcion, turno) VALUES
                    (1, '1º DAW', 'Primer curso de Desarrollo de Aplicaciones Web', 'Mañana'),
                    (2, '2º DAW', 'Segundo curso de Desarrollo de Aplicaciones Web', 'Mañana'),
                    (3, '1º ASIR', 'Primer curso de Administración de Sistemas Informáticos en Red', 'Tarde'),
                    (4, '1º SMR', 'Primer curso de Sistemas Microinformáticos y Redes', 'Tarde')");

                $pdo->exec("INSERT INTO asignaturas (curso_id, nombre, profesor, horas, imagen) VALUES
                    (1, 'Programación', 'Laura Pérez', 240, 'uploads/prog.png'),
                    (1, 'Bases de Datos', 'Andrés Gómez', 187, 'uploads/bd.png'),
                    (1, 'Lenguajes de Marcas', 'Carmen Díaz', 133, 'uploads/lm.png'),
                    (2, 'Desarrollo Web en Entorno Servidor', 'Pablo Rivas', 160, 'uploads/dwes.png'),
                    (2, 'Despliegue de Aplicaciones Web', 'Marta Losada', 88, 'uploads/daw.png'),
                    (2, 'Diseño de Interfaces Web', 'Iván Novoa', 140, 'uploads/diw.png'),
                    (3, 'Implantación de Sistemas Operativos', 'Rosa Fernández', 213, 'uploads/iso.png'),
                    (3, 'Planificación y Administración de Redes', 'Jorge Castro', 213, 'uploads/par.png')");
            }

            // 5. Usuario de la aplicación con la contraseña cifrada
            $stmt = $pdo->prepare("INSERT INTO accounts (user, password) VALUES (:u, :p)
                                   ON DUPLICATE KEY UPDATE password = VALUES(password)");
            $stmt->execute([":u" => $datos["admin"], ":p" => password_hash($admin_pass, PASSWORD_DEFAULT)]);

            // 6. Se escribe config.php. var_export pone cada valor entre comillas bien escapado.
            $config = "<?php\n"
                . "/* Database credentials (generado por install.php) */\n"
                . "define('DB_SERVER', " . var_export($datos["host"], true) . ");\n"
                . "define('DB_PORT', " . var_export($datos["port"], true) . ");\n"
                . "define('DB_USERNAME', " . var_export($datos["user"], true) . ");\n"
                . "define('DB_PASSWORD', " . var_export($datos["password"], true) . ");\n"
                . "define('DB_NAME', " . var_export($datos["dbname"], true) . ");\n\n"
                . "/* Attempt to connect to MySQL database */\n"
                . "try {\n"
                . "    \$dsn = \"mysql:host=\" . DB_SERVER . \";port=\" . DB_PORT . \";dbname=\" . DB_NAME . \";charset=utf8mb4\";\n"
                . "    \$pdo = new PDO(\$dsn, DB_USERNAME, DB_PASSWORD);\n\n"
                . "    // Set the PDO error mode to exception\n"
                . "    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);\n"
                . "} catch (PDOException \$e) {\n"
                . "    die(\"ERROR: Could not connect. \" . \$e->getMessage());\n"
                . "}\n";

            if (file_put_contents(__DIR__ . "/config.php", $config) === false) {
                $error = "La base de datos está lista, pero no se pudo escribir config.php. Revisa los permisos de la carpeta.";
            } else {
                file_put_contents($lock, "instalado\n");
                $mensaje = "Instalación terminada. Ya puedes entrar con el usuario " . $datos["admin"] . ".";
            }
        } catch (PDOException $e) {
            $error = "No se pudo conectar o crear las tablas: " . $e->getMessage();
        }
    }
}

$title = "Instalación";
require "header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="mt-5">Instalación</h2>
        <p>Escribe los datos de tu servidor MySQL. Se crearán las tablas, los datos de ejemplo, el usuario de la aplicación y el archivo <code>config.php</code>.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>

        <?php if ($mensaje): ?>
            <div class="alert alert-success"><?php echo e($mensaje); ?></div>
            <p class="text-danger">Por seguridad, borra ahora <code>install.php</code> del servidor.</p>
            <a href="login.php" class="btn btn-primary">Ir al login</a>
        <?php elseif (!file_exists($lock)): ?>
            <form method="post" action="install.php">
                <h5 class="mt-4">Base de datos</h5>
                <div class="form-row">
                    <div class="form-group col-md-8">
                        <label>Servidor (host)</label>
                        <input type="text" name="host" class="form-control" value="<?php echo e($datos["host"]); ?>" required>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Puerto</label>
                        <input type="text" name="port" class="form-control" value="<?php echo e($datos["port"]); ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Nombre de la base de datos</label>
                    <input type="text" name="dbname" class="form-control" value="<?php echo e($datos["dbname"]); ?>" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Usuario de MySQL</label>
                        <input type="text" name="user" class="form-control" value="<?php echo e($datos["user"]); ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Contraseña de MySQL</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                </div>

                <h5 class="mt-4">Usuario de la aplicación</h5>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Usuario</label>
                        <input type="text" name="admin" class="form-control" value="<?php echo e($datos["admin"]); ?>" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Contraseña</label>
                        <input type="password" name="admin_pass" class="form-control" required>
                    </div>
                </div>
                <input type="submit" class="btn btn-primary" value="Instalar">
            </form>
        <?php endif; ?>
    </div>
</div>
<?php require "footer.php"; ?>
