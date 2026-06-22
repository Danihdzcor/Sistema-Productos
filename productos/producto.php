<?php
include("variables.php");
?>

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
<h1>Productos</h1>
</header>

<div id="contenedor">

    <div id="menu">
        <?php echo $menu; ?>
    </div>

    <div id="contenido">
        <h2>Productos</h2>
        <a href="scripts/productoNuevo.php"><button>Nuevo Producto</button></a>
            <table border = "1">
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Actualizar</th>
            <th>Eliminar</th>
        </tr>
        <?php
        include("scripts/insprodu.php");
        include("tablas consul/tablaProdu.php");
        ?>
    </table>
    </div>

</div>



<footer></footer>

</body>
</html>