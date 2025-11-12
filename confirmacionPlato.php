<?php
include_once('./controladores/funciones.php');
$bd = conexion('localhost', 'restaurant', 'root', '');
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sabor Criollo</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-warning-subtle d-flex flex-column min-vh-100">

<?php 
include_once("./partials/header.php"); 
?>
<br>
<br>
<div class="container my-5">
  <div class="text-center mb-5">
    <h1 class="text-black">✅ ¡Registro Exitoso!</h1>
    <p class="lead">El plato fue agregado correctamente.</p>
  </div>

  <div class="text-center">
    <a href="registrarplatos.php#formulario" class="btn btn-danger">Registrar otro plato</a>
    <a href="RegistrarPlatos.php" class="btn btn-outline-secondary ms-2">Volver al inicio</a>
  </div>
</div>

<?php include_once("./partials/footer.php"); ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


