<?php
if (!isset($_SESSION))
  session_start();
?>

<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
  <div class="container-fluid">
    <a href="#" class="navbar-brand">
      <img src="<?= APP_URL ?>/public/img/STECIM.png" alt="Logo" class="brand-image img-circle elevation-3"
        style="opacity: .8">
      <span class="brand-text font-weight-light"><?= APP_NAME ?></span>
    </a>

    <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse"
      aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse order-3" id="navbarCollapse">
      <!-- Enlaces principales -->
      <ul class="navbar-nav">
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'ADMINISTRADOR'): ?>
          <!-- Menú para ADMINISTRADOR -->
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/dashboard_admin.php">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/inscripcion">Inscripciones</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/estudiantes/crear.php">Matrícula</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/estudiantes/">Estudiantes</a>
          </li>
          <li class="nav-item dropdown">
            <a id="dropdownTalleres" href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Talleres
            </a>
            <ul class="dropdown-menu border-0 shadow" aria-labelledby="dropdownTalleres">
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/talleres/profesor">Profesor</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/talleres/">📋 Talleres</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/talleres/horarios">Horarios</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/talleres/tarifas">Tarifa</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown">
            <a id="dropdownPagos" href="#" class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"
              aria-expanded="false">
              Pagos
            </a>
            <ul class="dropdown-menu border-0 shadow" aria-labelledby="dropdownPagos">
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/pagos/">Ver Pagos</a></li>
              <li><a class="dropdown-item" href="<?= APP_URL ?>/views/pagos/recibos.php">Recibos</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/usuarios/">Usuarios</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/reportes/">Reportes</a>
          </li>
        <?php elseif (isset($_SESSION['rol']) && $_SESSION['rol'] === 'SECRETARIO'): ?>
          <!-- Menú para SECRETARIO -->
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/dashboard_secretario.php">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/estudiantes/crear.php">REGISTRAR MATRICULA</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= APP_URL ?>/views/inscripcion/">Inscripción</a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

    <!-- Usuario y logout -->
    <?php if (isset($_SESSION['rol'])): ?>
      <ul class="order-1 order-md-3 navbar-nav ml-auto">
        <li class="nav-item dropdown">
          <a class="nav-link" data-toggle="dropdown" href="#">
            <i class="fas fa-user-circle"></i> <small class="text-muted"><?= $_SESSION['rol'] ?></small>
          </a>
          <div class="dropdown-menu dropdown-menu-md dropdown-menu-right">
            <span class="dropdown-item dropdown-header">
              <i class="fas fa-user-circle"></i> <?= $_SESSION['nombre'] ?><br>
            </span>
            <div class="dropdown-divider"></div>
            <!-- SOLO ADMINISTRADOR puede ver esto -->
            <?php if ($_SESSION['rol'] === 'ADMINISTRADOR'): ?>
              <a href="<?= APP_URL ?>/views/backup/" class="dropdown-item text-info">
                <i class="fas fa-database mr-2"></i> Crear Backup
              </a>
              <div class="dropdown-divider"></div>
            <?php endif; ?>
            <a href="<?= APP_URL ?>/login/logout.php" class="dropdown-item text-danger">
              <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
            </a>
          </div>
        </li>
      </ul>
    <?php endif; ?>

  </div>
</nav>