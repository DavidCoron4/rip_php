<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: ../login.html');
    exit();
}

require 'conexion.php';

$nombreUsuario = $_SESSION['usuario'];
$rol = strtolower(trim($_SESSION['rol'] ?? ''));
$esAdmin = ($rol === 'administrador' || $rol === 'admin');
$claseRol = $esAdmin ? 'rol-admin' : 'rol-usuario';

/** @var mysqli $db */
$sql = 'SELECT idusuarios, nombre_user, correo, fecha_registro FROM usuarios';
$sql2 = 'SELECT idproductos, idcategorias, nombre, precio, etiqueta, stock, imagen FROM productos';
$result2 = mysqli_query($db, $sql2);
$result = mysqli_query($db, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">
</head>
<body>
    <header class="navbar">
        <span>Rest In Peace</span>
        <nav class="nav_links">
            <a href="#AgregarUsuario" class="btn-form" data-target="form1">Gestion empleados</a>
            <a href="#Productos" class="btn-form" data-target="form2">Gestionar Productos</a>
            <a href="../index.php" class="btn-form">Volver al inicio</a>
            <a href="logout.php" class="btn-form">Cerrar sesión</a>
        </nav>
    </header>

    <main class="admin-main">
        <div class="barra-superior">
            <div class="info-usuario">
                Bienvenido, <strong><?php echo htmlspecialchars($nombreUsuario); ?></strong>
                <span class="badge-rol <?php echo $claseRol; ?>"><?php echo htmlspecialchars($_SESSION['rol'] ?? ''); ?></span>
            </div>
        </div>

        <div id="form1" class="formulario">
            <h3>Usuarios</h3>
            <?php if ($esAdmin): ?>
                <a href="crearUsuario.php" class="btn btn-exito">+ Nuevo empleado</a>
            <?php endif; ?>
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <?php if ($esAdmin): ?>
                                <th class="columna-acciones">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo (int)$fila['idusuarios']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre_user']); ?></td>
                                <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                                <?php if ($esAdmin): ?>
                                    <td>
                                        <a href="editarUsuario.php?id=<?php echo (int)$fila['idusuarios']; ?>" class="btn btn-editar">Editar</a>
                                        <a href="eliminarUsuario.php?id=<?php echo (int)$fila['idusuarios']; ?>" class="btn btn-prligro"
                                           onclick="return confirm('¿Esta seguro que quiere eliminar este usuario?')">Eliminar</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="form2" class="formulario">
            <h3>Gestión de productos</h3>
            <?php if ($esAdmin): ?>
                <a href="crearProducto.php" class="btn btn-exito">+ Nuevo Producto</a>
            <?php endif; ?>
            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID producto</th>
                            <th>ID categoria</th>
                            <th>Nombre</th>
                            <th>Precio</th>
                            <th>Etiqueta</th>
                            <th>Stock</th>
                            <th>Imagen</th>
                            <?php if ($esAdmin): ?>
                                <th class="columna-acciones">Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fila = mysqli_fetch_assoc($result2)): ?>
                            <tr>
                                <td><?php echo (int)$fila['idproductos']; ?></td>
                                <td><?php echo (int)$fila['idcategorias']; ?></td>
                                <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                                <td><?php echo htmlspecialchars($fila['precio']); ?></td>
                                <td><?php echo htmlspecialchars($fila['etiqueta']); ?></td>
                                <td><?php echo (int)$fila['stock']; ?></td>
                                <td><?php echo htmlspecialchars($fila['imagen']); ?></td>
                                <?php if ($esAdmin): ?>
                                    <td>
                                        <a href="editarProducto.php?id=<?php echo (int)$fila['idproductos']; ?>" class="btn btn-editar">Editar</a>
                                        <a href="eliminarProducto.php?id=<?php echo (int)$fila['idproductos']; ?>" class="btn btn-prligro"
                                           onclick="return confirm('¿Esta seguro que quiere eliminar este producto?')">Eliminar</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="../js/script.js"></script>
</body>
</html>