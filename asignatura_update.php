<?php
require_once "protect.php";
require_once "config.php";
require_once "lib.php";

$cursos = $pdo->query("SELECT id, nombre FROM cursos ORDER BY id")->fetchAll(PDO::FETCH_KEY_PAIR);

$curso_err = $nombre_err = $profesor_err = $horas_err = $imagen_err = "";

// El id puede llegar por POST (formulario enviado) o por GET (primera carga)
$id = $_POST["id"] ?? ($_GET["id"] ?? "");
if (!ctype_digit((string)$id)) {
    header("location: error.php");
    exit();
}

// Datos actuales de la asignatura
$stmt = $pdo->prepare("SELECT * FROM asignaturas WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$actual = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$actual) {
    header("location: error.php");
    exit();
}

$curso_id = $actual["curso_id"];
$nombre = $actual["nombre"];
$profesor = $actual["profesor"];
$horas = $actual["horas"];
$imagen = $actual["imagen"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $curso_id = $_POST["curso_id"] ?? "";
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
        $nueva = subir_imagen("imagen", $imagen_err);

        if (empty($imagen_err)) {
            if ($nueva) {
                // Se ha subido otra imagen: se usa la nueva
                $imagen = $nueva;
            } elseif (isset($_POST["quitar_imagen"])) {
                // Se ha marcado "quitar imagen"
                $imagen = null;
            }

            $sql = "UPDATE asignaturas
                    SET curso_id = :curso_id, nombre = :nombre, profesor = :profesor, horas = :horas, imagen = :imagen
                    WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":curso_id", $curso_id, PDO::PARAM_INT);
            $stmt->bindParam(":nombre", $nombre);
            $stmt->bindParam(":profesor", $profesor);
            $stmt->bindParam(":horas", $horas, PDO::PARAM_INT);
            $stmt->bindParam(":imagen", $imagen);
            $stmt->bindParam(":id", $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                // Si la imagen ha cambiado, se borra la antigua del disco
                if ($actual["imagen"] !== $imagen) {
                    borrar_imagen($actual["imagen"]);
                }
                header("location: asignaturas.php?curso_id=" . (int)$curso_id);
                exit();
            } else {
                echo "Oops! Something went wrong. Please try again later.";
            }
        }
    }
}
unset($stmt, $pdo);

$title = "Editar asignatura";
require "header.php";
?>
<h2 class="mt-5">Editar asignatura</h2>
<p>Cambia los datos y guarda.</p>
<form action="asignatura_update.php" method="post" enctype="multipart/form-data">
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
        <label>Imagen</label>
        <?php if ($actual["imagen"]): ?>
            <div class="mb-2">
                <img src="<?php echo e($actual["imagen"]); ?>" alt="" class="miniatura">
                <div class="form-check d-inline ml-3">
                    <input type="checkbox" name="quitar_imagen" id="quitar" class="form-check-input">
                    <label for="quitar" class="form-check-label">Quitar imagen</label>
                </div>
            </div>
        <?php endif; ?>
        <input type="file" name="imagen" accept="image/*" class="form-control-file <?php echo $imagen_err ? 'is-invalid' : ''; ?>">
        <small class="form-text text-muted">Déjalo vacío para mantener la imagen actual.</small>
        <span class="invalid-feedback"><?php echo $imagen_err; ?></span>
    </div>
    <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
    <input type="submit" class="btn btn-primary" value="Guardar">
    <a href="asignaturas.php?curso_id=<?php echo (int)$actual["curso_id"]; ?>" class="btn btn-secondary ml-2">Cancelar</a>
</form>
<?php require "footer.php"; ?>
