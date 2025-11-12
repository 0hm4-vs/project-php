<?php

 include_once('./controladores/funciones.php');
 $bd = conexion('localhost','restaurant','root','');
 $user = listar_users($bd,'users');
 //mostrar($user);
 //middleware ruta ---si estoy usando cookies, pero este caso no
//  if(!$_SESSION['nombre'] || !$_COOKIE['email']){
//     header('location:login.php');
//  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar</title>
    <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>
<body>
    <?php
        include_once('./partials/header.php');
    ?>
    <br>
    <h1 class="text-center display-4 pt-5">Administrar usuarios</h1>
    <br>
    <table class="table mx-2">
        <thead>
            <tr>
                <th scope="col"> ID</th>
                <th scope="col"> NOMBRE</th>
                <th scope="col"> APELLIDO</th>
                <th scope="col"> EMAIL</th>
                <th scope="col">ENVIAR CORREO</th>
            </tr>
        </thead>
        <TBody>
            <?php
            foreach($user as $user):?>
            <tr>
                <th scope="row"><?=$user['id'];?></th>
                <td><?=$user['nombre'];?></td>
                <td><?=$user['apellido'];?></td>
                <td><?=$user['email'];?></td>
                <td><a href="enviarCorreo.php?email=<?=$user['email'];?>" class="btn btn-outline-primary">ENVIAR CORREO</a></td>
            </tr>
            <?php endforeach;?>
        </TBody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>