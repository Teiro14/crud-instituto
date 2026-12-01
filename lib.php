<?php
// Funciones comunes de la aplicación

// Escapa un texto antes de mostrarlo en el HTML
function e($texto)
{
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}

// Sube la imagen del campo $campo a la carpeta uploads/.
// Devuelve la ruta (uploads/xxxx.png), null si no se ha elegido archivo,
// y deja el mensaje en $error si algo falla.
function subir_imagen($campo, &$error)
{
    if (!isset($_FILES[$campo]) || $_FILES[$campo]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $archivo = $_FILES[$campo];

    if ($archivo['error'] !== UPLOAD_ERR_OK) {
        $error = "Error al subir la imagen.";
        return null;
    }
    if ($archivo['size'] > 2 * 1024 * 1024) {
        $error = "La imagen no puede pasar de 2 MB.";
        return null;
    }

    // Se comprueba que de verdad es una imagen, no solo la extensión
    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    $info = @getimagesize($archivo['tmp_name']);
    if ($info === false || !isset($tipos[$info['mime']])) {
        $error = "Formato no válido. Usa jpg, png, gif o webp.";
        return null;
    }

    // Nombre aleatorio para no pisar otros archivos
    $ruta = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $tipos[$info['mime']];
    if (!move_uploaded_file($archivo['tmp_name'], __DIR__ . '/' . $ruta)) {
        $error = "No se pudo guardar la imagen. Revisa los permisos de la carpeta uploads.";
        return null;
    }
    return $ruta;
}

// Borra del disco una imagen guardada en uploads/
function borrar_imagen($ruta)
{
    if ($ruta && strpos($ruta, 'uploads/') === 0 && is_file(__DIR__ . '/' . $ruta)) {
        unlink(__DIR__ . '/' . $ruta);
    }
}
