<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mi tienda de mascotas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <!-- ENCABEZADO -->
  <header class="encabezado d-flex align-items-center justify-content-between p-3 sticky-top">
    <div class="logo">
      <img src="./imagenes/Logo.webp" alt="logo">
    </div>
    <nav class="menu">
      <ul class="nav">
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-home"></i> Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-paw"></i> Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-shopping-cart"></i> Carrito</a></li>
      </ul>
    </nav>
    <div class="ingresar">
      <a href="./login.php" class="btn btn-primary"><i class="fas fa-user"></i> Ingresar</a>
    </div>
  </header>

  <!-- BANNERS -->
  <section class="banner-imagenes d-flex overflow-auto p-3">
    <img src="./imagenes/Banner1.webp" alt="Imagen 1" class="img-fluid">
    <img src="./imagenes/Banner2.webp" alt="Imagen 2" class="img-fluid">
    <img src="./imagenes/Banner3.webp" alt="Imagen 3" class="img-fluid">
  </section>

  <!-- CARRUSEL -->
  <div id="myCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
      <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="./imagenes/Carrusel1.webp" class="d-block w-100" alt="Carrusel 1">
        <div class="carousel-caption">
          <h1>Productos para tu mascota</h1>
          <p>Encuentra ropa, comida y más.</p>
          <p><a class="btn btn-lg btn-warning" href="#">Más información</a></p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="./imagenes/Carrusel2.webp" class="d-block w-100" alt="Carrusel 2">
        <div class="carousel-caption">
          <h1>Comodidad y estilo</h1>
          <p>Tu mascota se lo merece.</p>
          <p><a class="btn btn-lg btn-warning" href="#">Ver productos</a></p>
        </div>
      </div>
      <div class="carousel-item">
        <img src="./imagenes/Carrusel3.webp" class="d-block w-100" alt="Carrusel 3">
        <div class="carousel-caption text-end">
          <h1>Calidad garantizada</h1>
          <p>Productos seguros y resistentes.</p>
          <p><a class="btn btn-lg btn-warning" href="#">Comprar ahora</a></p>
        </div>
      </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- LISTAS -->
  <section class="container contenedor-principal mb-5">
    <div class="row">
      <div class="col-md-6 contenedor">
        <h3><i class="fas fa-bone"></i> Listado Productos</h3>
        <ul>
          <li>Ropa</li>
          <li>Comida</li>
          <li>Juguetes</li>
          <li>Casas</li>
          <li>Rascadores</li>
        </ul>
      </div>
      <div class="col-md-6 contenedor">
        <h3><i class="fas fa-users"></i> Listado de clientes</h3>
        <ul>
          <li>Pepito Pérez</li>
          <li>Maria Tovas</li>
          <li>Jessica Fernandez</li>
          <li>Mariana Castañeda</li>
          <li>Felix Sastoque</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- MARKETING -->
  <div class="container marketing mb-5">
    <div class="row text-center">
      <div class="col-lg-4 tarjeta">
        <h2 class="fw-normal">Accesorios</h2>
        <p>Collares, correas, ropa de temporada y más.</p>
        <p><a class="btn btn-outline-primary" href="#">Ver detalles »</a></p>
      </div>
      <div class="col-lg-4 tarjeta">
        <h2 class="fw-normal">Alimentos</h2>
        <p>Nutrición balanceada y snacks saludables.</p>
        <p><a class="btn btn-outline-primary" href="#">Ver detalles »</a></p>
      </div>
      <div class="col-lg-4 tarjeta">
        <h2 class="fw-normal">Hogar</h2>
        <p>Casas, camas y muebles especiales para mascotas.</p>
        <p><a class="btn btn-outline-primary" href="#">Ver detalles »</a></p>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="text-center">
    <p>&copy; 2025 Mi tienda de mascotas. Todos los derechos reservados.</p>
    <div class="social-icons">
      <a href="#"><i class="fab fa-facebook-f"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-twitter"></i></a>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>