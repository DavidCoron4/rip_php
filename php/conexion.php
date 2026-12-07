<?php
$db = mysqli_connect('localhost','root','','rip_tienda');
if(!$db){
    die("Error de conexion:".mysqli_connect_error());
};
mysqli_set_charset($db, 'utf8mb4');
#echo"Conexion a la base de datos <strong>rip_tienda</strong>";
?>