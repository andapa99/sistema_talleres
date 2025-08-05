<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');

// Consulta para obtener los pagos con detalles del estudiante, taller, y bloque
$sql = "SELECT 
    p.idPago, 
    p.fechaPago, 
    p.monto, 
    p.conceptoPago, 
    p.metodoPago,
    e.nombre AS estudianteNombre,
    e.apellido AS estudianteApellido,
    t.nombre AS tallerNombre,
    b.turno,
    b.aula
FROM tb_pago p
JOIN tb_inscripcion i ON p.inscripcionID = i.idInscripcion
JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
JOIN tb_taller t ON b.tallerID = t.idTaller
ORDER BY p.fechaPago DESC
";
$pagos = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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
            <div class="col-sm-6">
              <h1 class="m-0"><small>📄 Listado de Pagos Realizados</small></h1>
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
                  <th>#</th>
                  <th>Estudiante</th>
                  <th>Taller</th>
                  <th>Turno</th>
                  <th>Aula</th>
                  <th>Concepto</th>
                  <th>Monto (S/)</th>
                  <th>Método</th>
                  <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($pagos as $p): ?>
                  <tr>
                    <td><?= $p['idPago'] ?></td>
                    <td><?= htmlspecialchars($p['estudianteNombre'] . ' ' . $p['estudianteApellido']) ?></td>
                    <td><?= htmlspecialchars($p['tallerNombre']) ?></td>
                    <td><?= $p['turno'] ?></td>
                    <td><?= $p['aula'] ?></td>
                    <td><?= $p['conceptoPago'] ?></td>
                    <td><?= number_format($p['monto'], 2) ?></td>
                    <td><?= $p['metodoPago'] ?></td>
                    <td><?= $p['fechaPago'] ?></td>
                  </tr>
                <?php endforeach; ?>
                <?php if (count($pagos) === 0): ?>
                  <tr>
                    <td colspan="9" class="text-center">No se encontraron pagos registrados.</td>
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
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ pagos",
          "infoEmpty": "Mostrando 0 a 0 de 0 pagos",
          "infoFiltered": "(filtrado de _MAX_ total pagos)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ pagos",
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
  <?php include('../../includes/mensajes.php');?>

</body>

</html>