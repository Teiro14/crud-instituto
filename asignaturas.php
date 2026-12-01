<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

// Tabla de detalle: asignaturas del curso que llega por la URL
if (!isset($_GET["curso_id"]) || !ctype_digit($_GET["curso_id"])) {
    header("location: error.php");
    exit();
}
$curso_id = $_GET["curso_id"];

$stmt = $pdo->prepare("SELECT * FROM cursos WHERE id = :id");
$stmt->bindParam(":id", $curso_id, PDO::PARAM_INT);
$stmt->execute();
$curso = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$curso) {
    header("location: error.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM asignaturas WHERE curso_id = :id ORDER BY nombre");
$stmt->bindParam(":id", $curso_id, PDO::PARAM_INT);
$stmt->execute();
$asignaturas = $stmt->fetchAll(PDO::FETCH_ASSOC);
unset($stmt, $pdo);

$title = "Asignaturas de " . $curso['nombre'];
require "header.php";
?>
<div class="mt-5 mb-3 clearfix">
    <h2 class="float-left">Asignaturas de <?php echo e($curso['nombre']); ?></h2>
    <a href="asignatura_create.php?curso_id=<?php echo (int)$curso_id; ?>" class="btn btn-success float-right"><i class="fa fa-plus"></i> Nueva asignatura</a>
</div>
<p class="text-muted"><?php echo e($curso['descripcion']); ?> · Turno de <?php echo e(mb_strtolower($curso['turno'])); ?></p>

<?php if (count($asignaturas) > 0): ?>
<table class="table table-bordered table-striped">
    <thead>
        <tr><th>Imagen</th><th>Asignatura</th><th>Profesor/a</th><th>Horas</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($asignaturas as $row): ?>
        <tr>
            <td>
                <?php if ($row['imagen']): ?>
                    <img src="<?php echo e($row['imagen']); ?>" alt="" class="miniatura">
                <?php else: ?>
                    <span class="text-muted"><i class="fa fa-picture-o"></i></span>
                <?php endif; ?>
            </td>
            <td><?php echo e($row['nombre']); ?></td>
            <td><?php echo e($row['profesor']); ?></td>
            <td><?php echo (int)$row['horas']; ?></td>
            <td>
                <a href="asignatura_read.php?id=<?php echo (int)$row['id']; ?>" class="mr-3" title="Ver" data-toggle="tooltip"><span class="fa fa-eye"></span></a>
                <a href="asignatura_update.php?id=<?php echo (int)$row['id']; ?>" class="mr-3" title="Editar" data-toggle="tooltip"><span class="fa fa-pencil"></span></a>
                <a href="asignatura_delete.php?id=<?php echo (int)$row['id']; ?>" title="Borrar" data-toggle="tooltip"><span class="fa fa-trash"></span></a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<div class="alert alert-warning"><em>Este curso todavía no tiene asignaturas.</em></div>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Volver a cursos</a>
<?php require "footer.php"; ?>
