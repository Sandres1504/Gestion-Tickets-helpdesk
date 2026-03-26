<?php
require '../includes/auth.php';
require '../includes/conexion.php';

if (isAdmin() && isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    $stmt = $pdo->prepare("UPDATE tickets SET estado = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
}

header("Location: ../dashboard/admin.php");
exit();