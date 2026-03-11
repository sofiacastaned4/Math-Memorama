<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Memorama</title>

<link rel="stylesheet" href="css/estilo.css">

</head>

<body>

<header>
    <h1>Math Memorama</h1>

    <div class="nombre-jugador">
        <label>Escribe tu nombre</label>
        <input type="text" id="jugadornombre">
    </div>
</header>

<main>

<div class="tablero" id="tablero"></div>

<div class="info">
    <span>Intentos: <span id="intentos">0</span></span>
    <span>Tiempo: <span id="tiempo">0</span></span>
</div>

<button id="reiniciar">Reiniciar</button>

</main>

<script src="js/main.js"></script>

<a href="resultados.php" class="boton-resultados">Resultados</a>

</body>
</html>