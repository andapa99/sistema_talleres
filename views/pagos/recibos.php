<?php
include('../../config/db.php');
include('../../includes/auth.php');

// Consulta para obtener los recibos generados (tb_recibo_pago)
$sql = "SELECT 
    r.idRecibo,
    r.correlativo,
    r.fechaRecibo,
    r.nombreAlumno,
    r.apellidoAlumno,
    r.taller,
    r.conceptos,
    r.montos,
    r.metodos,
    r.montoTotal,
    r.montoLetras
FROM tb_recibo_pago r
ORDER BY r.fechaRecibo DESC";

$recibos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../includes/head.php') ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../includes/navbar.php'); ?>
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-8">
              <h1 class="m-0"><small>📑 Listado de Recibos Generados</small></h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <table id="example1" class="table table-bordered table-hover bg-white shadow-sm">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>Correlativo</th>
                  <th>Estudiante</th>
                  <th>Taller</th>
                  <th>Monto Total (S/)</th>
                  <th>Fecha Recibo</th>
                  <th>Usuario de registro</th>
                  <th>Ver Recibo</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recibos as $i => $r): ?>
                  <tr>
                    <td class="align-middle text-center"><?= $i + 1 ?></td>
                    <td class="align-middle font-weight-bold text-center"><?= htmlspecialchars($r['correlativo']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($r['nombreAlumno'] . ' ' . $r['apellidoAlumno']) ?></td>
                    <td class="align-middle"><?= htmlspecialchars($r['taller']) ?></td>

                    <td class="align-middle text-right"><?= number_format($r['montoTotal'], 2) ?></td>
                    <td class="align-middle text-center"><?= $r['fechaRecibo'] ?></td>
                    <td class="align-middle text-center">
                      <a class="btn btn-outline-danger btn-sm" href="reciboPago.php?idRecibo=<?= $r['idRecibo'] ?>"
                        target="_blank" title="Ver PDF">
                        <i class="fas fa-file-pdf"></i> PDF
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (count($recibos) === 0): ?>
                  <tr>
                    <td colspan="8" class="text-center">No hay recibos generados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>

            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
  <script>
    $(function () {
      $("#example1").DataTable({
        "pageLength": 10,
        "language": {
          "emptyTable": "No hay información",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ recibos",
          "infoEmpty": "Mostrando 0 a 0 de 0 recibos",
          "infoFiltered": "(filtrado de _MAX_ total recibos)",
          "lengthMenu": "Mostrar _MENU_ recibos",
          "search": "Buscar:",
          "zeroRecords": "No se encontraron resultados",
          "paginate": {
            "first": "Primero",
            "last": "Último",
            "next": "Siguiente",
            "previous": "Anterior"
          }
        },
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "buttons": [
          {
            extend: 'collection',
            text: 'Reportes',
            orientation: 'landscape',
            buttons: [
              { extend: 'copy', text: 'Copiar' },
              { extend: 'pdf', text: 'Exportar PDF' },
              { extend: 'csv', text: 'CSV' },
              { extend: 'excel', text: 'Excel' },
              { extend: 'print', text: 'Imprimir' }
            ]
          },
          {
            extend: 'colvis',
            text: 'Visor de Columnas'
          }
        ],
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
  </script>
  <?php include('../../includes/mensajes.php'); ?>
</body>

</html>