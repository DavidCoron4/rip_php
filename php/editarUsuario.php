<?php
session_start();
if (!isset($_SESSION['usuario']) || !isset($_SESSION['rol']) || $_SESSION['rol'] !== 'Administrador') {
    header('Location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';

$idUsuario = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($idUsuario <= 0) {
    header('Location: administracion.php');
    exit();
}
$stmt = $db->prepare('SELECT nombre_user, correo FROM usuarios WHERE idusuarios = ?');
$stmt->bind_param('i', $idUsuario);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if (!$usuario) {
    header('Location: administracion.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $correo = trim($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nombre !== '' && $correo !== '') {
        if ($password !== '') {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $db->prepare('UPDATE usuarios SET nombre_user = ?, correo = ?, contrasena = ? WHERE idusuarios = ?');
            $update->bind_param('sssi', $nombre, $correo, $passwordHash, $idUsuario);
        } else {
            $update = $db->prepare('UPDATE usuarios SET nombre_user = ?, correo = ? WHERE idusuarios = ?');
            $update->bind_param('ssi', $nombre, $correo, $idUsuario);
        }

        $update->execute();
        header('Location: administracion.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar usuario</title>
    <link rel="icon" href="../imagenes/Logo_RIP.jfif">
    <link rel="stylesheet" href="../css/administracion.css">
</head>
<body>
    <div class="contenedor-chico">
        <h2>Editar Usuario</h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php htmlspecialchars((String)$idUsuario)?>">
        <div class="grupo-form">
                <label for="nombre">Nombre de usuario</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="<?= htmlspecialchars($usuario['nombre_user'] ?? '') ?>"
                    required
                >
            </div>

            <div class="grupo-form">
                <label for="correo">Correo</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>"
                    required
                >
            </div>

            <div class="grupo-form">
                <label for="password">Nueva contraseña (opcional)</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Déjala en blanco para conservar la actual"
                >
            </div>

            <div class="acciones-form">
                <button type="submit" class="btn btn-exito">Actualizar</button>
                <a href="administracion.php" class="btn btn-secundario">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>