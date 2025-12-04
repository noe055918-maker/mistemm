<?php
// crear_juego.php - Agregar un nuevo videojuego
require "conexion.php";

$mensaje = "";

// Si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titulo = $_POST["titulo"];
    $precio = $_POST["precio"];
    $genero = $_POST["genero"];

    // Manejo de imagen
    $imagen = "";
    if (!empty($_FILES["imagen"]["name"])) {
        $imagen = basename($_FILES["imagen"]["name"]);
        $ruta = "imagenes/" . $imagen;
        move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta);
    }

    // Insertar en la BD
    $sql = "INSERT INTO videojuegos (titulo, precio, genero, imagen) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sdss", $titulo, $precio, $genero, $imagen);

    if ($stmt->execute()) {
        $mensaje = "🎉 Juego agregado correctamente.";
    } else {
        $mensaje = "❌ Error al agregar el juego.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar nuevo juego</title>
    <style>
        body {
            background-color: #10151c;
            color: white;
            font-family: Arial;
        }
        .contenedor {
            width: 50%;
            margin: 40px auto;
            background-color: #1b2838;
            padding: 20px;
            border-radius: 8px;
        }
        input, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
        }
        .btn {
            padding: 12px 20px;
            background-color: #2a475e;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 6px;
        }
        .btn:hover {
            background-color: #3c6c8c;
        }
        .mensaje {
            background-color: #0f202d;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="contenedor">
    <h2>Agregar Nuevo Videojuego</h2>

    <a href="index.php" class="btn">⟵ Regresar</a>
    <br><br>

    <?php if ($mensaje != "") { ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Título del juego:</label>
        <input type="text" name="titulo" required>

        <label>Precio:</label>
        <input type="number" step="0.01" name="precio" required>

        <label>Género:</label>
        <select name="genero" required>
            <option value="">Selecciona un género</option>
            <option>Acción</option>
            <option>Aventura</option>
            <option>RPG</option>
            <option>Disparos</option>
            <option>Estrategia</option>
            <option>Simulación</option>
            <option>Deportes</option>
        </select>

        <label>Imagen del juego:</label>
        <input type="file" name="imagen" accept="image/*">

        <button class="btn" type="submit">Guardar Juego</button>
    </form>
</div>

</body>
</html>
