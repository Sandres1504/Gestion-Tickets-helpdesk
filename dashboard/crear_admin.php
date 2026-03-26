<?php
require '../includes/conexion.php';

$nombre = "Admin Sistemas";
$email = "admin@correo.com"; // Este será tu usuario
$pass = "admin123";         // Esta será tu contraseña
$password_segura = password_hash($pass, PASSWORD_BCRYPT);
$rol = 1; // 1 es para Administrador

try {
    $sql = "INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nombre, $email, $password_segura, $rol]);
    echo "¡Administrador creado con éxito!<br>";
    echo "Usuario: $email <br> Contraseña: $pass";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>