<?php 
session_start();
if(!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Administrador'){
    header('location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = $_POST['password'];
    $stmt = $db->prepare('INSERT INTO usuarios(nombre_user,correo,contrasena) VALUES (?,?,?)');
    $stmt -> bind_param("sss",$nombre,$correo,$password);
    $stmt -> execute();

    header('location: administracion.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Usuario</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">    
</head>
<body>
    <div class="contenedor-chico">
        <h2>Registrar empleado</h2>
            <form method="POST">
                <div class="group-form">
                    <Label>Nombre Completo</Label>
                    <input type="text" name="nombre" placeholder="Ej. Un nombre con apellidos" required>
                </div>
                <div class="grupo-form">
                    <label>Correo</label>
                    <input type="email" name="correo" placeholder="ejemplo@dominio.com" required>
                </div>
                <div class="grupo-form">
                    <label>Contraseña</label>
                    <input type="password" name="password" placeholder="*******" required>
                </div>
                <div class="acciones-form">
                    <button type="submit" class="btn btn-exito">Guardar</button>
                    <a href="administracion.php" class="btn btn-secundario">Cancelar</a>
                </div>
            </form>
    </div>
    
</body>
</html>