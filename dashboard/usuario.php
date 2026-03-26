<?php
require '../includes/auth.php';
require '../includes/conexion.php';

// Solo traemos los tickets que pertenecen al usuario logueado
$stmt = $pdo->prepare("SELECT * FROM tickets WHERE usuario_id = ? ORDER BY fecha_creacion DESC");
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Mis Tickets</title>
</head>
<body class="bg-light">
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2 class="mb-4">Mis Solicitudes de Soporte</h2>
        
        <table class="table table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Asunto</th>
                    <th>Prioridad</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($tickets as $t): ?>
                <tr>
                    <td>#<?= $t['id'] ?></td>
                    <td><?= htmlspecialchars($t['titulo']) ?></td>
                    <td>
                        <span class="badge <?= $t['prioridad'] == 'Alta' ? 'bg-danger' : ($t['prioridad'] == 'Media' ? 'bg-warning text-dark' : 'bg-info') ?>">
                            <?= $t['prioridad'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill <?= $t['estado'] == 'Abierto' ? 'bg-secondary' : 'bg-primary' ?>">
                            <?= $t['estado'] ?>
                        </span>
                    </td>
                    <td><?= date('d/m/Y', strtotime($t['fecha_creacion'])) ?></td>
                    <td>
                        <a href="../tickets/detalle.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-outline-primary">Ver</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>