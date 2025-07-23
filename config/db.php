<?php
// Configuración de la conexión a la base de datos MySQL
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'kiosko_barrio';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Error de conexión: ' . $conn->connect_error);
}
?>
