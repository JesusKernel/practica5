<!DOCTYPE html>
<html>
<head>
    <title>Procesar Archivo</title>
</head>
<body>
    <h2>Resultado de Subida</h2>
    <?php
    // Crear carpeta si no existe
    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    if ($_FILES["archivo"]["error"] == 0) {
        $nombre_archivo = $_FILES["archivo"]["name"];
        $ruta_temporal = $_FILES["archivo"]["tmp_name"];
        $ruta_destino = "uploads/" . $nombre_archivo;

        // Mover archivo
        if (move_uploaded_file($ruta_temporal, $ruta_destino)) {
            echo "<p>Archivo guardado correctamente</p>";
            echo "<p><strong>Contenido:</strong></p>";
            echo "<pre>" . file_get_contents($ruta_destino) . "</pre>";
        } else {
            echo "<p>Error al guardar archivo</p>";
        }
    } else {
        echo "<p>Error en la subida</p>";
    }
    ?>
    <p><a href="formularioB.html">Subir otro archivo</a></p>
</body>
</html>
