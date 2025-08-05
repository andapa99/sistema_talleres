<?php
include('../../includes/auth.php');
require_once('../../controllers/estudiantes/editarEstudianteController.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: index.php");
  exit;
}

$estudiante = EditarEstudianteController::obtenerEstudiante($id);
if (!$estudiante) {
  echo "Estudiante no encontrado.";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $_POST['foto_actual'] = $estudiante['foto'] ?? '';
  $actualizado = EditarEstudianteController::actualizarEstudiante($id, $_POST, $_FILES);
  if ($actualizado) {
    $_SESSION['mensaje'] = "Estudiante actualizado correctamente.";
    $_SESSION['icono'] = "success";
  } else {
    $_SESSION['mensaje'] = "No se pudo actualizar.";
    $_SESSION['icono'] = "error";
  }
  header("Location: index.php");
  exit;
}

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
              <h1 class="m-0"><small>✏️ Editar Estudiante</small></h1>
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
        <div class="container">
          <div class="card shadow p-4">
            <form method="post" enctype="multipart/form-data">
              <div class="row mb-3">
                <div class="col-md-6">
                  <label>Nombres</label>
                  <input type="text" name="nombre" class="form-control text-uppercase" required
                    value="<?= htmlspecialchars($estudiante['nombre']) ?>">
                </div>
                <div class="col-md-6">
                  <label>Apellidos</label>
                  <input type="text" name="apellido" class="form-control text-uppercase" required
                    value="<?= htmlspecialchars($estudiante['apellido']) ?>">
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label>Teléfono</label>
                  <input type="text" name="telefono" class="form-control" maxlength="9" pattern="\d{9}"
                    title="Ingrese 9 dígitos numéricos" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    value="<?= htmlspecialchars($estudiante['telefono']) ?>">

                </div>
                <div class="col-md-6">
                  <label>Correo</label>
                  <input type="email" name="correo" class="form-control"
                    value="<?= htmlspecialchars($estudiante['correo']) ?>" title="Ingrese un correo válido">

                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label>Dirección</label>
                  <input type="text" name="direccion" class="form-control text-uppercase"
                    value="<?= htmlspecialchars($estudiante['direccion']) ?>">
                </div>
                <div class="col-md-6">
                  <label>Fecha de Nacimiento</label>
                  <input type="date" name="fechaNac" class="form-control"
                    value="<?= htmlspecialchars($estudiante['fechaNac']) ?>">
                </div>
              </div>

              <div class="row mb-3">
                <div class="col-md-6">
                  <label>Nueva Foto</label>
                  <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
                  <div class="mt-2" id="preview"></div>
                </div>
                <div class="col-md-6">
                  <?php if (!empty($estudiante['foto'])): ?>
                    <label>Foto Actual</label><br>
                    <img src="<?= APP_URL ?>/public/img/fotoEstu/<?= $estudiante['foto'] ?>" class="img-thumbnail"
                      style="max-width: 90px;">
                  <?php endif; ?>
                </div>
              </div>

              <!-- Botón para abrir modal apoderado -->
              <div class="mb-3 text-end">
                <button type="button" class="btn btn-outline-info" data-bs-toggle="modal"
                  data-bs-target="#apoderadoModal">
                  🧑‍💼 Editar Apoderado
                </button>
              </div>

              <!-- Campos hidden para datos apoderado -->
              <input type="hidden" name="apoderado_dni" id="apoderado_dni_hidden"
                value="<?= htmlspecialchars($estudiante['apoderado_dni'] ?? '') ?>">
              <input type="hidden" name="apoderado_nombre" id="apoderado_nombre_hidden"
                value="<?= htmlspecialchars($estudiante['apoderado_nombre'] ?? '') ?>">
              <input type="hidden" name="apoderado_apellido" id="apoderado_apellido_hidden"
                value="<?= htmlspecialchars($estudiante['apoderado_apellido'] ?? '') ?>">
              <input type="hidden" name="apoderado_telefono" id="apoderado_telefono_hidden"
                value="<?= htmlspecialchars($estudiante['apoderado_telefono'] ?? '') ?>">

              <div class="text-end">
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
              </div>
            </form>
          </div>

        </div>
      </div>
    </div>
  </div>
  <!-- MODAL DE APODERADO -->
  <div class="modal fade" id="apoderadoModal" tabindex="-1" aria-labelledby="apoderadoModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="apoderadoModalLabel">Datos del Apoderado</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label>DNI Apoderado</label>
            <div class="input-group">
              <input type="text" name="apoderado_dni" id="apoderado_dni" class="form-control" maxlength="8"
                pattern="\d{8}" value="<?= htmlspecialchars($estudiante['apoderado_dni'] ?? '') ?>">
              <button type="button" class="btn btn-outline-secondary" id="btnBuscarDni">
                <i class="fas fa-search"></i>
            </div>
          </div>
          <div class="mb-3">
            <label>Nombres Apoderado</label>
            <input type="text" name="apoderado_nombre" id="apoderado_nombre" class="form-control text-uppercase"
              value="<?= htmlspecialchars($estudiante['apoderado_nombre'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label>Apellidos Apoderado</label>
            <input type="text" name="apoderado_apellido" id="apoderado_apellido" class="form-control text-uppercase"
              value="<?= htmlspecialchars($estudiante['apoderado_apellido'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label>Teléfono Apoderado</label>
            <input type="text" name="apoderado_telefono" id="apoderado_telefono" class="form-control" maxlength="9"
              pattern="\d{9}" value="<?= htmlspecialchars($estudiante['apoderado_telefono'] ?? '') ?>"
              oninput="this.value = this.value.replace(/[^0-9]/g, '')">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-primary" id="guardarApoderadoBtn">Guardar Apoderado</button>
        </div>
      </div>
    </div>
  </div>

  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
  <script>
    document.getElementById('foto').addEventListener('change', function (event) {
      const preview = document.getElementById('preview');
      preview.innerHTML = ''; // limpiar anterior
      const file = event.target.files[0];

      if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function (e) {
          const img = document.createElement('img');
          img.src = e.target.result;
          img.className = 'img-thumbnail';
          img.style.maxWidth = '90px';
          preview.appendChild(img);
        };
        reader.readAsDataURL(file);
      }
    });

    // Guardar datos apoderado en campos hidden
    document.getElementById('guardarApoderadoBtn').onclick = function () {
      document.getElementById('apoderado_dni_hidden').value = document.getElementById('apoderado_dni').value.toUpperCase();
      document.getElementById('apoderado_nombre_hidden').value = document.getElementById('apoderado_nombre').value.toUpperCase();
      document.getElementById('apoderado_apellido_hidden').value = document.getElementById('apoderado_apellido').value.toUpperCase();
      document.getElementById('apoderado_telefono_hidden').value = document.getElementById('apoderado_telefono').value;

      // Cierra el modal con el método compatible
      document.querySelector('#apoderadoModal .btn-secondary[data-bs-dismiss], #apoderadoModal .btn-secondary[data-dismiss]')
        ?.click();
    };

  </script>
</body>

</html>