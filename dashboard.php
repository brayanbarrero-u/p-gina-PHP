<?php
  if (!isset($_COOKIE["USERNAME"])) {
    header("Location: login.php");
    
  }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Mi tienda de mascotas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header class="encabezado d-flex align-items-center justify-content-between p-3 bg-light border-bottom sticky-top">
    <div class="logo">
      <img src="./imagenes/Logo.webp" alt="logo">
    </div>
    <nav class="menu">
      <ul class="nav">
        <li class="container"><h2>Bienvenido <?php echo $_COOKIE["FULLNAME"]; ?></h2></li>
        <li class="nav-item"><a class="nav-link" href="#">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="./productos.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
      </ul>
    </nav>
    <div class="ingresar">
      <a href="index.php" class="btn btn-outline-danger">salir</a>
    </div>
    </header>




  

    <section class="container contenedor-principal mb-5">
      <div class="row">
        <div class="col-md-6 contenedor">
          <h3>Listado Productos</h3>
          <ul>
            <li>Ropa</li>
            <li>Comida</li>
            <li>Juguetes</li>
            <li>Casas</li>
            <li>Rascadores</li>
          </ul>
        </div>
        <div class="col-md-6 contenedor">
          <h3>Listado de clientes</h3>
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

    

    <footer class="text-center py-4">
      <p class="mb-0">&copy; 2025 Mi tienda de mascotas. Todos los derechos reservados.</p>
    </footer>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
