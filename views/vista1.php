<?php
include('../includes/auth.php');
require_once('../controllers/dashboard/dashboardController.php');
$infoTarifas = $pdo->query("SELECT 
    t.nombre AS taller, 
    tf.fechaInicio, 
    tf.fechaTermino,
    tf.matricula, 
    tf.pension
  FROM tb_tarifa tf
  JOIN tb_bloque_horario bh ON tf.bloqueID = bh.idBloque
  JOIN tb_taller t ON bh.tallerID = t.idTaller
  WHERE CURDATE() BETWEEN tf.fechaInicio AND tf.fechaTermino
  ORDER BY t.nombre
")->fetchAll(PDO::FETCH_ASSOC);

// Obtener datos desde el controlador
$data = DashboardController::obtenerResumen();

// Separar para usar en las gráficas
$talleres = array_column($data['inscritos'], 'taller');
$inscritos = array_column($data['inscritos'], 'total_inscritos');
$meses = array_column($data['pagos'], 'mes');
$montos = array_column($data['pagos'], 'total_pagado');

?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../includes/head.php'); ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../includes/navbar.php'); ?>

    <div class="content-wrapper">
      <!-- Encabezado -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><small>Resumen general</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- Contenido -->
      <div class="content">
        <div class="container-fluid">
          <!-- Cajas resumen -->
          <div class="row">
            <div class="col-lg-3 col-6">
              <div class="card card-info shadow-sm">
                <div class="card-body d-flex align-items-center">
                  <div class="mr-3">
                    <i class="fas fa-user-plus fa-3x text-info"></i>
                  </div>
                  <div>
                    <h5 class="mb-1">Total Estudiantes</h5>
                    <h3 class="mb-0"><?= array_sum($inscritos) ?></h3>
                  </div>
                </div>
              </div>


            </div>
            <div class="col-lg-3 col-6">
              <div class="card card-success shadow-sm">
                <div class="card-body d-flex align-items-center">
                  <div class="mr-3">
                    <i class="fas fa-money-bill-wave fa-3x text-info"></i>
                  </div>
                  <div>
                    <h5 class="mb-1">Total Pagado</h5>
                    <h3><?= number_format(array_sum($montos), 2) ?> <sup style="font-size: 20px">S/</sup></h3>

                  </div>
                </div>
              </div>


            </div>

            <div class="col-lg-3 col-6">
              <div class="small-box ">
                <div class="inner">
                  <button type="button" class="btn btn-outline-primary mb-3" data-bs-toggle="modal"
                    data-bs-target="#modalTarifas">
                    <i class="fas fa-info-circle"></i> Ver Horarios y Tarifas Activas
                  </button>
                </div>
              </div>

            </div>


          </div>


          <!-- Gráficas -->
          <div class="row">
            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">
                  <h5 class="card-title m-0">Ingresos por Mes</h5>
                </div>
                <div class="card-body">
                  <canvas id="pagos-chart" height="200"></canvas>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="card">
                <div class="card-header">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title m-0">Inscritos por Taller</h5>
                    <select id="filtroAnioInscritos" class="form-control form-control-sm">
                      <?php
                      $fechaAnio = date('Y');
                      for ($a = $fechaAnio; $a >= $fechaAnio - 5; $a--) {
                        echo "<option value=\"$a\">$a</option>";
                      }
                      ?>
                    </select>


                  </div>


                </div>
                <div class="card-body">
                  <canvas id="sales-chart" height="200"></canvas>
                </div>
              </div>
            </div>




          </div>

        </div> <!-- /.container -->
      </div> <!-- /.content -->
    </div> <!-- /.content-wrapper -->
  </div> <!-- /.wrapper -->

  <!-- Enviar datos al frontend -->
  <script>
    window.inscritosPorTaller = {
      labels: <?= json_encode($talleres) ?>,
      data: <?= json_encode($inscritos, JSON_NUMERIC_CHECK) ?>
    };
    window.pagosPorMes = {
      labels: <?= json_encode($meses) ?>,
      data: <?= json_encode($montos, JSON_NUMERIC_CHECK) ?>
    };
  </script>

  <?php include('../includes/copy.php'); ?>
  <?php include('../includes/footer.php'); ?>
  <?php include('../includes/mensajes.php'); ?>
  <script src="<?= APP_URL ?>/public/dist/js/pages/dashboard3.js"></script>
</body>

</html>
<!-- Modal de Tarifas -->
<div class="modal fade" id="modalTarifas" tabindex="-1" aria-labelledby="modalTarifasLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTarifasLabel">🕒 Horarios y Tarifas Activas por Taller</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <?php if (empty($infoTarifas)): ?>
          <div class="alert alert-warning">Actualmente no hay tarifas activas registradas para ningún taller.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-bordered table-sm table-hover">
              <thead class="table-light">
                <tr>
                  <th>Taller</th>
                  <th>Vigencia</th>
                  <th>Matrícula (S/)</th>
                  <th>Pensión (S/)</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($infoTarifas as $tarifa): ?>
                  <tr>
                    <td><?= htmlspecialchars($tarifa['taller']) ?></td>
                    <td><?= $tarifa['fechaInicio'] ?> al <?= $tarifa['fechaTermino'] ?></td>
                    <td><?= number_format($tarifa['matricula'], 2) ?></td>
                    <td><?= number_format($tarifa['pension'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>