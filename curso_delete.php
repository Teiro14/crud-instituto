<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

if (isset($_POST["id"]) && ctype_digit($_POST["id"])) {
    $id = $_POST["id"];

    // Antes de borrar, se recogen las imágenes de sus asignaturas para quitarlas del disco
    $stmt = $pdo->prepare("SELECT imagen FROM asignaturas WHERE curso_id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $imagenes = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // Las asignaturas se borran solas por el ON DELETE CASCADE de la clave foránea
    $stmt = $pdo->prepare("DELETE FROM cursos WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        foreach ($imagenes as $imagen) {
            borrar_imagen($imagen);
        }
        header("location: index.php");
        exit();
    } else {
        echo "Oops! Something went wrong. Please try again later.";
    }
} elseif (isset($_GET["id"]) && ctype_digit($_GET["id"])) {
    $id = $_GET["id"];
    $stmt = $pdo->prepare("SELECT c.nombre, COUNT(a.id) AS total
                           FROM cursos c LEFT JOIN asignaturas a ON a.curso_id = c.id
                           WHERE c.id = :id GROUP BY c.id");
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $curso = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$curso) {
        header("location: error.php");
        exit();
    }
} else {
    header("location: error.php");
    exit();
}
unset($stmt, $pdo);

$title = "Borrar curso";
require "header.php";
?>
<h2 class="mt-5 mb-3">Borrar curso</h2>
<form action="curso_delete.php" method="post">
    <div class="alert alert-danger">
        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
        <p>¿Seguro que quieres borrar el curso <b><?php echo e($curso['nombre']); ?></b>?</p>
        <?php if ($curso['total'] > 0): ?>
            <p>También se borrarán sus <b><?php echo (int)$curso['total']; ?></b> asignaturas.</p>
        <?php endif; ?>
        <p>
            <input type="submit" value="Sí" class="btn btn-danger">
            <a href="index.php" class="btn btn-secondary ml-2">No</a>
        </p>
    </div>
</form>
<?php require "footer.php"; ?>
