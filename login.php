<?php
session_start();
require 'includes/conexion.php';

$error = ""; // Variable para guardar el mensaje

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // 1. Buscamos al usuario
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 2. Verificamos si existe y si la clave coincide
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['rol_id'] = $user['rol_id'];
        $_SESSION['nombre'] = $user['nombre'];

        if ($user['rol_id'] == 1) {
            header("Location: dashboard/admin.php");
        } else {
            header("Location: dashboard/usuario.php");
        }
        exit();
    } else {
        // Aquí personalizamos el error
        $error = "El correo o la contraseña son incorrectos.";
    }
}
?>

<?php if ($error): ?>
    <div class="alert alert-danger text-center py-2" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> <?= $error ?>
    </div>
<?php endif; ?>