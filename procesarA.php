<!DOCTYPE html>
<html>
<head>
    <title>Procesar POST</title>
</head>
<body>
    <h2>Datos Recibidos (POST)</h2>
    <?php
    if ($_POST) {
        echo "<p><strong>Nombre:</strong> " . $_POST['nombre'] . "</p>";
        echo "<p><strong>Apellido:</strong> " . $_POST['apellido'] . "</p>";
        echo "<p><strong>Edad:</strong> " . $_POST['edad'] . "</p>";
        echo "<p><strong>Dirección:</strong> " . $_POST['direccion'] . "</p>";
        echo "<p><strong>Teléfono:</strong> " . $_POST['telefono'] . "</p>";
        echo "<p><strong>Email:</strong> " . $_POST['email'] . "</p>";

        if(isset($_POST['genero'])) {
            echo "<p><strong>Género:</strong> " . $_POST['genero'] . "</p>";
        }

        if(isset($_POST['idiomas'])) {
            echo "<p><strong>Idiomas:</strong> " . implode(", ", $_POST['idiomas']) . "</p>";
            echo "<p><strong>Mensaje:</strong> Bienvenido en: ";
            foreach($_POST['idiomas'] as $idioma) {
                echo $idioma . " ";
            }
            echo "</p>";
        } else {
            echo "<p>No se seleccionaron idiomas.</p>";
        }
    }
    ?>
    <p><a href="formularioA.html">Volver</a></p>
</body>
</html>
