<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "sistema_asistencia"; // nombre de tu base de datos

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die(json_encode(["error" => "Error al conectar: " . $conn->connect_error]));
}
?>
