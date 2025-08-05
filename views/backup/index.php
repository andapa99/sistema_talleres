<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <?php include('../../includes/head.php'); ?>
</head>
<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../includes/navbar.php'); ?>
    <div class="content-wrapper">
      <div class="container mt-5">
        <h2>Crear Backup de la Base de Datos</h2>
        <p>Haz clic en el botón para descargar un respaldo de tu base de datos.</p>
        <form action="descargar.php" method="post">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-database"></i> Generar Backup Ahora
          </button>
        </form>
      </div>
    </div>
    <?php include('../../includes/footer.php'); ?>
  </div>
</body>
</html>
