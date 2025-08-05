<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR'); // Solo admin puede ver esta vista

$stmt = $pdo->query("
    SELECT 
        u.idUsuario,
        u.dni,
        u.usuario,
        u.nombreUsu,
        u.apellidoUsu,
        u.telefono,
        u.estadoUsu,
        r.nombreRol
    FROM tb_usuario u
    JOIN tb_rol r ON u.rolID = r.idRol
    ORDER BY u.estadoUsu DESC
");

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../includes/head.php'); ?>
</head>

<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../includes/navbar.php'); ?>
    
    <div class="content-wrapper">
      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0"><small>👤 Listado de Usuarios</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <a href="crear.php" class="btn btn-primary">➕ Nuevo Usuario</a>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="table-responsive card shadow-sm p-4 bg-white rounded-4">
            <table id="example1" class="table table-bordered table-hover">
              <thead class="table-dark">
                <tr>
                  <th>#</th>
                  <th>DNI</th>
                  <th>Usuario</th>
                  <th>Nombres</th>
                  <th>Apellidos</th>
                  <th>Telefono</th>
                  <th>Estado</th>
                  <th>Acciones</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($usuarios as $i => $row): ?>
                  <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= $row['dni'] ?></td>
                    <td><?= $row['usuario'] ?></td>
                    <td><?= htmlspecialchars($row['nombreUsu']) ?></td>
                    <td><?= htmlspecialchars($row['apellidoUsu']) ?></td>
                    <td><?= htmlspecialchars($row['telefono']) ?></td>
                    <td>
                      <?= $row['estadoUsu'] == 1 ? '<span class="badge bg-success">Activo</span>' : '<span class="badge bg-danger">Inactivo</span>' ?>
                    </td>
                    <td>
                      <a href="editar.php?id=<?= $row['idUsuario'] ?>" class="btn btn-sm btn-outline-primary me-1">
                        ✏️ Editar
                      </a>

                      <?php if ($row['estadoUsu'] == 1): ?>
                        <a href="desactivar.php?id=<?= $row['idUsuario'] ?>" class="btn btn-sm btn-outline-danger"
                          onclick="return confirm('¿Estás seguro de desactivar este usuario?');">
                          🔒 Desactivar
                        </a>
                      <?php else: ?>
                        <a href="activar.php?id=<?= $row['idUsuario'] ?>" class="btn btn-sm btn-outline-success"
                          onclick="return confirm('¿Deseas volver a activar este usuario?');">
                          🔓 Activar
                        </a>
                      <?php endif; ?>
                    </td>

                  </tr>
                <?php endforeach; ?>
                <?php if (count($usuarios) === 0): ?>
                  <tr>
                    <td colspan="8" class="text-center">No hay usuarios registrados.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <?php include('../../includes/copy.php'); ?>

    <?php include('../../includes/footer.php'); ?>
    <?php include('../../includes/mensajes.php'); ?>

    <script>
      $(function () {
        $("#example1").DataTable({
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
    
  </div>
</body>

</html>