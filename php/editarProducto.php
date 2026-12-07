<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Administrador') {
    header('Location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';

$idProducto = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($idProducto <= 0) {
    header('Location: administracion.php');
    exit();
}

$stmt = $db->prepare('SELECT nombre, precio, etiqueta, stock, imagen, idcategorias FROM productos WHERE idproductos = ?');
$stmt->bind_param('i', $idProducto);
$stmt->execute();
$producto = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$producto) {
    header('Location: administracion.php');
    exit();
}

$categorias = [];
$resCat = $db->query('SELECT idcategorias, nombre FROM categorias ORDER BY idcategorias ASC');
if ($resCat) {
    $categorias = $resCat->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreProducto = trim($_POST['nombreProducto'] ?? '');
    $precio         = (float)($_POST['precio'] ?? 0);
    $etiquetaRaw    = trim($_POST['etiqueta'] ?? '');
    $etiqueta       = $etiquetaRaw !== '' ? $etiquetaRaw : null;
    $stock          = (int)($_POST['stock'] ?? 0);
    $idCategoria    = (int)($_POST['idcategorias'] ?? ($producto['idcategorias'] ?? 1));

    $imagen = $producto['imagen'];
    if (!empty($_FILES['imagen']['name']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = basename($_FILES['imagen']['name']);
        $destino = '../imagenes/' . $nombreArchivo;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destino)) {
            $imagen = 'imagenes/' . $nombreArchivo;
        }
    }

    $update = $db->prepare(
        'UPDATE productos SET nombre = ?, precio = ?, etiqueta = ?, stock = ?, imagen = ?, idcategorias = ? WHERE idproductos = ?'
    );
    $update->bind_param('sdsisii', $nombreProducto, $precio, $etiqueta, $stock, $imagen, $idCategoria, $idProducto);
    $update->execute();
    $update->close();

    header('Location: administracion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">
</head>
<body>
    <div class="contenedor-chico">
        <h2>Editar Producto</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo (int)$idProducto; ?>">

            <div class="grupo-form">
                <label>Nombre Producto</label>
                <input type="text" name="nombreProducto" value="<?php echo htmlspecialchars($producto['nombre'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="grupo-form">
                <label>Categoría</label>
                <select name="idcategorias" required>
                    <?php foreach ($categorias as $cat): ?>
                        <?php $selected = ((int)$cat['idcategorias'] === (int)$producto['idcategorias']) ? 'selected' : ''; ?>
                        <option value="<?php echo (int)$cat['idcategorias']; ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($cat['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="grupo-form">
                <label>Precio</label>
                <input type="number" name="precio" step="0.01" min="0" value="<?php echo htmlspecialchars((string)($producto['precio'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>

            <div class="grupo-form">
                <label>Etiqueta</label>
                <input type="text" name="etiqueta" value="<?php echo htmlspecialchars($producto['etiqueta'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="grupo-form">
                <label>Stock</label>
                <input type="number" name="stock" min="0" value="<?php echo htmlspecialchars((string)($producto['stock'] ?? 0), ENT_QUOTES, 'UTF-8'); ?>">
            </div>

            <div class="grupo-form">
                <label>Imagen del producto</label>
                <?php if (!empty($producto['imagen'])): ?>
                    <p>Actual: <?php echo htmlspecialchars($producto['imagen'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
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