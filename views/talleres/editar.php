<?php
include __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../controllers/taller/controllerEditar.php';
requireRol('ADMINISTRADOR');
// **¡Importante!** invocación al controlador para que defina $taller, $profesores y $errors:
ControllerEditar::edit();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <?php include('../../includes/head.php') ?>
  <title>✏️ Editar Taller</title>
</head>
<body class="hold-transition layout-top-nav">
  <div class="wrapper">
    <?php include('../../includes/navbar.php'); ?>
    <div class="content-wrapper">

      <div class="content-header">
        <div class="container">
          <div class="row mb-2">
            <div class="col-sm-6">
                <h1>✏️ Editar Taller #<?= htmlspecialchars($taller['idTaller']) ?></h1>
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
             <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul>
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

                    <form method="POST" class="needs-validation" novalidate>
            <!-- Nombre -->
            <div class="mb-3">
              <label for="nombre" class="form-label">📘 Nombre del Taller</label>
              <input
                type="text"
                id="nombre"
                name="nombre"
                class="form-control"
                required minlength="3" maxlength="100"
                pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ0-9 ]+"
                style="text-transform: uppercase;"
                oninput="this.value = this.value.toUpperCase()"
                value="<?= htmlspecialchars($taller['nombre']) ?>"
              >
              <div class="invalid-feedback">
                3–100 caracteres (letras y números).
              </div>
            </div>
            <!-- Descripción -->
            <div class="mb-3">
              <label for="descripcion" class="form-label">📝 Descripción</label>
              <textarea
                id="descripcion"
                name="descripcion"
                class="form-control"
                rows="3"
                maxlength="500"
                required
              ><?= htmlspecialchars($taller['descripcion']) ?></textarea>
              <div class="invalid-feedback">
                Máx. 500 caracteres.
              </div>
            </div>
            <div class="row">
              <!-- Duración -->
              <div class="col-md-4 mb-3">
                <label for="duracion" class="form-label">⏳ Duración (meses)</label>
                <input
                  type="number"
                  id="duracion"
                  name="duracion"
                  class="form-control"
                  min="1" max="60"
                  required
                  value="<?= htmlspecialchars($taller['duracion']) ?>"
                >
                <div class="invalid-feedback">
                  Entre 1 y 60 meses.
                </div>
              </div>
              <!-- Profesor -->
              <div class="col-md-4 mb-3">
                <label for="profesorID" class="form-label">👨‍🏫 Profesor Asignado</label>
                <select id="profesorID" name="profesorID" class="form-select" required>
                  <option value="">-- Selecciona Profesor --</option>
                  <?php foreach ($profesores as $p): ?>
                    <option
                      value="<?= $p['idProfesor'] ?>"
                      <?= $p['idProfesor'] == $taller['profesorID'] ? 'selected' : '' ?>
                    >
                      <?= htmlspecialchars($p['nombreprof'] . ' ' . $p['apellidoprof']) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <div class="invalid-feedback">
                  Selecciona un profesor.
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary">💾 Guardar Cambios</button>
              <a href="index.php" class="btn btn-secondary">Cancelar</a>
            </div>
          </form>

  <script>
    // Bootstrap 5 validation
    (function () {
      'use strict';
      document.querySelectorAll('.needs-validation').forEach(form => {
        form.addEventListener('submit', e => {
          if (!form.checkValidity()) {
            e.preventDefault(); e.stopPropagation();
          }
          form.classList.add('was-validated');
        });
      });
    })();
  </script>



          </div>
        </div>
      </div>

    </div>
  </div>
  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
  <?php include('../../includes/mensajes.php'); ?>
</body>
</html>
