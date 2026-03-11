<?php
// Configuración de la base de datos
$host = "localhost";
$db   = "memorama_db";
$user = "root";      // Cambiar según tu usuario de MySQL
$pass = "";          // Cambiar según tu contraseña

// Crear conexión
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Configuración adicional
date_default_timezone_set("America/Mexico_City");
?>
