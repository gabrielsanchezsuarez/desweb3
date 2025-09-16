<?php
// Conectar a la base de datos dentro del proyecto
$db = new SQLite3('db/data.db');

// Consultar la tabla estudiantes
$result = $db->query('SELECT * FROM estudiantes');

echo "<h2>Tabla de Estudiantes</h2>";
echo "<table border='1'>
<tr><th>ID</th><th>Nombre</th><th>Edad</th><th>Carrera</th></tr>";

while ($row = $result->fetchArray()) {
    echo "<tr>
    <td>{$row['id']}</td>
    <td>{$row['nombre']}</td>
    <td>{$row['edad']}</td>
    <td>{$row['carrera']}</td>
    </tr>";
}

echo "</table>";
?>
