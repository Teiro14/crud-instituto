<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

$nombre = $descripcion = "";
$turno = "Mañana";
$nombre_err = $descripcion_err = $turno_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    if ($nombre === "") {
        $nombre_err = "Escribe el nombre del curso.";
    }

    $descripcion = trim($_POST["descripcion"] ?? "");
    if ($descripcion === "") {
        $descripcion_err = "Escribe una descripción.";
    }

    $turno = $_POST["turno"] ?? "";
    if (!in_array($turno, ["Mañana", "Tarde"], true)) {
        $turno_err = "Elige un turno.";
    }

    if (empty($nombre_err) && empty($descripcion_err) && empty($turno_err)) {
        $sql = "INSERT INTO cursos (nombre, descripcion, turno) VALUES (:nombre, :descripcion, :turno)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":turno", $turno);

        if ($stmt->execute()) {
            header("location: index.php");
            exit();
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        unset($stmt);
    }
}
unset($pdo);

$title = "Nuevo curso";
require "header.php";
?>
<h2 class="mt-5">Nuevo curso</h2>
<p>Rellena el formulario para añadir un curso.</p>
<form action="<?php echo e($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="form-group">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control <?php echo $nombre_err ? 'is-invalid' : ''; ?>" value="<?php echo e($nombre); ?>">
        <span class="invalid-feedback"><?php echo $nombre_err; ?></span>
    </div>
    <div class="form-group">
        <label>Descripción</label>
        <textarea name="descripcion" class="form-control <?php echo $descripcion_err ? 'is-invalid' : ''; ?>"><?php echo e($descripcion); ?></textarea>
        <span class="invalid-feedback"><?php echo $descripcion_err; ?></span>
    </div>
    <div class="form-group">
        <label>Turno</label>
        <select name="turno" class="form-control <?php echo $turno_err ? 'is-invalid' : ''; ?>">
            <option <?php echo $turno === "Mañana" ? "selected" : ""; ?>>Mañana</option>
            <option <?php echo $turno === "Tarde" ? "selected" : ""; ?>>Tarde</option>
        </select>
        <span class="invalid-feedback"><?php echo $turno_err; ?></span>
    </div>
    <input type="submit" class="btn btn-primary" value="Guardar">
    <a href="index.php" class="btn btn-secondary ml-2">Cancelar</a>
</form>
<?php require "footer.php"; ?>
