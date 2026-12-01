<?php
require_once "protect.php";
require_once "lib.php";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header("location: error.php");
    exit();
}

require_once "config.php";

// JOIN para mostrar también el nombre del curso
$sql = "SELECT a.*, c.nombre AS curso
        FROM asignaturas a
        JOIN cursos c ON c.id = a.curso_id
        WHERE a.id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(":id", $_GET["id"], PDO::PARAM_INT);
$stmt->execute();

if ($stmt->rowCount() != 1) {
    header("location: error.php");
    exit();
}
$row = $stmt->fetch(PDO::FETCH_ASSOC);
unset($stmt, $pdo);

$title = $row["nombre"];
require "header.php";
?>
<h1 class="mt-5 mb-3"><?php echo e($row["nombre"]); ?></h1>
<div class="row">
    <div class="col-md-6">
        <?php if ($row["imagen"]): ?>
            <img src="<?php echo e($row["imagen"]); ?>" alt="" class="img-fluid rounded mb-3">
        <?php else: ?>
            <div class="border rounded p-5 text-center text-muted mb-3"><i class="fa fa-picture-o fa-3x"></i><br>Sin imagen</div>
        <?php endif; ?>
    </div>
    <div class="col-md-6">
        <div class="form-group">
            <label>Curso</label>
            <p><b><?php echo e($row["curso"]); ?></b></p>
        </div>
        <div class="form-group">
            <label>Profesor/a</label>
            <p><b><?php echo e($row["profesor"]); ?></b></p>
        </div>
        <div class="form-group">
            <label>Horas</label>
            <p><b><?php echo (int)$row["horas"]; ?></b></p>
        </div>
    </div>
</div>
<p><a href="asignaturas.php?curso_id=<?php echo (int)$row["curso_id"]; ?>" class="btn btn-primary">Back</a></p>
<?php require "footer.php"; ?>
