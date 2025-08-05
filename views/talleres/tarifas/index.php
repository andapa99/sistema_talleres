<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

// Obtener listado de tarifas con su taller
$stmt = $pdo->query("  SELECT 
    tf.idTarifa,
    t.nombre AS nombreTaller,
    tf.matricula,
    tf.pension,
    tf.fechaInicio,
    tf.fechaTermino
  FROM tb_tarifa tf
  JOIN tb_bloque_horario bh ON tf.bloqueID = bh.idBloque
  JOIN tb_taller t ON bh.tallerID = t.idTaller
  ORDER BY tf.idTarifa DESC
");


$tarifas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../../includes/head.php'); ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../../includes/navbar.php'); ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><small>💵 Listado de Tarifas por Taller</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <a href="crear.php" class="btn btn-primary">➕ Nueva Tarifa
                </a>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <table id="example1" class="table table-bordered table-hover bg-white shadow-sm">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>Taller</th>
                  <th>Matrícula (S/)</th>
                  <th>Pensión (S/)</th>
                  <th>Inicio</th>
                  <th>Fin</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($tarifas as $t): ?>
                  <tr>
                    <td><?= $t['idTarifa'] ?></td>
                    <td><?= htmlspecialchars($t['nombreTaller']) ?></td>
                    <td>S/ <?= number_format($t['matricula'], 2) ?></td>
                    <td>S/ <?= number_format($t['pension'], 2) ?></td>
                    <td><?= $t['fechaInicio'] ?></td>
                    <td><?= $t['fechaTermino'] ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>
  </div>

  <?php include('../../../includes/copy.php'); ?>
  <?php include('../../../includes/footer.php') ?>
  <?php include('../../../includes/mensajes.php') ?>

  <script>
    $(function () {
      $("#example1").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ tarifas",
          "infoEmpty": "Mostrando 0 a 0 de 0 tarifas",
          "infoFiltered": "(filtrado de _MAX_ total tarifas)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ tarifas",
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
</body>

</html>