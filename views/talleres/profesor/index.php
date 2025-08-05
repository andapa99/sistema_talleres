<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

// Obtener listado de profesores
$stmt = $pdo->query("SELECT * FROM tb_profesor ORDER BY estadoProf asc");
$profesores = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
              <h1 class="m-0"><small>📋 Listado de Profesores</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <a href="crear.php" class="btn btn-primary">➕ Nuevo Profesor</a>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <?php if (count($profesores) === 0): ?>
              <div class="alert alert-info">No hay profesores registrados.</div>
            <?php else: ?>
              <div class="table-responsive">
                <table id="example1" class="table table-striped table-hover">
                  <thead class="table-dark">
                    <tr>
                      <th>ID</th>
                      <th>Nombre</th>
                      <th>Apellido</th>
                      <th>Dirección</th>
                      <th>Teléfono</th>
                      <th class="text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($profesores as $p): ?>
                      <tr>
                        <td><?= $p['idProfesor'] ?></td>
                        <td><?= htmlspecialchars($p['nombreprof']) ?></td>
                        <td><?= htmlspecialchars($p['apellidoprof']) ?></td>
                        <td><?= htmlspecialchars($p['direccion']) ?></td>
                        <td><?= htmlspecialchars($p['telefono']) ?></td>
                        <td class="text-center">
                          <!-- En lugar de apuntar a activar.php o desactivar.php -->
                          <?php if ($p['estadoProf'] == 1): ?>
                            <a href="estado.php?id=<?= $p['idProfesor'] ?>" class="btn btn-sm btn-danger">
                              🚫 Desactivar
                            </a>
                          <?php else: ?>
                            <a href="estado.php?id=<?= $p['idProfesor'] ?>" class="btn btn-sm btn-success">
                              ✅ Activar
                            </a>
                          <?php endif; ?>
                        </td>

                      </tr>
                    <?php endforeach; ?>
                  </tbody>

                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

    </div>

  </div>

  <?php include('../../../includes/copy.php'); ?>
  <?php include('../../../includes/footer.php') ?>
  <script>
    $(function () {
      $("#example1").DataTable({
        "ordering": false,
        "pageLength": 5,
        "language": {
          "emptyTable": "No hay informacion",
          "info": "Mostrando _START_ a _END_ de _TOTAL_ profesores",
          "infoEmpty": "Mostrando 0 a 0 de 0 profesores",
          "infoFiltered": "(filtrado de _MAX_ total profesores)",
          "infoPostFix": "",
          "thousands": ",",
          "lengthMenu": "Mostrar _MENU_ profesores",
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