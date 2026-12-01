<?php
session_start();

// Si ya ha iniciado sesión, va directo al listado
if (isset($_SESSION['user'])) {
    header("location: index.php");
    exit();
}

require_once "config.php";
require_once "lib.php";

$name = "";
$name_err = $password_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "") {
        $name_err = "Please enter a name.";
    }
    if ($password === "") {
        $password_err = "Please enter a password.";
    }

    if (empty($name_err) && empty($password_err)) {
        $stmt = $pdo->prepare("SELECT * FROM accounts WHERE user = :user");
        $stmt->bindParam(":user", $name);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // password_verify compara lo que escribe el usuario con el hash guardado
        if ($row && password_verify($password, $row["password"])) {
            session_regenerate_id(true);
            $_SESSION["user"] = $row["user"];
            header("location: index.php");
            exit();
        } else {
            $password_err = "Usuario o contraseña incorrectos.";
        }
        unset($stmt);
    }
}
unset($pdo);

$title = "Login";
require "header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <h2 class="mt-5">Login</h2>
        <p>Use a valid account</p>
        <form action="<?php echo e($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control <?php echo $name_err ? 'is-invalid' : ''; ?>" value="<?php echo e($name); ?>">
                <span class="invalid-feedback"><?php echo $name_err; ?></span>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control <?php echo $password_err ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $password_err; ?></span>
            </div>
            <input type="submit" class="btn btn-primary" value="Entrar">
        </form>
    </div>
</div>
<?php require "footer.php"; ?>
