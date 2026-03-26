<?php
require '../includes/auth.php';
require '../includes/conexion.php';

// Seguridad: Si no es admin (rol 1), lo sacamos
if (!isAdmin()) {
    header("Location: usuario.php");
    exit();
}

// Consulta profesional: Traemos el ticket + el nombre del usuario que lo creó
$sql = "SELECT t.*, u.nombre as cliente 
        FROM tickets t 
        JOIN usuarios u ON t.usuario_id = u.id 
        ORDER BY t.fecha_creacion DESC";
$stmt = $pdo->query($sql);
$tickets = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Panel Admin - HelpDesk</title>
</head>
<body class="bg-light">
    <?php include '../includes/header.php'; ?>
    <div class="container">
        <h2 class="mb-4">Panel de Gestión de Soporte (Admin)</h2>
        
        <div class="table-responsive bg-white p-3 shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Cliente</th>
                        <th>Asunto</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($tickets as $t): ?>
                    <tr>
                        <td>#<?= $t['id'] ?></td>
                        <td><strong><?= htmlspecialchars($t['cliente']) ?></strong></td>
                        <td><?= htmlspecialchars($t['titulo']) ?></td>
                        <td>
                            <span class="badge <?= $t['prioridad'] == 'Alta' ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                <?= $t['prioridad'] ?>
                            </span>
                        </td>
                        <td>
                            <select class="form-select form-select-sm status-select" 
                                    onchange="updateStatus(<?= $t['id'] ?>, this.value)">
                                <option value="Abierto" <?= $t['estado'] == 'Abierto' ? 'selected' : '' ?>>Abierto</option>
                                <option value="En Proceso" <?= $t['estado'] == 'En Proceso' ? 'selected' : '' ?>>En Proceso</option>
                                <option value="Resuelto" <?= $t['estado'] == 'Resuelto' ? 'selected' : '' ?>>Resuelto</option>
                                <option value="Cerrado" <?= $t['estado'] == 'Cerrado' ? 'selected' : '' ?>>Cerrado</option>
                            </select>
                        </td>
                        <td>
                            <a href="../tickets/detalle.php?id=<?= $t['id'] ?>" class="btn btn-primary btn-sm">Gestionar</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function updateStatus(id, status) {
        // Aquí podrías usar una petición Fetch (JS) para actualizar sin recargar, 
        // pero para empezar, podrías redirigir a un script de actualización rápida.
        window.location.href = `../tickets/actualizar_estado.php?id=${id}&status=${status}`;
    }

    <div class="row mt-4 mb-4">
    <div class="col-md-4">
        <div class="card bg-danger text-white shadow-sm">
            <div class="card-body">
                <h6>Tickets Abiertos</h6>
                <h3>5</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark shadow-sm">
            <div class="card-body">
                <h6>En Proceso</h6>
                <h3>3</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm">
            <div class="card-body">
                <h6>Resueltos</h6>
                <h3>12</h3>
            </div>
        </div>
    </div>
</div>
    </script>
</body>
</html>