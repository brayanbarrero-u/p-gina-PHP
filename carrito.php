<?php
session_start();
if (!isset($_COOKIE["USERNAME"])) {
    header("Location: carrito.php");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Carrito de Compra</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        
        h1 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        .quantity-controls { display: flex; justify-content: center; align-items: center; gap: 8px; }
        .btn { padding: 6px 10px; cursor: pointer; border: none; border-radius: 5px; }
        .btn-minus { background: #dc3545; color: #fff; }
        .btn-plus { background: #28a745; color: #fff; }
        .total { text-align: right; margin-top: 20px; font-size: 20px; font-weight: bold; }
    </style>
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
        <li class="nav-item"><a class="nav-link" href="#">Carrito</a></li>
      </ul>
    </nav>
    <div class="ingresar">
      <a href="index.php" class="btn btn-outline-danger">salir</a>
    </div>
    </header>
    <div class="container">
        <h1>🛒 Carrito de Compras</h1>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody id="cart-body">
                <?php
                $productos = [
                    ["Comida Perros", 85000],
                    ["Cama Perros", 45000],
                    ["Juguete Perro", 15000],
                    ["Comida Gatos''", 65000],
                    ["Cama Gatos", 30000],
                    ["Juguete Gato", 12000],
                    ["Comida Pajaro", 35000],
                    ["Cama Pajaro", 22000],
                    ["Juguete Pajaro", 8000],
                    ["Casa Perro o Gato", 125000],
                ];

                foreach ($productos as $index => $producto) {
                    echo "<tr>
                            <td>{$producto[0]}</td>
                            <td>\${$producto[1]}</td>
                            <td>
                                <div class='quantity-controls'>
                                    <button class='btn btn-minus' onclick='updateQuantity($index, -1)'>-</button>
                                    <span id='qty-$index'>0</span>
                                    <button class='btn btn-plus' onclick='updateQuantity($index, 1)'>+</button>
                                </div>
                            </td>
                            <td>\$<span id='subtotal-$index'>0</span></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="total">
            Total: $<span id="total">0</span>
        </div>


    <!-- Botón de confirmar compra -->
    <div style="text-align: right; margin-top: 20px;">
    <button class="btn btn-plus" onclick="confirmarCompra()">Confirmar Compra</button>
    </div>
        
    </div>


    

    <script>
        const precios = [85000,45000,15000,65000,30000,12000,35000,22000,8000,125000];
        const cantidades = new Array(precios.length).fill(0);

        function updateQuantity(index, delta) {
            cantidades[index] = Math.max(0, cantidades[index] + delta);
            document.getElementById("qty-" + index).innerText = cantidades[index];
            document.getElementById("subtotal-" + index).innerText = (cantidades[index] * precios[index]).toFixed(2);
            updateTotal();
        }

        function updateTotal() {
            let total = 0;
            for (let i = 0; i < precios.length; i++) {
                total += cantidades[i] * precios[i];
            }
            document.getElementById("total").innerText = total.toFixed(2);
        }
        function confirmarCompra() {
    if (cantidades.reduce((a, b) => a + b, 0) === 0) {
        alert("⚠️ No hay productos en el carrito.");
    } else {
        alert("✅ Su compra se realizó correctamente.");
        // Aquí más adelante podrías enviar los datos al servidor con fetch/AJAX
    }
}
    </script>
</body>
</html>
