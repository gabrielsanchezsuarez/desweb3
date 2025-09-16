<?php
try {
    $db = new SQLite3(__DIR__ . '/Backend/data.db');
    echo "✅ Conexión exitosa a SQLite";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
