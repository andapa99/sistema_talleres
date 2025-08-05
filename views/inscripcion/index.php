<?php
require_once('../../controllers/inscripciones/InscripcionController.php');
include('../../includes/auth.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);
$inscripciones = InscripcionController::listar();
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
              <h1 class="m-0"><small>Listado de matrículas</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#"></a></li>
                <li class="breadcrumb-item active">Llene los datos con cuidado</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container-fluid">
          <div class="card shadow p-4">
            <div class="table-responsive card shadow-sm p-4 bg-white rounded-4 mx-3">
              <table id="example1" class="table table-bordered table-hover">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>Estudiante</th>
                    <th>DNI</th>
                    <th>Taller</th>
                    <th>Turno</th>
                    <th>Aula</th>
                    <th>Registrado por</th>
                    <th>Fecha de inscripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($inscripciones as $i => $row): ?>
                    <tr>
                      <td><?= $i + 1 ?></td>
                      <td><?= htmlspecialchars($row['estudiante_nombre'] . ' ' . $row['estudiante_apellido']) ?></td>
                      <td><?= htmlspecialchars($row['dni']) ?></td>
                      <td><?= htmlspecialchars($row['taller_nombre']) ?></td>
                      <td><?= htmlspecialchars($row['turno']) ?></td>
                      <td><?= htmlspecialchars($row['aula']) ?></td>
                      <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
                      <td><?= date('d/m/Y', strtotime($row['fechaInscripcion'])) ?></td>
                      <td>
                        <?php if ($row['estado'] === 'APROBADO'): ?>
                          <span class="badge bg-success">✔ Aprobado</span>
                        <?php elseif ($row['estado'] === 'DESAPROBADO'): ?>
                          <span class="badge bg-danger">✘ Desaprobado</span>
                        <?php else: ?>
                          <span class="badge bg-secondary">⏳ Pendiente</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <button class="btn btn-sm btn-outline-primary btn-detalle" data-id="<?= $row['idInscripcion'] ?>"
                          data-bs-toggle="modal" data-bs-target="#modalDetalle">🔍 Ver Detalle</button>

                        <a href="../pagos/pago_pension.php?id=<?= $row['idInscripcion'] ?>"
                          class="btn btn-sm btn-outline-success mt-1">➕ Registrar Pago</a>
                        <button class="btn btn-sm btn-outline-warning mt-1 btn-cambiar-estado"
                          data-id="<?= $row['idInscripcion'] ?>" data-estado="<?= $row['estado'] ?>"
                          data-bs-toggle="modal" data-bs-target="#modalEstado">
                          ✏ Cambiar Estado
                        </button>
                        <?php if ($row['estado'] === 'APROBADO'): ?>
                          <a href="../certificados/generar.php?id=<?= $row['idInscripcion'] ?>" target="_blank"
                            class="btn btn-sm btn-primary mt-1">
                            <i class="fas fa-file-pdf"></i> Certificado
                          </a>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>

                  <?php if (count($inscripciones) === 0): ?>
                    <tr>
                      <td colspan="10" class="text-center">No hay inscripciones registradas.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal ver detalle-->
      <div class="modal fade" id="modalDetalle" tabindex="-1" aria-labelledby="modalDetalleLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="modalDetalleLabel">📅 Detalle de Inscripción</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <div id="contenidoModal">Cargando...</div>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal Estado de Inscripción -->
      <div class="modal fade" id="modalEstado" tabindex="-1" aria-labelledby="modalEstadoLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">🟢 Estado de Inscripción</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="contenidoEstado">
              Cargando...
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
  <?php include('../../includes/mensajes.php'); ?>

  <script>
    $(document).ready(function () {
      $('.btn-detalle').click(function () {
        let inscripcionID = $(this).data('id');
        $('#contenidoModal').html('<p>Cargando...</p>');
        $.get('../pagos/detalle_pago.php', { id: inscripcionID }, function (data) {
          $('#contenidoModal').html(data);
        });
      });

      $('.btn-cambiar-estado').click(function () {
        let inscripcionID = $(this).data('id');
        $('#contenidoEstado').html('<p>Cargando...</p>');
        $.get('estado_aprobado.php', { id: inscripcionID }, function (data) {
          $('#contenidoEstado').html(data);
        });
      });

      $("#example1").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay información",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ matrículas",
          "infoEmpty": "Mostrando 0 a 0 de 0 matrículas",
          "infoFiltered": "(filtrado de _MAX_ total matrículas)",
          "lengthMenu": "Mostrar _MENU_ matrículas",
          "search": "Buscar:",
          "zeroRecords": "No se encontraron resultados",
          "paginate": {
            "first": "Primero",
            "last": "Último",
            "next": "Siguiente",
            "previous": "Anterior"
          }
        },
        "responsive": true, "lengthChange": true, "autoWidth": false,
        "buttons": [
          {
            extend: 'collection',
            text: 'Reportes',
            orientation: 'landscape',
            buttons: [
              { extend: 'copy', text: 'Copiar' },
              { extend: 'pdf', text: 'PDF' },
              { extend: 'csv', text: 'CSV' },
              { extend: 'excel', text: 'Excel' },
              {
                text: '<i class="bi bi-printer"></i> Imprimir',
                extend: 'print',
                exportOptions: { columns: ':visible:not(:last-child)' }
              }
            ]
          },
          {
            extend: 'colvis',
            text: 'Visor de Columnas',
            collectionLayout: 'fixed three-column',
          }
        ],
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
  </script>
</body>

</html>