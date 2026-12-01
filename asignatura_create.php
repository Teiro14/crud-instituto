<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

// Lista de cursos para el desplegable (la clave foránea)
$cursos = $pdo->query("SELECT id, nombre FROM cursos ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);

$curso_id = $_POST["curso_id"] ?? ($_GET["curso_id"] ?? "");
$nombre = $profesor = $horas = "";
$curso_err = $nombre_err = $profesor_err = $horas_err = $imagen_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!ctype_digit((string)$curso_id) || !isset($cursos[$curso_id])) {
        $curso_err = "Elige un curso.";
    }

    $nombre = trim($_POST["nombre"] ?? "");
    if ($nombre === "") {
        $nombre_err = "Escribe el nombre de la asignatura.";
    }

    $profesor = trim($_POST["profesor"] ?? "");
    if ($profesor === "") {
        $profesor_err = "Escribe el nombre del profesor o profesora.";
    }

    $horas = trim($_POST["horas"] ?? "");
    if ($horas === "") {
        $horas_err = "Escribe el número de horas.";
    } elseif (!ctype_digit($horas)) {
        $horas_err = "Las horas tienen que ser un número entero positivo.";
    }

    if (empty($curso_err) && empty($nombre_err) && empty($profesor_err) && empty($horas_err)) {
        // La imagen se sube solo si el resto de datos está bien
        $imagen = subir_imagen("imagen", $imagen_err);

        if (empty($imagen_err)) {
            $sql = "INSERT INTO asignaturas (curso_id, nombre, profesor, horas, imagen)
                    VALUES (:curso_id, :nombre, :profesor, :horas, :imagen)";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":curso_id", $curso_id, PDO::PARAM_INT);
            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":profesor", $profesor);
            $stmt->bindParam(":horas", $horas, PDO::PARAM_INT);
            $stmt->bindParam(":imagen", $imagen);

            if ($stmt->execute()) {
                header("location: asignaturas.php?curso_id=" . (int)$curso_id);
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
            unset($stmt);
        }
    }
}
unset($pdo);

$title = "Nueva asignatura";
require "header.php";
?>
<h2 class="mt-5">Nueva asignatura</h2>
<p>Rellena el formulario para añadir una asignatura.</p>
<form action="asignatura_create.php" method="post" enctype="multipart/form-data">
    <div class="form-group">
        <label>Curso</label>
        <select name="curso_id" class="form-control <?php echo $curso_err ? 'is-invalid' : ''; ?>">
            <?php foreach ($cursos as $cid => $cnombre): ?>
                <option value="<?php echo (int)$cid; ?>" <?php echo (string)$cid === (string)$curso_id ? 'selected' : ''; ?>><?php echo e($cnombre); ?></option>
            <?php endforeach; ?>
        </select>
        <span class="invalid-feedback"><?php echo $curso_err; ?></span>
    </div>
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control <?php echo $nombre_err ? 'is-invalid' : ''; ?>" value="<?php echo e($nombre); ?>">
        <span class="invalid-feedback"><?php echo $nombre_err; ?></span>
    </div>
    <div class="form-group">
        <label>Profesor/a</label>
        <input type="text" name="profesor" class="form-control <?php echo $profesor_err ? 'is-invalid' : ''; ?>" value="<?php echo e($profesor); ?>">
        <span class="invalid-feedback"><?php echo $profesor_err; ?></span>
    </div>
    <div class="form-group">
        <label>Horas</label>
        <input type="text" name="horas" class="form-control <?php echo $horas_err ? 'is-invalid' : ''; ?>" value="<?php echo e($horas); ?>">
        <span class="invalid-feedback"><?php echo $horas_err; ?></span>
    </div>
    <div class="form-group">
        <label>Imagen (opcional)</label>
        <input type="file" name="imagen" accept="image/*" class="form-control-file <?php echo $imagen_err ? 'is-invalid' : ''; ?>">
        <span class="invalid-feedback"><?php echo $imagen_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Guardar">
    <a href="asignaturas.php?curso_id=<?php echo (int)$curso_id; ?>" class="btn btn-secondary ml-2">Cancelar</a>
</form>
<?php require "footer.php"; ?>
