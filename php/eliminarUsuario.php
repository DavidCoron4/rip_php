<?php
session_start();
$rol = strtolower(trim($_SESSION['rol'] ?? ''));
if (!isset($_SESSION['usuario']) || ($rol !== 'administrador' && $rol !== 'admin')) {
    header('Location: administracion.php');
    exit();
}

/** @var mysqli $db */
require 'conexion.php';

$idUsuario = (int)($_GET['id'] ?? 0);
if ($idUsuario <= 0) {
    header('Location: administracion.php');
    exit();
}

$stmt = $db->prepare('DELETE FROM usuarios WHERE idusuarios = ?');
$stmt->bind_param('i', $idUsuario);
$stmt->execute();


header('Location: administracion.php');
exit();