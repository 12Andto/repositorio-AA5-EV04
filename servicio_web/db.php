<?php
header("Content-Type: application/json");
// Configuración de conexión a la base de datos
$host = "localhost";
$user = "root";  
$pass = "";    
$db   = "servicio_web";
 
$conn = new mysqli($host, $user, $pass, $db);
 
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Error en la conexión: " . $conn->connect_error]));
}
?>
