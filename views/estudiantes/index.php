<?php
require_once('../../controllers/estudiantes/EstudianteController.php');
include('../../includes/auth.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);

$estudiantes = EstudianteController::listar();
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../includes/head.php'); ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">

    <?php
    include('../../includes/navbar.php');
    ?>

    <div class="content-wrapper">
      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0">Listado de Estudiantes</h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="card shadow-sm p-4 bg-white rounded-4">
            <div class="table-responsive">
              <table id="example1" class="table table-striped table-hover">
                <thead class="table-dark">
                  <tr>
                    <th>#</th>
                    <th>Nombres y Apellidos</th>

                    <th>DNI</th>
                    <th>Teléfono</th>
                    <th>Fecha Cumpleaños</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($estudiantes as $index => $e): ?>
                    <tr>
                      <td><?= $index + 1 ?></td>
                      <td>
                        <?= htmlspecialchars($e['nombre'] . ' ' . $e['apellido'], ENT_QUOTES, 'UTF-8') ?>
                      </td>

                      <td><?= $e['dni'] ?></td>
                      <td><?= $e['telefono'] ?></td>
                      <td><?= $e['fechaNac'] ?></td>
                      <td>
                        <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                          data-bs-target="#modalEst<?= $e['idEstudiante'] ?>">👁 Ver</button>
                        <a href="editar.php?id=<?= $e['idEstudiante'] ?>" class="btn btn-sm btn-success">✏️ Editar</a>
                      </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="modalEst<?= $e['idEstudiante'] ?>" tabindex="-1"
                      aria-labelledby="modalLabel<?= $e['idEstudiante'] ?>" aria-hidden="true">
                      <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title" id="modalLabel<?= $e['idEstudiante'] ?>">Detalles del estudiante</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                          </div>
                          <div class="modal-body">
                            <div class="row">
                              <div class="col-md-4 text-center">
                                <?php if (!empty($e['foto'])): ?>
                                  <img src="<?= APP_URL ?>/public/img/fotoEstu/<?= htmlspecialchars($e['foto']) ?>"
                                    alt="Foto de <?= htmlspecialchars($e['nombre']) ?>" class="img-thumbnail mb-3"
                                    style="max-width: 100%; height: auto;">
                                <?php else: ?>
                                  <p class="text-muted">Sin foto registrada</p>
                                <?php endif; ?>
                              </div>
                              <div class="col-md-8">
                                <p><strong>Nombre completo:</strong> <?= htmlspecialchars($e['nombre']) ?>
                                  <?= htmlspecialchars($e['apellido']) ?>
                                </p>
                                <p><strong>DNI:</strong> <?= $e['dni'] ?></p>
                                <p><strong>Teléfono:</strong> <?= $e['telefono'] ?></p>
                                <p><strong>Correo:</strong> <?= $e['correo'] ?></p>
                                <p><strong>Dirección:</strong> <?= $e['direccion'] ?></p>
                                <p><strong>Fecha de nacimiento:</strong> <?= date('d/m/Y', strtotime($e['fechaNac'])) ?>
                                </p>
                              </div>
                            </div>

                            <hr class="mt-4">

                            <div>
                              <h6>Talleres inscritos:</h6>
                              <ul class="ms-3">
                                <?php
                                $stmtTalleres = $pdo->prepare("SELECT t.nombre FROM tb_inscripcion i JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque JOIN tb_taller t ON b.tallerID = t.idTaller WHERE i.estudianteID = ?");
                                $stmtTalleres->execute([$e['idEstudiante']]);
                                $talleres = $stmtTalleres->fetchAll(PDO::FETCH_ASSOC);
                                if (count($talleres) > 0) {
                                  foreach ($talleres as $taller) {
                                    echo '<li>' . htmlspecialchars($taller['nombre']) . '</li>';
                                  }
                                } else {
                                  echo '<li>No tiene talleres registrados.</li>';
                                }
                                ?>
                              </ul>
                            </div>
                          </div>
                          <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>

                  <?php if (count($estudiantes) === 0): ?>
                    <tr>
                      <td colspan="7" class="text-center">No hay estudiantes registrados.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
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
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
          "infoEmpty": "Mostrando 0 a 0 de 0 usuarios",
          "infoFiltered": "(filtrado de _MAX_ total usuarios)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ usuarios",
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
  <?php include('../../includes/mensajes.php'); ?>
</body>

</html>