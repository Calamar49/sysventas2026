<?php
$host = "192.168.56.105"; // IP de tu nodo MySQL
$user = "manuel";          // El usuario que creamos en el Nodo 2
$clave = "calamar123";     // La contraseña del usuario
$bd = "sistema";           // Nombre de la base de datos

$conexion = mysqli_connect($host, $user, $clave, $bd);

if (!$conexion) {
    echo "Error: No se pudo conectar a la base de datos remota.";
    exit();
}

mysqli_set_charset($conexion, "utf8");
?>