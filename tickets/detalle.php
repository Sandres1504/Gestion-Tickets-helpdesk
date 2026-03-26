<?php
require '../includes/auth.php';
require '../includes/conexion.php';

$id_ticket = $_GET['id'] ?? null;
if (!$id_ticket) { header("Location: ../index.php"); exit(); }

// 1. Obtener datos del Ticket
$stmt = $pdo->prepare("SELECT t.*, u.nombre FROM tickets t JOIN usuarios u ON t.usuario_id = u.id WHERE t.id = ?");
$stmt->execute([$id_ticket]);
$ticket = $stmt->fetch();

// Seguridad: Si no es admin y el ticket no es suyo, fuera.
if (!isAdmin() && $ticket['usuario_id'] != $_SESSION['user_id']) {
    die("No tienes permiso para ver este ticket.");
}

// 2. Procesar nuevo comentario
if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['mensaje'])) {
    $ins = $pdo->prepare("INSERT INTO comentarios (ticket_id, usuario_id, mensaje) VALUES (?, ?, ?)");
    $ins->execute([$id_ticket, $_SESSION['user_id'], $_POST['mensaje']]);
    header("Location: detalle.php?id=" . $id_ticket);
}

// 3. Obtener comentarios
$com = $pdo->prepare("SELECT c.*, u.nombre FROM comentarios c JOIN usuarios u ON c.usuario_id = u.id WHERE c.ticket_id = ? ORDER BY c.fecha ASC");
$com->execute([$id_ticket]);
$comentarios = $com->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Ticket #<?= $id_ticket ?></title>
</head>
<body class="bg-light">
    <?php include '../includes/header.php'; ?>
    <div class="container pb-5">
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between">
                <span>Ticket #<?= $ticket['id'] ?> - <?= htmlspecialchars($ticket['titulo']) ?></span>
                <span class="badge bg-info"><?= $ticket['estado'] ?></span>
            </div>
            <div class="card-body">
                <h6><strong>Descripción del Problema:</strong></h6>
                <p class="border p-3 bg-light rounded"><?= nl2br(htmlspecialchars($ticket['descripcion'])) ?></p>
                <small class="text-muted">Creado por: <?= $ticket['nombre'] ?> el <?= $ticket['fecha_creacion'] ?></small>
            </div>
        </div>

        <h5>Conversación / Seguimiento</h5>
        <div class="list-group mb-4 shadow-sm">
            <?php foreach($comentarios as $c): ?>
                <div class="list-group-item <?= $c['usuario_id'] == $_SESSION['user_id'] ? 'bg-white' : 'bg-light text-end' ?>">
                    <small class="fw-bold"><?= htmlspecialchars($c['nombre']) ?>:</small>
                    <p class="mb-1"><?= nl2br(htmlspecialchars($c['mensaje'])) ?></p>
                    <small class="text-muted" style="font-size: 0.75rem;"><?= $c['fecha'] ?></small>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST">
                    <textarea name="mensaje" class="form-control mb-2" placeholder="Escribe una respuesta..." required></textarea>
                    <button class="btn btn-primary">Enviar Respuesta</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>