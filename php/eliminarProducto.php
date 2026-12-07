<?php
session_start();
$rol = strtolower(trim($_SESSION['rol'] ?? ''));
if (!isset($_SESSION['usuario']) || ($rol !== 'administrador' && $rol !== 'admin')) {
    header('Location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';

$idProducto = (int)($_GET['id'] ?? 0);
if ($idProducto <= 0) {
    header('Location: administracion.php');
    exit();
}

$stmtImg = $db->prepare('SELECT imagen FROM productos WHERE idproductos = ?');
$stmtImg->bind_param('i', $idProducto);
$stmtImg->execute();
$producto = $stmtImg->get_result()->fetch_assoc();

$stmt = $db->prepare('DELETE FROM productos WHERE idproductos = ?');
$stmt->bind_param('i', $idProducto);
$stmt->execute();

if (!empty($producto['imagen'])) {
    $rutaImagen = '../imagenes/' . basename($producto['imagen']);
    if (is_file($rutaImagen)) {
        unlink($rutaImagen);
    }
}

header('Location: administracion.php');
exit();