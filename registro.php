<?php
$errores = [];
    $nombre = '';
    $apellido = '';
    $email = '';
    $password = '';
    $confirm_password = '';
    include_once('./controladores/funciones.php');
    $bd = conexion('localhost','restaurant','root','');

    if($_POST){
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        //validar user
        $errores = validarUser($_POST);

        //si no hay errores, guardar en base de datos
        if(count($errores) === 0){
            $usuario = buscarPorEmail($bd, 'users', $email);

            if ($usuario === false){
                guardar_user($bd, 'users', $_POST);
                header('location: RegistrarPlatos.php');
                exit;
            } else{
                $errores['email'] = ' El correo ya esta registrado';
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
</head>
<body class="d-flex flex-column min-vh-100">
    <?php include ('./partials/header.php'); ?>
    <br>
    <br>
    <br>
    <section id="formulario" class="container my-5 flex-grow-1">
      <h2 class="text-center mb-4">👤 Crear tu Cuenta </h2>

        <?php if (count($errores) > 0): ?>
           <div class="alert alert-danger">
              <ul class="mb-0">
                  <?php foreach ($errores as $error): ?>
                     <li><?= $error; ?></li>
                  <?php endforeach; ?>
              </ul>
           </div>
       <?php endif; ?>
       <form method="POST" class="mx-auto" enctype="multipart/form-data" novalidate style="max-width: 400px;">

          <div class="mb-3">
              <label for="nombre" class="form-label">Nombre</label>
              <input type="text" name="nombre" id="nombre" class="form-control" required="required"  value="<?=$nombre === '' ? '' : $nombre;?>">
          </div>
          <div class="mb-3">
              <label for="apellido" class="form-label">Apellido</label>
              <input type="text" name="apellido" id="apellido" class="form-control" required="required" value="<?=$apellido === '' ? '' : $apellido;?>">
          </div>
          <div class="mb-3">
              <label for="correo" class="form-label">Correo electrónico</label>
              <input type="email" name="email" id="correo" class="form-control" required="required"  value="<?=$email === '' ? '' : $email;?>">
          </div>
          <div class="mb-3">
              <label for="clave" class="form-label">Contraseña</label>
              <input type="password" name="password" id="clave"       class="form-control" required="required">
          </div>
          <div class="mb-3">
              <label for="confirmar" class="form-label">Confirmar contraseña</label>
              <input type="password" name="confirm_password" id="confirmar" class="form-control" required="required">
          </div>
          <button type="submit" class="btn btn-danger w-100">Registrarse</button>
          <a href="login.php" class="btn btn-link w-100 mt-2">¿Ya tienes cuenta? Inicia sesión</a>
       </form>

    </section>


   <?php
include_once('./partials/footer.php');
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>