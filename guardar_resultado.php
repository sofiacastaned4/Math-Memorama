<?php

include 'conexion.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jugador = $conexion->real_escape_string($_POST['jugador']);
    $intentos = (int)$_POST['intentos'];
    $tiempo = (int)$_POST['tiempo'];
   

    $consulta = "INSERT INTO resultados (jugador, intentos, tiempo) VALUES ('$jugador', $intentos, $tiempo)";

    if ($conexion->query($consulta) === TRUE) {
        echo "Resultado guardado correctamente.";
    } else {
        echo "Error al guardar el resultado: " . $conexion->error;
    }
} else {
    echo "Metodo no permitido.";
}

$conexion->close();

header('Location: '.'resultados.php');
?>

