<?php
// Se incluye al principio de todas las páginas que hay que proteger
session_start();

if (!isset($_SESSION['user'])) {
    // Si no ha pasado por el login, se le manda allí
    header("Location: login.php");
    exit();
}
