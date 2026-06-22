<?php
//rutas para menú
$principal = "index.php";
$producto  = "producto.php";
$marca = "Marca.php";
$tipoProdu = "tipoProducto.php";
//rutas para formulario dentro de scripts
$ruprincipal = "../index.php";
$ruproducto  = "../producto.php";
$rumarca = "../Marca.php";
$rutipoProdu = "../tipoProducto.php";
//boton de regreso
$botonBack = '<html>
<head></head>
<body><a href="'.$ruproducto.'"><button type="button">REGRESAR</button></a></body>
</html>';
$botonBackM = '<html>
<head></head>
<body><a href="'.$rumarca.'"><button type="button">REGRESAR</button></a></body>
</html>';
$botonBackTP = '<html>
<head></head>
<body><a href="'.$rutipoProdu.'"><button type="button">REGRESAR</button></a></body>
</html>';
//mensaje de error al insertar datos
$correct = "YIYI PAPA";
$incorrect = "EFE EFE PAPA";
//rutas de form
$insProdu = "insprodu.php";
$insMarca = "insMarca.php";
$insTipoProdu = "insTipoProdu.php";
//menú
$menu = ' <ul>
        <a href="'.$principal.'"><li>Principal</li></a>
        <a href="'.$producto.'"><li>Producto</li></a> 
        <a href="'.$marca.'"><li>Marca</li></a>
        <a href="'.$tipoProdu.'"><li>Tipo de Producto</li></a>
        </ul>';
//encuesta para nuevo producto
$encuestaProdu = "
<form action='$insProdu' method='get'>
    <h2>Nuevo producto</h2>
    <input type='text' name='producto'>
    <button type='submit'>Aceptar</button>
    <a href='$ruproducto'><button type='button'>Cancelar</button></a>
</form>
";
//encuesta para Marca
$encuestaMarca = "
<form action='$insMarca' method='get'>
    <h2>Nueva Marca</h2>
    <input type='text' name='marca'>
    <button type='submit'>Aceptar</button>
    <a href='$rumarca'><button type='button'>Cancelar</button></a>
</form>";
//encuesta para tipo de producto
$encuestaTipoProdu = "
<form action='$insTipoProdu' method='get'>
    <h2>Nueva Tipo de Producto</h2>
    <input type='text' name='tipoProdu'>
    <button type='submit'>Aceptar</button>
    <a href='$rutipoProdu'><button type='button'>Cancelar</button></a>
</form>";

//contador
$contador = 1;
?>