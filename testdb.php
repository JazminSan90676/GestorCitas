<?php
$mysqli = new mysqli("127.0.0.1", "root", "utma2025", "db_gestorcitasmedicas");

if ($mysqli->connect_errno) {
    echo "❌ Error: " . $mysqli->connect_error;
} else {
    echo "✅ Conexión exitosa a la base de datos.";
}

$mysqli->close();
