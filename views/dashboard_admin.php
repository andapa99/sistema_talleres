<?php
include('../config/db.php');
include('../includes/auth.php');
requireRol('ADMINISTRADOR');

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

// KPIs rápidos (puedes mejorar usando funciones si lo deseas)
$totalTalleres = $pdo->query("SELECT COUNT(*) FROM tb_taller")->fetchColumn();
$totalProfesores = $pdo->query("SELECT COUNT(*) FROM tb_profesor WHERE estadoProf=1")->fetchColumn();

$data = DashboardController::obtenerResumen();
$talleres = array_column($data['inscritos'], 'taller');
$inscritos = array_column($data['inscritos'], 'total_inscritos');
$meses = array_column($data['pagos'], 'mes');
$montos = array_column($data['pagos'], 'total_pagado');

// PAGOS VENCIDOS: Última pensión por inscripción
$sqlPagosVencidos = "
SELECT
    e.nombre AS estudiante,
    t.nombre AS taller,
    i.idInscripcion,
    i.fechaInscripcion,
    b.turno,
    (
      SELECT MAX(p.fechaPago)
      FROM tb_pago p
      WHERE p.inscripcionID = i.idInscripcion
        AND p.conceptoPago = 'PENSION'
    ) AS ultimaPensionPagada
FROM tb_inscripcion i
INNER JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
INNER JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
INNER JOIN tb_taller t ON b.tallerID = t.idTaller
ORDER BY ultimaPensionPagada ASC
";
$pagosVencidos = $pdo->query($sqlPagosVencidos)->fetchAll(PDO::FETCH_ASSOC);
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
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2 align-items-center">
            <div class="col-sm-8">
              <h1 class="m-0 font-weight-bold text-primary">Panel de Administración</h1>
            </div>
            <div class="col-sm-4 text-right">
              <ol class="breadcrumb float-sm-right mb-0">
                <li class="breadcrumb-item"><a href="#">Inicio</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <!-- KPIs -->
      <div class="content">
        <div class="container-fluid">
          <div class="row mb-4">
            <div class="col-lg-3 col-6">
              <div class="small-box bg-gradient-info shadow">
                <div class="inner">
                  <h3><?= array_sum($inscritos) ?></h3>
                  <p>Total Estudiantes</p>
                </div>
                <div class="icon"><i class="fas fa-user-graduate"></i></div>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-gradient-success shadow">
                <div class="inner">
                  <h3><?= number_format(array_sum($montos), 2) ?> <sup style="font-size:20px">S/</sup></h3>
                  <p>Total Pagado del mes de <?= $fechaMesName; ?></p>
                </div>
                <div class="icon"><i class="fas fa-coins"></i></div>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="small-box bg-gradient-primary shadow">
                <div class="inner">
                  <h3><?= $totalTalleres ?></h3>
                  <p>Talleres Activos</p>
                </div>
                <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
              </div>
            </div>

            <div class="col-lg-3 col-6">
              <div class="small-box bg-gradient-warning shadow">
                <div class="inner">
                  <h3><?= $totalProfesores ?></h3>
                  <p>Profesores</p>
                </div>
                <div class="icon"><i class="fas fa-user-tie"></i></div>
              </div>
            </div>
          </div>

          <!-- Gráficas principales -->
          <div class="row mb-4">
            <div class="col-md-7">
              <div class="card shadow">
                <div class="card-header border-0">
                  <h5 class="card-title mb-0"><i class="fas fa-chart-line"></i> Ingresos por Mes</h5>
                </div>
                <div class="card-body pb-0">
                  <canvas id="pagos-chart" height="180"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-5">
              <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                  <h5 class="card-title mb-0"><i class="fas fa-users"></i> Inscritos por Taller</h5>
                  <select id="filtroAnioInscritos" class="form-control form-control-sm w-auto">
                    <?php
                    $fechaAnio = date('Y');
                    for ($a = $fechaAnio; $a >= $fechaAnio - 5; $a--) {
                      echo "<option value=\"$a\">$a</option>";
                    }
                    ?>
                  </select>
                </div>
                <div class="card-body pb-0">
                  <canvas id="sales-chart" height="180"></canvas>
                </div>
              </div>
            </div>
          </div>
          <div class="row mb-4">
            <!-- Tabla izquierda -->
            <div class="col-md-6">
              <div class="card shadow">
                <div class="card-header">
                  <h5 class="card-title mb-0"><i class="fas fa-exclamation-triangle text-danger"></i> Pensiones vencidas
                    o por vencer</h5>
                </div>
                <div class="card-body">
                  <!-- Aquí tu tabla o contenido -->
                  <table id="PensionVencer" class="table table-sm table-bordered mb-0">
                      <thead class="table-light">
                        <tr>
                          <th>Estudiante</th>
                          <th>Taller</th>
                          <th>Última pensión pagada</th>
                          <th>Estado</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $hoy = date('Y-m-d');
                        foreach ($pagosVencidos as $row) {
                          // Ejemplo: alerta si la última pensión fue hace más de 35 días o es null
                          $color = (empty($row['ultimaPensionPagada']) || (strtotime($row['ultimaPensionPagada']) < strtotime('-35 days'))) ? 'danger' : 'success';
                          $estado = (empty($row['ultimaPensionPagada']) || (strtotime($row['ultimaPensionPagada']) < strtotime('-35 days'))) ? 'VENCIDA' : 'AL DÍA';
                          echo "<tr>
                  <td>" . htmlspecialchars($row['estudiante']) . "</td>
                  <td>" . htmlspecialchars($row['taller']) . "</td>
                  <td>" . ($row['ultimaPensionPagada'] ? $row['ultimaPensionPagada'] : "<span class='text-danger'>Nunca</span>") . "</td>
                  <td><span class='badge bg-$color'>$estado</span></td>
                </tr>";
                        }
                        ?>
                      </tbody>
                    </table>
                </div>
              </div>
            </div>
            <!-- Tabla derecha -->
            <div class="col-md-6">
              <div class="card shadow">
                <div class="card-header">
                  <h5 class="card-title mb-0"><i class="fas fa-clock"></i> Horarios y Tarifas Activas por Taller</h5>
                </div>
                <div class="card-body">
                  <!-- Aquí tu tabla o contenido -->
                  <?php if (empty($infoTarifas)): ?>
                    <div class="alert alert-warning mb-0">Actualmente no hay tarifas activas registradas para ningún
                      taller.</div>
                  <?php else: ?>
                    <table id="example1" class="table table-striped table-bordered table-sm mb-0">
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
            </div>
          </div>


        </div><!-- /.container -->
      </div><!-- /.content -->
    </div><!-- /.content-wrapper -->
  </div><!-- /.wrapper -->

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
  <script>
    $(function () {
      $("#example1").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ talleres",
          "infoEmpty": "Mostrando 0 a 0 de 0 talleres",
          "infoFiltered": "(filtrado de _MAX_ total talleres)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ talleres",
          "loadingRecords": "Cargando...",
          "processing": "Procesando...",
          "search": "Buscar:",
          "zeroRecords": "No se encontraron resultados",
          "paginate": {
            "first": "Primero",
            "last": "Ultimo",
            "next": "Siguiente",
            "previous": "Anterior"
          }
        },
        "responsive": true, "lengthChange": true, "autoWidth": false,
        "buttons": [{
          extend: 'collection',
          text: 'Reportes',
          orientation: 'landscape',
          buttons: [
            {
              extend: 'copy',
              text: 'Copiar',

            }, {
              extend: 'pdf',
            }, {
              extend: 'csv',
            }, {
              extend: 'excel',
            }, {
              text: '<i class="bi bi-printer"></i> Imprimir',
              extend: 'print',
              exportOptions: {
                columns: ':visible:not(:last-child)'
              }
            }]
        },
        {
          extend: 'colvis',
          text: 'Visor de Columnas',
          collectionLayout: 'fixed three-column',
        }],
      })
    });
  </script>
  <script>
    $(function () {
      $("#PensionVencer").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ talleres",
          "infoEmpty": "Mostrando 0 a 0 de 0 talleres",
          "infoFiltered": "(filtrado de _MAX_ total talleres)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ talleres",
          "loadingRecords": "Cargando...",
          "processing": "Procesando...",
          "search": "Buscar:",
          "zeroRecords": "No se encontraron resultados",
          "paginate": {
            "first": "Primero",
            "last": "Ultimo",
            "next": "Siguiente",
            "previous": "Anterior"
          }
        },
        "responsive": true, "lengthChange": true, "autoWidth": false,
        "buttons": [{
          extend: 'collection',
          text: 'Reportes',
          orientation: 'landscape',
          buttons: [
            {
              extend: 'copy',
              text: 'Copiar',

            }, {
              extend: 'pdf',
            }, {
              extend: 'csv',
            }, {
              extend: 'excel',
            }, {
              text: '<i class="bi bi-printer"></i> Imprimir',
              extend: 'print',
              exportOptions: {
                columns: ':visible:not(:last-child)'
              }
            }]
        },
        {
          extend: 'colvis',
          text: 'Visor de Columnas',
          collectionLayout: 'fixed three-column',
        }],
      })
    });
  </script>
  <?php include('../includes/mensajes.php'); ?>
  <script src="<?= APP_URL ?>/public/dist/js/pages/dashboard3.js"></script>
</body>

</html>