<?php
include 'conexion.php';

$resultado = $conexion->query("SELECT * FROM resultados ORDER BY tiempo ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Resultados del Memorama</title>
  <style>
    body {
      background: #eefbe9;
      font-family: Arial, sans-serif;
    }

    .tabla-container {
      width: 80%;
      margin: 40px auto;
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 0 12px rgba(0, 0, 0, 0.1);
      border: 4px solid #5170ff
    }

    h2 {
      color: #5170ff;
      text-align: center;
      font-size: 35px;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
      font-size: 18px;
      table-layout: fixed;   /* ← Hace que todo quede derechito */
    }

    th {
      background: #f62188;
      color: white;
      padding: 15px;
      text-align: center;   /* ← Alinea al centro */
      font-size: 18px;
    }

    td {
      padding: 12px;
      border-bottom: 1px solid #ddd;
      text-align: center;   /* ← Alinea todos los datos */
      color: #333;
      word-wrap: break-word;
    }

    .volver {
      display: block;
      width: 200px;
      margin: 0 auto;
      padding: 12px;
      background: #f62188;
      color: white;
      text-align: center;
      border-radius: 10px;
      text-decoration: none;
      font-size: 18px;
      font-weight: bold;
    }

    .volver:hover {
      background: #43a047;
    }
  </style>
</head>
<body>

<div class="tabla-container">
  <h2>Tabla de Resultados</h2>

  <table>
    <thead>
      <tr>
        <th>Jugador</th>
        <th>Intentos</th>
        <th>Tiempo</th>
        <th>Fecha</th>
      </tr>
    </thead>

    <tbody>
    <?php while($fila = $resultado->fetch_assoc()): ?>
      <tr>
        <td><?= $fila['jugador'] ?></td>
        <td><?= $fila['intentos'] ?> intentos</td>
        <td><?= $fila['tiempo'] ?> segundos</td>
        <td><?= $fila['fecha'] ?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>

  <a class="volver" href="index.php">Volver al juego</a>
</div>

</body>
</html>

<?php
$conexion->close();
?>