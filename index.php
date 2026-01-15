<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Página Principal</title>
</head>
<body>

<h1>Sitio Web Educativo</h1>

<!-- Menú de navegación -->
<nav>
    <a href="index.php?seccion=Inicio">Inicio</a> |
    <a href="index.php?seccion=Unidades">Unidades</a> |
    <a href="index.php?seccion=Contacto">Contacto</a>
</nav>

<hr>

<?php
// Uso del método GET
if (isset($_GET['seccion'])) {
    echo "<h2>Sección seleccionada:</h2>";
    echo "<p>" . $_GET['seccion'] . "</p>";
}
?>

<hr>

<a href="contacto.php">Ir al formulario de contacto</a>

</body>
</html>
