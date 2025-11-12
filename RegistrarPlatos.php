<?php
include_once("./controladores/funciones.php");
$bd = conexion("localhost", "restaurant", "root", "");

$errores = [];
$nombre = $descripcion = $precio = $descuento = '';

if ($_POST) {
    $errores = validarPlato($_POST, $_FILES['imagen']);

    if (count($errores) === 0) {
        $nombreImagen = armarLaImagen($_FILES['imagen']);

        $resultado = guardar_plato($bd, "dishes", $_POST, $nombreImagen);

        if ($resultado === true) {
            header("Location: confirmacionPlato.php");
            exit;
        } else {
            $errores['bd'] = $resultado;
        }
    }
}
?>

<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sabor Criollo</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/197/197563.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Navbar nuevo diseño -->
<?php
include_once('./partials/header.php');
?>
<br>
<br>
<!-- Carrusel de platillos -->
<section class="bg-dark py-5">
  <div class="container">
    <h2 class="text-center text-white mb-4">🍝 Platillos Populares</h2>
    <div id="carruselPlatos" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="https://antiguatabernaqueirolo.com/wp-content/uploads/2018/09/los-platos-criollos-que-debes-probar-si-vienes-a-peru.jpg" class="d-block w-100 rounded" style="height: 400px; object-fit: cover;" alt="Pasta Bolognesa">
        </div>
        <div class="carousel-item">
          <img src="https://usil-blog.s3.amazonaws.com/PROD/blog/image/cebiche-peruano.jpg" class="d-block w-100 rounded" style="height: 400px; object-fit: cover;" alt="Ceviche Clásico">
        </div>
        <div class="carousel-item">
          <img src="https://www.peruhop.com/wp-content/uploads/platos-tipicos-de-lima-causa-rellena-790x395.jpg" class="d-block w-100 rounded" style="height: 400px; object-fit: cover;" alt="Lomo Saltado">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carruselPlatos" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Anterior</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carruselPlatos" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Siguiente</span>
      </button>
    </div>
  </div>
</section>

<!-- Sección de platillo recomendado -->
<section class="bg-warning-subtle py-5">
  <div class="container text-center">
    <h2 class="mb-3">🌟 Platillo Recomendado</h2>
    <p class="lead">No te pierdas nuestro delicioso <strong>Ají de Gallina</strong> con arroz blanco y papas doradas. ¡Una explosión de sabor!</p>
    <img src="https://tofuu.getjusto.com/orioneat-local/resized2/hoqLh6HwkZH5Hun3G-2400-x.webp" class="img-fluid rounded shadow" alt="Ají de Gallina" style="max-height: 300px; object-fit: cover;">
  </div>
</section>

<section id="formulario" class="container my-5 flex-grow-1">
  <h2 class="text-center mb-4">🍽️ Registrar Nuevo Plato</h2>

  <?php if (!empty($errores)) : ?>
    <ul class="alert alert-danger">
      <?php foreach ($errores as $error) : ?>
        <li><?= $error ?></li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow" novalidate>
    <div class="mb-3">
      <label class="form-label">Nombre del Plato</label>
      <input type="text" placeholder="nombre" name="nombre" class="form-control" required value="<?= $_POST['nombre'] ?? '' ?>">
    </div>

    <div class="mb-3">
      <label class="form-label">Descripción</label>
      <textarea name="descripcion" placeholder="descripcion del plato" class="form-control" rows="3" required><?= $_POST['descripcion'] ?? '' ?></textarea>
    </div>

    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Precio (S/.)</label>
        <input type="number" name="precio" class="form-control" required min="30" max="190" value="<?= $_POST['precio'] ?? '' ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Descuento</label>
        <select name="descuento" class="form-select" required>
          <option value="">Seleccione un descuento</option>
          <option value="10" <?= (isset($_POST['descuento']) && $_POST['descuento'] == '10') ? 'selected' : '' ?>>10%</option>
          <option value="15" <?= (isset($_POST['descuento']) && $_POST['descuento'] == '15') ? 'selected' : '' ?>>15%</option>
          <option value="20" <?= (isset($_POST['descuento']) && $_POST['descuento'] == '20') ? 'selected' : '' ?>>20%</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Imagen del Plato</label>
      <input type="file" name="imagen" class="form-control" required>
    </div>

    <div class="text-end">
      <button type="submit" class="btn btn-danger">Registrar</button>
    </div>
  </form>
</section>


<!-- Footer nuevo diseño -->
<?php
include_once('./partials/footer.php');
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

