<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

// Opcional: Función para verificar si es Admin
function isAdmin() {
    return $_SESSION['rol_id'] == 1;
}
?>