<?php
$host = "localhost";
$usuario = "root";
$password = "";
$base_de_datos = "hotel_db";

$conexion = new mysqli($host, $usuario, $password, $base_de_datos);

// Verificar la conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// Establecer el juego de caracteres a utf8mb4
$conexion->set_charset("utf8mb4");
?>