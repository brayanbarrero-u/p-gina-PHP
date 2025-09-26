<?php
  if (!isset($_COOKIE["USERNAME"])) {
    header("Location: productos.php");
  }
  include_once "db.php";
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
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Inicio</a></li>
        <li class="nav-item"><a class="nav-link active" href="./productos.php">Productos</a></li>
        <li class="nav-item"><a class="nav-link" href="./carrito.php">Carrito</a></li>
      </ul>
    </nav>
    <div class="ingresar">
      <a href="index.php" class="btn btn-outline-danger">salir</a>
    </div>
    </header>




  

        <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">First</th>
            <th scope="col">Last</th>
            <th scope="col">Handle</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($products as $product) {
            ?>
            <tr>
                <th scope="row"><?php echo $product["id"]; ?></th>
                <td><?php echo $product["codigo"]; ?></td>
                <td><?php echo $product["descripcion"]; ?></td>
                <td><?php echo $product["precio"]; ?></td>
                <td><?php echo $product["stock"]; ?></td>
                <td>
                <a href="" class="btn btn-info btn.sm">Editar</a>
                |
                <a href="" class="btn btn-danger btn.sm">Eliminar</a> 
                </td>
            </tr>
            <?php
            }
            ?>

        </tbody>
        </table>

    

    <footer class="text-center py-4">
      <p class="mb-0">&copy; 2025 Mi tienda de mascotas. Todos los derechos reservados.</p>
    </footer>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
