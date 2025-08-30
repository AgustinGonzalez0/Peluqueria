<?php
// Mostrar errores de PHP en desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


// Zona horaria de Argentina
$timezone = 'America/Argentina/Buenos_Aires';
date_default_timezone_set($timezone);


$host = 'localhost';
$user = 'root'; // Cambiá por mi usuario de MySQL
$pass = ''; // Cambiá por mi contraseña de MySQL
$db = 'peluqueria';


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


try {
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset('utf8mb4');
} catch (Exception $e) {
die('Error de conexión a MySQL: ' . $e->getMessage());
}