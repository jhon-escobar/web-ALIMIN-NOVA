<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "aluminnova_db"; // ¡VERIFICA ESTE NOMBRE!

// Crear conexión
$conexion = new mysqli($servername, $username, $password, $dbname);

// Manejo de Errores: Detener y reportar si falla la conexión
if ($conexion->connect_error) {
    // Es mejor registrar el error en lugar de exponerlo en producción
    error_log("Fallo al conectar con MySQL: " . $conexion->connect_error);
    die("Error de conexión a la base de datos. Inténtalo más tarde.");
}

// Establecer Charset
$conexion->set_charset("utf8");
// La conexión está disponible a través de la variable $conexion
?>