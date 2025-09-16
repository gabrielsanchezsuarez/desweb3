<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = htmlspecialchars($_POST["nombre"]);
    $correo = htmlspecialchars($_POST["correo"]);
    $mensaje = htmlspecialchars($_POST["mensaje"]);

    echo "<h1>Gracias Cunista!</h1>";
    echo "<p>Hemos recibido tu mensaje.</p>";
    echo "<p><b>Nombre:</b> $nombre</p>";
    echo "<p><b>Correo:</b> $correo</p>";
    echo "<p><b>Mensaje:</b> $mensaje</p>";
} else {
    echo "No se enviaron datos.";
}
?>
