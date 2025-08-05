<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');

// Consulta talleres con nombre de profesor
$stmt = $pdo->query("SELECT 
    t.idTaller, t.nombre, t.descripcion, t.duracion,
    p.nombreprof, p.apellidoprof
  FROM tb_taller t
  LEFT JOIN tb_profesor p ON t.profesorID = p.idProfesor
  ORDER BY t.idTaller asc
");


$talleres = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
              <h1 class="m-0"><small>📚 Listado de Talleres</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <a href="crear.php" class="btn btn-primary">➕ Nuevo Taller</a>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <table id="example1" class="table table-striped table-hover">
              <thead class="table-dark">
                <tr>
                  <th>ID</th>
                  <th>Nombre</th>
                  <th>Descripción</th>
                  <th>Duración</th>
                  <th>Profesor</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($talleres as $t): ?>
                  <tr>
                    <td><?= $t['idTaller'] ?></td>
                    <td><?= htmlspecialchars($t['nombre']) ?></td>
                    <td><?= htmlspecialchars($t['descripcion']) ?></td>
                    <td><?= htmlspecialchars($t['duracion']) ?> meses</td>
                    <td>
                      <?= $t['nombreprof'] ? $t['nombreprof'] . ' ' . $t['apellidoprof'] : '<span class="text-muted">Sin asignar</span>' ?>
                    </td>
                    <td class="text-center">
                      <!-- Botón Editar -->
                      <a href="editar.php?id=<?= $t['idTaller'] ?>" class="btn btn-sm btn-success" title="Editar Taller">
                        <i class="fas fa-pencil-alt"></i>
                      </a>

                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

        </div>
      </div>
    </div>
  </div>


  <?php include('../../includes/copy.php'); ?>


  <?php include('../../includes/footer.php') ?>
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
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
  </script>
  <?php include('../../includes/mensajes.php') ?>
</body>

</html>