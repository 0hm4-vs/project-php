<?php
include_once('./controladores/funciones.php');
    $errores = [];
    // Si no debo persistir los datos, entonces no declaro variables vacias
    if($_POST){
        // mostrar($_POST);
        $email = trim($_POST['email']);
        $password = trim($_POST['password']);
        $errores = validarIniciarSesion($_POST);
        // mostrar($errores);
        if(count($errores) === 0){
            $bd = conexion('localhost','restaurant','root','');
            $user = buscarPorEmail($bd,'users',$email);
            // mostrar($cliente);
            if($user === false){
                $errores['email'] = 'Datos inválidos - Cliente no registrado';
            }else{
                if(password_verify($password, $user['password'])=== false){
                    $errores['password'] = 'Datos inválidos - Password no correctos - Hash';
                }else{
                    // Sesión - Cookies
                    setUser($user);
                    // mostrar($_SESSION['nombre']);
                    header('location: RegistrarPlatos.php');
                }
            }
            // mostrar($cliente);
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Iniciar Sesión - Sabor Criollo</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<?php include_once('./partials/header.php'); ?>
<br>
<br>

<section class="container my-5 flex-grow-1">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-lg p-2">
        <div class="card-body">
          <h2 class="text-center mb-4 text-black">🍽️ Iniciar Sesión</h2>

          <?php if (count($errores) > 0): ?>
            <div class="alert alert-danger">
              <ul class="mb-0">
                <?php foreach ($errores as $error): ?>
                  <li><?= $error ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Correo electrónico</label>
              <input type="text" name="email" class="form-control" placeholder="Email">
            </div>

            <div class="mb-3">
              <label class="form-label">Contraseña</label>
              <input type="password" name="password" class="form-control" placeholder="Contraseña">
            </div>

            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" name="recuerdame" id="recuerdame">
              <label class="form-check-label" for="recuerdame">
                Recuérdame
              </label>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn btn-danger">Ingresar</button>
            </div>

            <div class="text-center mt-3">
              <a href="registro.php" class="btn btn-link">¿No tienes cuenta? Regístrate aquí</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include_once('./partials/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>