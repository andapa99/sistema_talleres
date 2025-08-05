<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

// 1) Obtener todos los bloques
$stmt = $pdo->query("
    SELECT 
      b.idBloque, 
      b.turno, 
      b.aula, 
      t.nombre AS taller
    FROM tb_bloque_horario b
    INNER JOIN tb_taller t ON t.idTaller = b.tallerID
    ORDER BY b.idBloque
");
$bloques = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 2) Obtener todas las horas por bloque
$horas_por_bloque = [];
$stmt = $pdo->query("
    SELECT 
      bloqueID, 
      dia, 
      horaInicio, 
      horaFin
    FROM tb_dias_bloque
    ORDER BY FIELD(dia,'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo')
");
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $horas_por_bloque[$row['bloqueID']][] = $row;
}

// 3) A partir de horas_por_bloque, extraer sólo los nombres de día
$dias_por_bloque = [];
foreach ($horas_por_bloque as $bloqueID => $filas) {
    // tomamos la columna 'dia' de cada fila
    $dias_por_bloque[$bloqueID] = array_column($filas, 'dia');
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../../includes/head.php') ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../../includes/navbar.php'); ?>
    <div class="content-wrapper">

      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><small>📋 Bloques de Horarios</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <a href="bloque_registrar.php" class="btn btn-primary">➕ Nuevo Bloque</a>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <?php if (empty($bloques)): ?>
              <div class="alert alert-info">No hay bloques de horario registrados.</div>
            <?php else: ?>
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-hover shadow-sm bg-white">
                  <thead class="table-dark">
                    <tr>
                      <th>#</th>
                      <th>Taller</th>
                      <th>Días</th>
                      <th>Turno</th>
                      <th>Aula</th>
                      <th>Horas</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($bloques as $b): ?>
                      <tr>
                        <td><?= $b['idBloque'] ?></td>
                        <td><?= htmlspecialchars($b['taller']) ?></td>
                        <td>
                          <?= 
                            // solo mostramos días si existen
                            isset($dias_por_bloque[$b['idBloque']])
                              ? implode(', ', $dias_por_bloque[$b['idBloque']])
                              : '—'
                          ?>
                        </td>
                        <td><?= htmlspecialchars($b['turno']) ?></td>
                        <td><?= htmlspecialchars($b['aula']) ?></td>
                        <td>
                          <button 
                            type="button" 
                            class="btn btn-sm btn-outline-primary" 
                            data-bs-toggle="modal"
                            data-bs-target="#modal<?= $b['idBloque'] ?>">
                            Ver Horas
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>

              <?php foreach ($bloques as $b): ?>
                <!-- Modal -->
                <div class="modal fade" id="modal<?= $b['idBloque'] ?>" tabindex="-1"
                  aria-labelledby="modalLabel<?= $b['idBloque'] ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="modalLabel<?= $b['idBloque'] ?>">🕒 Horarios del Bloque
                          #<?= $b['idBloque'] ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                      </div>
                      <div class="modal-body">
                        <?php if (!empty($horas_por_bloque[$b['idBloque']])): ?>
                          <ul class="list-group">
                            <?php foreach ($horas_por_bloque[$b['idBloque']] as $h): ?>
                              <li class="list-group-item">
                                <strong><?= $h['dia'] ?>:</strong> <?= date('H:i', strtotime($h['horaInicio'])) ?> -
                                <?= date('H:i', strtotime($h['horaFin'])) ?>
                              </li>
                            <?php endforeach; ?>
                          </ul>
                        <?php else: ?>
                          <div class="text-muted">No hay horas registradas.</div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>

            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php include('../../../includes/copy.php'); ?>
    <?php include('../../../includes/footer.php') ?>
  </div>
  <script>
    $(function () {
      $("#example1").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ horarios",
          "infoEmpty": "Mostrando 0 a 0 de 0 horarios",
          "infoFiltered": "(filtrado de _MAX_ total horarios)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ horarios",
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
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
  </script>
  <?php include('../../../includes/mensajes.php') ?>

</body>

</html>