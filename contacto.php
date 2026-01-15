<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Contacto</title>
</head>
<body>

<h1>Formulario de Contacto</h1>

<form method="POST" action="contacto.php">
    <label>Nombre:</label><br>
    <input type="text" name="nombre"><br><br>

    <label>Correo electrónico:</label><br>
    <input type="email" name="correo"><br><br>

    <button type="submit">Enviar</button>
</form>

<hr>

<?php
// Uso del método POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    echo "<h2>Datos recibidos:</h2>";
    echo "<p><strong>Nombre:</strong> " . $_POST['nombre'] . "</p>";
    echo "<p><strong>Correo:</strong> " . $_POST['correo'] . "</p>";
}
?>

<br>
<a href="index.php">Volver al inicio</a>

</body>
</html>
