<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Administrador') {
    header('Location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';

$categorias = [];
$resCat = $db->query("SELECT idcategorias, nombre FROM categorias ORDER BY idcategorias ASC");
if ($resCat) {
    $categorias = $resCat->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreProducto = trim($_POST['nombreProducto'] ?? '');
    $precio         = (float)($_POST['precio'] ?? 0);
    $etiquetaRaw    = trim($_POST['etiqueta'] ?? '');
    $etiqueta       = $etiquetaRaw !== '' ? $etiquetaRaw : null;
    $stock          = (int)($_POST['stock'] ?? 0);
    $idCategoria    = (int)($_POST['idcategorias'] ?? 1);
    $imagen         = null;

    if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = basename($_FILES['imagen']['name']);
        $destino = '../imagenes/' . $nombreArchivo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $imagen = 'imagenes/' . $nombreArchivo;
        }
    }

    $stmt = $db->prepare('INSERT INTO productos (nombre, precio, etiqueta, stock, imagen, idcategorias) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->bind_param("sdsisi", $nombreProducto, $precio, $etiqueta, $stock, $imagen, $idCategoria);
    $stmt->execute();
    $stmt->close();

    header('Location: administracion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Producto</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">
</head>
<body>
    <div class="contenedor-chico">
        <h2>Registrar Producto</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="grupo-form">
                <label>Nombre Producto</label>
                <input type="text" name="nombreProducto" placeholder="Ej. Playera Gothic Oversize" required>
            </div>
            <div class="grupo-form">
                <label>Categoría</label>
                <select name="idcategorias" required>
                    <?php if (empty($categorias)): ?>
                        <option value="1">Ropa</option>
                        <option value="2">Gorras</option>
                    <?php else: ?>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo (int)$cat['idcategorias']; ?>">
                                <?php echo htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="grupo-form">
                <label>Precio</label>
                <input type="number" name="precio" step="0.01" min="0" placeholder="$$$" required>
            </div>
            <div class="grupo-form">
                <label>Etiqueta</label>
                <input type="text" name="etiqueta" placeholder="Estreno">
            </div>
            <div class="grupo-form">
                <label>Stock</label>
                <input type="number" name="stock" min="0" placeholder="Existencia">
            </div>
            <div class="grupo-form">
                <label>Imagen del producto</label>
                <input type="file" id="imagen" name="imagen" accept="image/*">
            </div>
            <div class="acciones-form">
                <button type="submit" class="btn btn-exito">Guardar</button>
                <a href="administracion.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>