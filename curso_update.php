<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

$nombre = $descripcion = $turno = "";
$nombre_err = $descripcion_err = $turno_err = "";

if (isset($_POST["id"]) && ctype_digit($_POST["id"])) {
    // Se ha enviado el formulario
    $id = $_POST["id"];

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
        $sql = "UPDATE cursos SET nombre = :nombre, descripcion = :descripcion, turno = :turno WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nombre", $nombre);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":turno", $turno);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("location: index.php");
            exit();
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
        unset($stmt);
    }
} elseif (isset($_GET["id"]) && ctype_digit($_GET["id"])) {
    // Se cargan los datos actuales del curso
    $id = $_GET["id"];
    $stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt->rowCount() != 1) {
        header("location: error.php");
        exit();
    }
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $nombre = $row["nombre"];
    $descripcion = $row["descripcion"];
    $turno = $row["turno"];
    unset($stmt);
} else {
    header("location: error.php");
    exit();
}
unset($pdo);

$title = "Editar curso";
require "header.php";
?>
<h2 class="mt-5">Editar curso</h2>
<p>Cambia los datos y guarda.</p>
<form action="curso_update.php" method="post">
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
    <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
    <input type="submit" class="btn btn-primary" value="Guardar">
    <a href="index.php" class="btn btn-secondary ml-2">Cancelar</a>
</form>
<?php require "footer.php"; ?>
