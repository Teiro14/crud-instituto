<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

// Cursos con el número de asignaturas de cada uno
$sql = "SELECT c.*, COUNT(a.id) AS total
        FROM cursos c
        LEFT JOIN asignaturas a ON a.curso_id = c.id
        GROUP BY c.id
        ORDER BY c.id";
$cursos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
unset($pdo);

$title = "Cursos";
require "header.php";
?>
<div class="mt-5 mb-3 clearfix">
    <h2 class="float-left">Cursos</h2>
    <a href="curso_create.php" class="btn btn-success float-right"><i class="fa fa-plus"></i> Nuevo curso</a>
</div>

<?php if (count($cursos) > 0): ?>
<table class="table table-bordered table-striped">
    <thead>
        <tr><th>#</th><th>Curso</th><th>Descripción</th><th>Turno</th><th>Asignaturas</th><th>Action</th></tr>
    </thead>
    <tbody>
    <?php foreach ($cursos as $row): ?>
        <tr>
            <td><?php echo (int)$row['id']; ?></td>
            <td><?php echo e($row['nombre']); ?></td>
            <td><?php echo e($row['descripcion']); ?></td>
            <td><?php echo e($row['turno']); ?></td>
            <td><span class="badge badge-info"><?php echo (int)$row['total']; ?></span></td>
            <td>
                <!-- El ojo abre la tabla de detalle: las asignaturas de este curso -->
                <a href="asignaturas.php?curso_id=<?php echo (int)$row['id']; ?>" class="mr-3" title="Ver asignaturas" data-toggle="tooltip"><span class="fa fa-eye"></span></a>
                <a href="curso_update.php?id=<?php echo (int)$row['id']; ?>" class="mr-3" title="Editar curso" data-toggle="tooltip"><span class="fa fa-pencil"></span></a>
                <a href="curso_delete.php?id=<?php echo (int)$row['id']; ?>" title="Borrar curso" data-toggle="tooltip"><span class="fa fa-trash"></span></a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<div class="alert alert-danger"><em>No records were found.</em></div>
<?php endif; ?>
<?php require "footer.php"; ?>
