<?php
include_once('./controladores/funciones.php');
$bd = conexion('localhost','restaurant','root','');

if(!isset($_GET['email'])){
    header('location: admin.php');
    exit;
}

$user = buscarPorEmail($bd, 'users', $_GET['email']);
if (!$user) {
    echo "<script>alert('Usuario no encontrado');</script>";
    exit;
}

if ($_POST) {
    $mensaje = $_POST['mensaje'];
    enviarCorreo($user, $mensaje);
    header('Location: admin.php?correo=enviado');
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Enviar correo</title>
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100 bg-light">

    <?php include_once('./partials/header.php'); ?>

    <div class="container pt-5 mt-5 mb-5">
        <div class="card shadow-lg mx-auto" style="max-width: 600px;">
            <div class="card-header bg-danger text-white">
                <h4 class="mb-0">Redactar correo para <?=$user['nombre']?> <?=$user['apellido']?></h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Para:</label>
                        <input type="email" class="form-control" readonly value="<?=$user['email']?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mensaje:</label>
                        <textarea name="mensaje" class="form-control" rows="6" required></textarea>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="admin.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Enviar Correo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
