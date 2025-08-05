<?php
include('../config/db.php');
include('../includes/auth.php');
requireRol('SECRETARIO');

// Últimas inscripciones
$ultimas_inscripciones = $pdo->query("
  SELECT e.nombre, e.apellido, t.nombre AS taller, i.fechaInscripcion
  FROM tb_inscripcion i
  JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
  JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
  JOIN tb_taller t ON b.tallerID = t.idTaller
  ORDER BY i.fechaInscripcion DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Últimos pagos
$ultimos_pagos = $pdo->query("
  SELECT p.monto, p.conceptoPago, p.metodoPago, e.nombre, e.apellido, p.fechaPago
  FROM tb_pago p
  JOIN tb_inscripcion i ON p.inscripcionID = i.idInscripcion
  JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
  ORDER BY p.fechaPago DESC LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// KPIs
$inscripciones_hoy = $pdo->query("SELECT COUNT(*) FROM tb_inscripcion WHERE DATE(fechaInscripcion)=CURDATE()")->fetchColumn();
$pagos_hoy = $pdo->query("SELECT COUNT(*) FROM tb_pago WHERE DATE(fechaPago)=CURDATE()")->fetchColumn();
$pendientes = $pdo->query("SELECT COUNT(*) FROM tb_inscripcion WHERE estado='PENDIENTE'")->fetchColumn();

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

// Gráficos
$data = DashboardController::obtenerResumen();
$talleres = array_column($data['inscritos'], 'taller');
$inscritos = array_column($data['inscritos'], 'total_inscritos');
$meses = array_column($data['pagos'], 'mes');
$montos = array_column($data['pagos'], 'total_pagado');
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <?php include('../includes/head.php'); ?>
  <style>
    .info-box { display: flex; align-items: center; background: #fff; border-radius: 1rem; padding: .7rem; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,.05);}
    .info-box-icon { display: flex; align-items: center; justify-content: center; width: 55px; height: 55px; border-radius: .7rem; color: #fff; font-size: 2rem; margin-right: .9rem; }
    .bg-info { background: #17a2b8!important; }
    .bg-success { background: #28a745!important; }
    .bg-primary { background: #007bff!important; }
    .bg-warning { background: #ffc107!important; color:#fff!important; }
    .info-box-content { flex: 1; }
    .info-box-text { font-size: 1rem; font-weight: 600;}
    .info-box-number { font-size: 1.6rem; font-weight: 700;}
    .badge-yape { background:#8f44fd;color:white;padding:.35em .7em;font-size:.95em;}
    .badge-efectivo { background:#28a745;color:white;padding:.35em .7em;font-size:.95em;}
    .badge-transferencia { background:#007bff;color:white;padding:.35em .7em;font-size:.95em;}
  </style>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../includes/navbar.php'); ?>

    <div class="content-wrapper">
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

          <!-- Accesos rápidos -->
          <div class="mb-3">

            <button type="button" class="btn btn-outline-primary btn-lg" data-bs-toggle="modal" data-bs-target="#modalTarifas"><i class="fas fa-info-circle"></i> Ver Horarios y Tarifas Activas</button>
          </div>

          <!-- KPIs -->
          <div class="row mb-3">
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-user-graduate"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Total Estudiantes</span>
                  <span class="info-box-number"><?= array_sum($inscritos) ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Total Pagado</span>
                  <span class="info-box-number">S/ <?= number_format(array_sum($montos), 2) ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <div class="info-box">
                <span class="info-box-icon bg-primary"><i class="fas fa-calendar-check"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Inscripciones Hoy</span>
                  <span class="info-box-number"><?= $inscripciones_hoy ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <div class="info-box">
                <span class="info-box-icon bg-success"><i class="fas fa-cash-register"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Pagos Hoy</span>
                  <span class="info-box-number"><?= $pagos_hoy ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-2">
              <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-exclamation-circle"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Pendientes</span>
                  <span class="info-box-number"><?= $pendientes ?></span>
                </div>
              </div>
            </div>
          </div>

          <!-- GRÁFICAS -->
          <div class="row mb-4">
            <div class="col-md-6 mb-4">
              <div class="card shadow-sm">
                <div class="card-header fw-bold"><i class="fas fa-chart-bar"></i> Inscritos por Taller</div>
                <div class="card-body">
                  <canvas id="chartInscritosTaller"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <div class="card shadow-sm">
                <div class="card-header fw-bold"><i class="fas fa-chart-line"></i> Pagos por Mes</div>
                <div class="card-body">
                  <canvas id="chartPagosMes"></canvas>
                </div>
              </div>
            </div>
          </div>

          <!-- Tablas últimas inscripciones y pagos -->
          <div class="row">
            <div class="col-md-6 mb-4">
              <div class="card shadow-sm">
                <div class="card-header">📋 Últimas Inscripciones</div>
                <table id="pagos" class="table table-sm mb-0">
                  <thead>
                    <tr>
                      <th>Estudiante</th>
                      <th>Taller</th>
                      <th>Fecha</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach($ultimas_inscripciones as $row): ?>
                    <tr>
                      <td><?= htmlspecialchars($row['nombre'].' '.$row['apellido']) ?></td>
                      <td><?= htmlspecialchars($row['taller']) ?></td>
                      <td><?= date('d/m/Y', strtotime($row['fechaInscripcion'])) ?></td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="col-md-6 mb-4">
              <div class="card shadow-sm">
                <div class="card-header">💰 Últimos Pagos</div>
                <table id="inscripcion" class="table table-sm mb-0">
                  <thead>
                    <tr>
                      <th>Estudiante</th>
                      <th>Concepto</th>
                      <th>Monto</th>
                      <th>Método</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach($ultimos_pagos as $row): ?>
                    <tr>
                      <td><?= htmlspecialchars($row['nombre'].' '.$row['apellido']) ?></td>
                      <td><?= htmlspecialchars($row['conceptoPago']) ?></td>
                      <td>S/ <?= number_format($row['monto'],2) ?></td>
                      <td>
                        <?php
                          $metodo = strtoupper(trim($row['metodoPago']));
                          if ($metodo === 'YAPE') {
                            echo '<span class="badge badge-yape">YAPE</span>';
                          } elseif ($metodo === 'EFECTIVO') {
                            echo '<span class="badge badge-efectivo">EFECTIVO</span>';
                          } elseif ($metodo === 'TRANSFERENCIA') {
                            echo '<span class="badge badge-transferencia">TRANSFERENCIA</span>';
                          } else {
                            echo '<span class="badge bg-secondary">'.htmlspecialchars($metodo).'</span>';
                          }
                        ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div> <!-- /.container -->
      </div> <!-- /.content -->
    </div> <!-- /.content-wrapper -->
  </div> <!-- /.wrapper -->

  <!-- Modal de Tarifas -->
  <div class="modal fade" id="modalTarifas" tabindex="-1" aria-labelledby="modalTarifasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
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
              <table id="example1" class="table table-bordered table-sm table-hover">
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

  <?php include('../includes/copy.php'); ?>
  <?php include('../includes/footer.php'); ?>
    <script> 
      $(function () {
        $("#example1").DataTable({
          "pageLength": 10,
          "language": {
            "emptyTable": "No hay informacion",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ tarifas y tarifas",
            "infoEmpty": "Mostrando 0 a 0 de 0 tarifas y tarifas",
            "infoFiltered": "(filtrado de _MAX_ total tarifas y tarifas)",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Mostrar _MENU_ tarifas y tarifas",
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
          
        })
      });
    </script>
    <script> 
      $(function () {
        $("#inscripcion").DataTable({
          "pageLength": 10,
          "language": {
            "emptyTable": "No hay informacion",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ tarifas y tarifas",
            "infoEmpty": "Mostrando 0 a 0 de 0 tarifas y tarifas",
            "infoFiltered": "(filtrado de _MAX_ total tarifas y tarifas)",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Mostrar _MENU_ tarifas y tarifas",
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
          
        })
      });
    </script>
    <script> 
      $(function () {
        $("#pagos").DataTable({
          "pageLength": 10,
          "language": {
            "emptyTable": "No hay informacion",
            "info": "Mostrando _START_ a _END_ de _TOTAL_ tarifas y tarifas",
            "infoEmpty": "Mostrando 0 a 0 de 0 tarifas y tarifas",
            "infoFiltered": "(filtrado de _MAX_ total tarifas y tarifas)",
            "infoPostFix": "",
            "thousands": ",",
            "lengthMenu": "Mostrar _MENU_ tarifas y tarifas",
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
          
        })
      });
    </script>
  <?php include('../includes/mensajes.php'); ?>
 

  <script>
    // Inscritos por taller - Barras
    const ctxTaller = document.getElementById('chartInscritosTaller').getContext('2d');
    new Chart(ctxTaller, {
      type: 'bar',
      data: {
        labels: <?= json_encode($talleres) ?>,
        datasets: [{
          label: 'Inscritos',
          data: <?= json_encode($inscritos, JSON_NUMERIC_CHECK) ?>,
          borderWidth: 1,
          backgroundColor: 'rgba(39,174,96,0.85)'
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: false } }
      }
    });

    // Pagos por mes - Línea
    const ctxMes = document.getElementById('chartPagosMes').getContext('2d');
    new Chart(ctxMes, {
      type: 'line',
      data: {
        labels: <?= json_encode($meses) ?>,
        datasets: [{
          label: 'Total Pagado (S/)',
          data: <?= json_encode($montos, JSON_NUMERIC_CHECK) ?>,
          fill: true,
          backgroundColor: 'rgba(41,128,185,0.18)',
          borderColor: '#2980b9',
          tension: 0.3,
          pointRadius: 4,
          pointHoverRadius: 7,
        }]
      },
      options: {
        responsive: true,
        scales: { y: { beginAtZero: true } },
        plugins: { legend: { display: true } }
      }
    });
  </script>
</body>
</html>
