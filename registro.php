<?php
require 'includes/conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $rol = 2; // Por defecto todos son "Usuario". El Admin se cambia manual en la DB.

    try {
        $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nombre, $email, $password, $rol]);
        $mensaje = "Usuario registrado con éxito. <a href='index.php'>Inicia sesión aquí</a>";
    } catch (PDOException $e) {
        $mensaje = "Error: El correo ya existe.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Registro - HelpDesk</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mx-auto" style="max-width: 400px;">
            <div class="card-body">
                <h3 class="text-center">Crear Cuenta</h3>
                <?php if($mensaje) echo "<div class='alert alert-info'>$mensaje</div>"; ?>
                <form method="POST">
                    <input type="text" name="nombre" class="form-control mb-3" placeholder="Nombre completo" required>
                    <input type="email" name="email" class="form-control mb-3" placeholder="Correo electrónico" required>
                    <input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>
                    <button class="btn btn-primary w-100">Registrarme</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>