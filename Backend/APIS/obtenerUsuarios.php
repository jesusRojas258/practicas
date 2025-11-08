<?php
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 👇 Subes un nivel para acceder a conexionBD.php
include('../conexionBD.php');

// Asegúrate de usar la variable de conexión correcta
$sql = "SELECT * FROM alumno";
$resultado = $conn->query($sql);

$alumno = [];

while ($fila = $resultado->fetch_assoc()) {
    $alumno[] = $fila;
}

// Devuelve los datos en formato JSON
echo json_encode($alumno);
?>
