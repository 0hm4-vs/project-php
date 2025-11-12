
<nav class="navbar navbar-expand-lg navbar-light bg-danger shadow fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-dark" href="RegistrarPlatos.php">
      <img src="https://cdn-icons-png.flaticon.com/512/197/197563.png" alt="Logo" width="30" class="me-2">
      <span class="fs-4">Sabor Criollo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link text-dark" href="RegistrarPlatos.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#">Platos</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#">Contacto</a></li>

        <?php
        //mostrar($_SESSION['perfil']);
        if(isset($_SESSION['perfil']) && $_SESSION['perfil'] === 9):?>
          <li class="nav-item">
            <a class="nav-link text-dark" href="admin.php">Administrar</a>
          </li>
        <?php endif;?>

        <?php if (isset($_SESSION['nombre'])): ?>
          <li class="nav-item ms-4">
            <span class="nav-link text-dark fw-bold ">
              <?= strtoupper($_SESSION['nombre']) . ' ' . strtoupper($_SESSION['apellido']) ?>
            </span>
          </li>
          <li class="nav-item">
            <a class="nav-link text-dark" href="logout.php">Cerrar sesión</a>
          </li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link text-dark ms-4" href="login.php">Iniciar sesión</a></li>
          <li class="nav-item"><a class="nav-link text-dark " href="registro.php">Registrarse</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>