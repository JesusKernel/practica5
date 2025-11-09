<!DOCTYPE html>
<html>
<head>
    <title>Procesar GET</title>
</head>
<body>
    <h2>Datos Recibidos (GET)</h2>
    <?php
    if ($_GET) {
        echo "<p><strong>Nombre:</strong> " . $_GET['nombre'] . "</p>";
        echo "<p><strong>Apellido:</strong> " . $_GET['apellido'] . "</p>";
        echo "<p><strong>Edad:</strong> " . $_GET['edad'] . "</p>";

        echo "<h3>Diferencia POST vs GET:</h3>";
        echo "<p>Con GET los datos se ven en la URL del navegador</p>";
        echo "<p>Con POST los datos NO son visibles</p>";
    }
    ?>
    <p><a href="formularioA-get.html">Volver</a></p>
</body>
</html>
