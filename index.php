<?php
session_start();

/** @var mysqli $db */
require 'php/conexion.php';

$sql = "SELECT p.idproductos, p.idcategorias, p.nombre, p.precio, p.etiqueta, p.stock, p.imagen, c.nombre AS categoria
        FROM productos p
        LEFT JOIN categorias c ON p.idcategorias = c.idcategorias
        ORDER BY p.idproductos DESC";

$stmt = $db->prepare($sql);
$stmt->execute();
$resultado = $stmt->get_result();
$productos = $resultado->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>REST in PEACE — Tienda Oficial</title>
  <link rel="icon" href="imagenes/Logo_RIP.jfif">
  <link rel="stylesheet" href="css/principal.css">
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

  <!-- BARRA DE NAVEGACIÓN -->
  <header class="navbar">
    <div class="logo">
      <span>REST in PEACE</span>
    </div>
    <nav class="nav-links">
      <a href="#productos" class="active">Productos</a>
      <a href="#contacto">Contacto</a>
      <a href="#nosotros">Sobre Nosotros</a>
    </nav>
    <div class="nav-right">
      <!-- Botón del carrito con su contador -->
      <button id="abrir_carrito_btn" class="carrito-icon-btn" style="background:transparent; border:none; color:#fff; font-size:1.2rem; cursor:pointer; margin-right:15px; position:relative;">
        <i class="fa-solid fa-bag-shopping"></i>
        <span id="contador_carrito" style="position:absolute; top:-8px; right:-10px; background-color:#ff3333; color:white; font-size:0.75rem; font-weight:bold; padding:2px 6px; border-radius:50%;">0</span>
      </button>

      <?php if (isset($_SESSION['rol']) && !empty($_SESSION['rol'])): ?>
        <span class="login-btn" style="cursor: default;">
          <i class="fa-regular fa-user"></i>
          <?php echo htmlspecialchars($_SESSION['rol'], ENT_QUOTES, 'UTF-8'); ?>
        </span>

        <?php if ($_SESSION['rol'] === 'Administrador'): ?>
          <a href="php/administracion.php" class="login-btn" style="margin-left: 8px;">
            administracion
          </a>
        <?php endif; ?>

        <a href="php/logout.php" class="login-btn" style="margin-left: 8px;" title="Cerrar sesión">
          <i class="fa-solid fa-right-from-bracket"></i> Salir
        </a>
      <?php else: ?>
        <!-- Botón de Iniciar Sesión -->
        <a href="login.html" class="login-btn">
          <i class="fa-regular fa-user"></i> Iniciar sesión
        </a>
      <?php endif; ?>
    </div>
  </header>

  <!-- HERO SECTION -->
  <section class="hero">
    <div class="hero-content">
      <h1>Bienvenido a nuestra tienda</h1>
      <p>Explora nuestros productos y encuentra lo que necesitas.</p>
      <div class="hero-actions">
        <a href="#productos" class="btn btn-primary">Ver Colección</a>
        <a href="#nosotros" class="btn btn-outline">Saber Más</a>
      </div>
    </div>
  </section>

  <!-- SECCIÓN DE PRODUCTOS -->
  <section id="productos" class="section">
    <div class="section-title">
      <h2>Nuestros Productos</h2>
      <p>Colección exclusiva con acabados premium y diseño gótico urbano.</p>
    </div>

    <!-- Filtros de Categorías -->
    <div class="category-filters">
      <button class="filter-btn active" data-category="all">Todos</button>
      <button class="filter-btn" data-category="ropa">Ropa</button>
      <button class="filter-btn" data-category="gorras">Gorras</button>
    </div>

    <!-- Grid de Productos desde MySQL -->
    <div class="products-grid">
      <?php if (empty($productos)): ?>
        <p style="color: #888; text-align: center; width: 100%;">No hay productos disponibles por el momento.</p>
      <?php else: ?>
        <?php foreach ($productos as $prod): ?>
          <?php
            $idCat = (int)($prod['idcategorias'] ?? 1);
            $catTexto = strtolower($prod['categoria'] ?? '');
            $categoriaFiltro = ($idCat === 2 || strpos($catTexto, 'gorra') !== false) ? 'gorras' : 'ropa';
            $categoriaTexto  = !empty($prod['categoria']) ? $prod['categoria'] : ($categoriaFiltro === 'gorras' ? 'Gorras' : 'Ropa');

            $nombreSeguro = htmlspecialchars($prod['nombre'], ENT_QUOTES, 'UTF-8');
            $catVisible   = htmlspecialchars($categoriaTexto, ENT_QUOTES, 'UTF-8');
            $precioNum    = (float)$prod['precio'];

            $imgBD = trim($prod['imagen'] ?? '');
            if ($imgBD === '') {
                $rutaImagen = 'imagenes/default.png';
            } elseif (strpos($imgBD, 'imagenes/') === 0) {
                $rutaImagen = $imgBD;
            } elseif (strpos($imgBD, '../imagenes/') === 0) {
                $rutaImagen = substr($imgBD, 3);
            } else {
                $rutaImagen = 'imagenes/' . $imgBD;
            }
            $rutaImagen = htmlspecialchars($rutaImagen, ENT_QUOTES, 'UTF-8');
          ?>

          <div class="product-card" data-category="<?php echo $categoriaFiltro; ?>">
            <?php if (!empty($prod['etiqueta'])): ?>
              <div class="product-badge"><?php echo htmlspecialchars($prod['etiqueta'], ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <div class="product-img">
              <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $nombreSeguro; ?>">
            </div>

            <div class="product-info">
              <div class="product-category"><?php echo $catVisible; ?></div>
              <h3 class="product-name"><?php echo $nombreSeguro; ?></h3>
              <div class="product-bottom">
                <span class="product-price">$<?php echo number_format($precioNum, 2); ?> MXN</span>
                <button
                  class="add-to-cart-btn"
                  data-id="<?php echo (int)$prod['idproductos']; ?>"
                  data-name="<?php echo $nombreSeguro; ?>"
                  data-price="<?php echo $precioNum; ?>"
                >
                  <i class="fa-solid fa-plus"></i>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- SECCIÓN CONTACTO -->
  <section id="contacto" class="section">
    <div class="section-title">
      <h2>Contacto</h2>
      <p>¿Tienes dudas o comentarios? Escríbenos y te responderemos lo antes posible.</p>
    </div>
    <div class="contact-container">
      <form class="contact-form" onsubmit="event.preventDefault(); alert('Mensaje enviado correctamente');">
        <div class="form-group">
          <label for="name">Nombre Completo</label>
          <input type="text" id="name" placeholder="Tu nombre" required>
        </div>
        <div class="form-group">
          <label for="email">Correo Electrónico</label>
          <input type="email" id="email" placeholder="correo@ejemplo.com" required>
        </div>
        <div class="form-group">
          <label for="message">Mensaje</label>
          <textarea id="message" rows="5" placeholder="¿En qué podemos ayudarte?" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%;">Enviar Mensaje</button>
      </form>
    </div>
  </section>

  <!-- SECCIÓN SOBRE NOSOTROS -->
  <section id="nosotros" class="section bg-card">
    <div class="about-container">
      <div class="about-text">
        <div class="section-title" style="text-align: left;">
          <h2>Sobre Nosotros</h2>
        </div>
        <p>En <strong>REST in PEACE</strong> fusionamos el diseño underground, la moda urbana y la estética atemporal para crear prendas y accesorios con identidad propia.</p>
        <p>Cada pieza está confeccionada con materiales de la más alta calidad, cuidando cada detalle desde el patrón inicial hasta el empaque final.</p>
        <div class="stats-grid">
          <div class="stat-item">
            <h3>+5K</h3>
            <p>Clientes Satisfechos</p>
          </div>
          <div class="stat-item">
            <h3>100%</h3>
            <p>Calidad Garantizada</p>
          </div>
          <div class="stat-item">
            <h3>Envío</h3>
            <p>A todo el país</p>
          </div>
        </div>
      </div>
      <div class="about-img">
        <img src="" alt="Sobre nosotros">
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <div class="footer-container">
      <div class="footer-brand">
        <div class="logo">
          <span>REST in PEACE</span>
        </div>
        <p style="margin-top: 15px; color: #888; font-size: 0.9rem;">
          Estilo, actitud e identidad sin filtros.
        </p>
      </div>
      <div class="footer-links">
        <h4>Enlaces Rápidos</h4>
        <ul>
          <li><a href="#productos">Productos</a></li>
          <li><a href="#nosotros">Sobre Nosotros</a></li>
          <li><a href="#contacto">Contacto</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      © 2026 REST in PEACE. Todos los derechos reservados.
    </div>
  </footer>

  <!-- PANEL LATERAL DEL CARRITO -->
  <div id="carrito_panel" class="carrito-panel">
      <div class="carrito-header">
          <h3><i class="fa-solid fa-cart-shopping"></i> Tu Cripta (Carrito)</h3>
          <button id="cerrar_carrito">×</button>
      </div>
      
      <div id="carrito_items" class="carrito-items">
          <p class="carrito_vacio">El carrito esta vacio por ahora</p>
      </div>

      <div class="carrito-footer">
          <div class="carrito-total">
              <span>Total:</span>
              <span id="total_precio">$0.00 MXN</span>
          </div>
          <button id="btn_comprar" class="btn-comprar">Finalizar Compra</button>
      </div>
  </div>

  <!-- SCRIPT DE JAVASCRIPT -->
  <script src="js/carrito.js"></script>
  <script src="js/filtros.js"></script>

</body>
</html>