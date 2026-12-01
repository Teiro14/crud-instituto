<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

$id = $_POST["id"] ?? ($_GET["id"] ?? "");
if (!ctype_digit((string)$id)) {
    header("location: error.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM asignaturas WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$row) {
    header("location: error.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("DELETE FROM asignaturas WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        // La imagen también se borra del disco
        borrar_imagen($row["imagen"]);
        header("location: asignaturas.php?curso_id=" . (int)$row["curso_id"]);
        exit();
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }
}
unset($stmt, $pdo);

$title = "Borrar asignatura";
require "header.php";
?>
<h2 class="mt-5 mb-3">Borrar asignatura</h2>
<form action="asignatura_delete.php" method="post">
    <div class="alert alert-danger">
        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
        <p>¿Seguro que quieres borrar <b><?php echo e($row["nombre"]); ?></b>?</p>
        <p>
            <input type="submit" value="Sí" class="btn btn-danger">
            <a href="asignaturas.php?curso_id=<?php echo (int)$row["curso_id"]; ?>" class="btn btn-secondary ml-2">No</a>
        </p>
    </div>
</form>
<?php require "footer.php"; ?>
