<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bienvenida</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <h1>Bienvenido, <?= htmlspecialchars($_SESSION["usuario"]) ?> </h1>
  <button onclick="location.href='logout.php'">Cerrar sesión</button>
    
</body>
</html> 