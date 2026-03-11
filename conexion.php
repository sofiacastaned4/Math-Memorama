<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "memorama_db";
$port = 3306; // Puerto por defecto de MySQL

$conexion = new mysqli($servername, $username, $password, $database, $port);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

echo "Conexión exitosa";
?>
