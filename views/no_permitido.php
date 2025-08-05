<?php
session_start();
define('APP_URL', '../'); // Ajusta si tu ruta base es diferente
define('APP_NAME', 'SISTEMA ESCOLAR');
?>
<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Acceso no permitido | <?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= APP_URL ?>public/css/bootstrap.min.css">
  <style>
    body {
      background: #f4f7fb;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Segoe UI', Arial, sans-serif;
    }

    .card-error {
      max-width: 400px;
      border-radius: 14px;
      box-shadow: 0 8px 32px 0 rgba(26, 35, 126, 0.08);
      border: 1.5px solid #1A237E;
      background: #fff;
      padding: 30px 28px 24px 28px;
      text-align: center;
      margin-top: 20px;
    }

    .logo-stecim {
      width: 85px;
      margin-bottom: 10px;
    }

    .fa-ban {
      color: #d32f2f;
      font-size: 50px;
      margin-bottom: 16px;
    }

    .brand {
      font-size: 19px;
      color: #1A237E;
      letter-spacing: 1px;
      font-weight: bold;
      margin-bottom: 9px;
    }

    .denegado {
      color: #d32f2f;
      font-weight: bold;
      font-size: 1.2em;
      margin-bottom: 4px;
    }

    .msg {
      font-size: 15px;
      color: #111a31;
      margin-bottom: 16px;
    }

    .btn-primary {
      background: linear-gradient(90deg, #536dfe, #1a237e);
      color: #fff !important;
      border: none;
      border-radius: 7px;
      font-weight: bold;
      padding: 10px 30px;
      font-size: 1rem;
      margin-top: 10px;
      box-shadow: 0 2px 12px 0 rgba(26, 35, 126, 0.10);
      transition: background .2s, box-shadow .2s;
      letter-spacing: 1px;
      text-shadow: 0 1px 2px #101e4c30;
    }

    .btn-primary:hover {
      background: linear-gradient(90deg, #1a237e, #3949ab);
      color: #fff;
      box-shadow: 0 4px 18px 0 rgba(26, 35, 126, 0.13);
      text-decoration: none;
    }
  </style>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>

<body>
  <div class="card-error">
    <img src="<?= APP_URL ?>public/img/STECIM.png" alt="Logo STECIM" class="logo-stecim">
    <div class="brand"><?= APP_NAME ?></div>
    <i class="fa fa-ban"></i>
    <div class="denegado">Acceso denegado</div>
    <div class="msg">
      No tienes permisos para acceder a esta página.<br>
      Si crees que es un error, contacta al administrador del sistema.
    </div>
    <a href="<?= APP_URL ?>views/inscripcion" class="btn btn-primary">Ir al inicio</a>
  </div>
</body>

</html>