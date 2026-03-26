<?php
require '../includes/auth.php'; // Protege la ruta
require '../includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $prioridad = $_POST['prioridad'];
    $usuario_id = $_SESSION['user_id'];

    $sql = "INSERT INTO tickets (titulo, descripcion, prioridad, usuario_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$titulo, $descripcion, $prioridad, $usuario_id])) {
        header("Location: ../dashboard/usuario.php?res=ok");
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Nuevo Ticket</title>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">Abrir Nuevo Ticket de Soporte</div>
                    <div class="card-body">
                        <form method="POST">
                            <label>Asunto / Problema:</label>
                            <input type="text" name="titulo" class="form-control mb-3" placeholder="Ej: No funciona la impresora" required>
                            
                            <label>Prioridad:</label>
                            <select name="prioridad" class="form-select mb-3">
                                <option value="Baja">Baja</option>
                                <option value="Media" selected>Media</option>
                                <option value="Alta">Alta</option>
                            </select>

                            <label>Descripción detallada:</label>
                            <textarea name="descripcion" class="form-control mb-3" rows="4" required></textarea>

                            <button class="btn btn-success w-100">Enviar Ticket</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>