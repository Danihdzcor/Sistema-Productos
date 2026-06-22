<?php include("variables.php");?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Productos</title>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<header>
<h1>Sistema de Productos</h1>
</header>
<div id="contenedor">
    <div id="menu">
        <?php echo $menu; ?>
        <ul>
    </div>
    <div id="contenido">
        <h2>Tipo de Producto</h2>
        <a href="scripts/tipoProduNuevo.php"><button>Nuevo Tipo de Producto</button></a>
        <table border = "1">
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Actualizar</th>
            <th>Eliminar</th>
        </tr>
        <?php
        include("scripts/insprodu.php");
        include("tablas consul/tablaTP.php");
        ?>
    </table>
    </div>
</div>
<footer></footer>
</body>
</html>