<?php
$servername = "db";       // nombre del servicio MySQL en docker-compose
$username = "root";       // usuario por defecto
$password = "rootpassword"; // contraseña definida en docker-compose

try {
    $conn = new PDO("mysql:host=$servername;dbname=testdb", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "<h1>Hola Mundo!</h1>";
    echo "Conectado a MySQL correctamente!";
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>