<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#"><i class="fas fa-headset me-2"></i>HelpDesk <span class="text-primary">PRO</span></a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <?php if(isset($_SESSION['user_id'])): ?>
            <li class="nav-item">
                <span class="nav-link text-info small">Conectado: <strong><?= $_SESSION['nombre'] ?></strong></span>
            </li>
            
            <?php if($_SESSION['rol_id'] == 1): ?>
                <li class="nav-item"><a class="nav-link" href="../dashboard/admin.php"><i class="fas fa-chart-line"></i> Dashboard</a></li>
            <?php else: ?>
                <li class="nav-item"><a class="nav-link" href="../dashboard/usuario.php"><i class="fas fa-ticket-alt"></i> Mis Tickets</a></li>
                <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-3" href="../tickets/crear.php"><i class="fas fa-plus"></i> Nuevo Ticket</a></li>
            <?php endif; ?>
            
            <li class="nav-item"><a class="nav-link text-danger ms-lg-3" href="../logout.php"><i class="fas fa-sign-out-alt"></i></a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>