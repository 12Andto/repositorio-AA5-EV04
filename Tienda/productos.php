<?php
include("conexion.php");

// Función para mostrar productos de una categoría
function mostrarCategoria($conn, $categoria, $titulo) {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE categoria = ?");
    $stmt->bind_param("s", $categoria);
    $stmt->execute();
    $resultado = $stmt->get_result();

    echo "<section class='productos'>";
    echo "<h2>" . htmlspecialchars($titulo) . "</h2>";
    echo "<div class='galeria'>";

    if ($resultado->num_rows > 0) {
        while ($row = $resultado->fetch_assoc()) {
            echo "<div class='producto'>";
            echo "<img src='img/" . htmlspecialchars($row['imagen']) . "' alt='" . htmlspecialchars($row['nombre']) . "' />";
            echo "<h3>" . htmlspecialchars($row['nombre']) . "</h3>";
            echo "<p>" . htmlspecialchars($row['descripcion']) . "</p>";
            echo "<p><strong>$" . number_format($row['precio'], 2) . "</strong></p>";
            echo "<form method='POST' action='carrito.php'>";
            echo "<input type='hidden' name='producto_id' value='" . $row['id'] . "'>";
            echo "<label>Talla: <input type='number' name='talla' value='1' min='1'></label><br>";
            echo "<label>Cantidad: <input type='number' name='cantidad' value='1' min='1'></label><br>";
            echo "<button type='submit'>Agregar al carrito</button>";
            echo "</form>";
            echo "</div>";
        }
    } else {
        echo "<p>No hay productos en esta categoría.</p>";
    }

    echo "</div></section>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Productos</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <header>
    <nav>
      <ul>
        <li><a href="index.html">INICIO</a></li>
        <li class="inicio"><a href="productos.php">PRODUCTOS</a></li>
        <li><a href="ofertas.php">OFERTAS</a></li>
        <li><a href="contacto.html">CONTACTO</a></li>
        <li><a href="inicio_de_sesion.html">INICIO DE SESIÓN</a></li>
        <li><a href="carrito.php">CARRITO</a></li>
        <li><a href="politicas.html">POLÍTICAS</a></li>
        <li>
          <div class="barra">
            <input type="text" name="buscar" id="buscador" placeholder="Buscar" />
            <button onclick="buscar()">Buscar</button>
          </div>
        </li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <img src="img/37.jpg" alt="logo" class="banner-img" />
  </section>

  <main>
    <?php
      mostrarCategoria($conn, "nino", "NIÑO");
      mostrarCategoria($conn, "nina", "NIÑA");
      mostrarCategoria($conn, "dama", "DAMA");
      mostrarCategoria($conn, "caballero", "CABALLERO");
    ?>
  </main>

  <footer>
    <img src="https://www.ablaempleo.es/wp-
