<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Instituto'); ?></title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        .wrapper { max-width: 900px; margin: 0 auto; }
        .miniatura { width: 60px; height: 45px; object-fit: cover; border-radius: 4px; }
        table tr td:last-child { width: 130px; white-space: nowrap; }
    </style>
</head>
<body>
<?php if (isset($_SESSION['user'])): ?>
<nav class="navbar navbar-dark bg-dark">
    <a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap"></i> Instituto</a>
    <span class="navbar-text text-white">
        <i class="fa fa-user"></i> <?php echo e($_SESSION['user']); ?>
        <a href="logout.php" class="btn btn-outline-light btn-sm ml-3">Salir</a>
    </span>
</nav>
<?php endif; ?>
<div class="wrapper">
    <div class="container-fluid">
