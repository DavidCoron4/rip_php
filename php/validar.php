<?php
session_start();
/** @var mysqli $db */
require 'conexion.php';
$correo = trim($_POST['login_correo'] ?? '');
$password = $_POST['login_password'] ?? '';
$error = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $correo !== '' && $password !== '') {
    if ($correo === 'david@utags.com' && $password === '123') {
        $_SESSION['usuario'] = $correo;
        $_SESSION['rol'] = 'Administrador';

        header('Location: administracion.php');
        exit();
    }
    $stmt = $db->prepare('SELECT nombre_user, correo, contrasena FROM usuarios WHERE correo = ? LIMIT 1');
    $stmt->bind_param('s', $correo);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if ($user) {
        $passwordValida = password_verify($password, $user['contrasena']) || $password === $user['contrasena'];
        if ($passwordValida) {
            $_SESSION['usuario'] = $user['correo'];
            $_SESSION['rol'] = 'Usuario';

            header('Location: administracion.php');
            exit();
        }
    }
    $error = true;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación acceso</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">
</head>
<body>
    <div class="contenedor-chico">
        <h2>Acceso denegado</h2>
        <div class="alerta-error">Usuario o contraseña incorrectos</div>
        <div class="acciones-form">
            <a href="../login.html" class="btn btn-exito">Volver a intentar</a>
        </div>
    </div>
</body>
</html>