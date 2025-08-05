<?php
// views/talleres/crear.php
require_once __DIR__ . '/../../controllers/taller/TallerController.php';
requireRol('ADMINISTRADOR');
list($errors, $data, $profesores) = TallerController::handleCrear();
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
              <h1 class="m-0"><small>➕ Registrar Nuevo Taller</small></h1>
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
            <?php if (isset($error)): ?>
              <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" class="card p-4 shadow-sm bg-white border rounded-4 needs-validation" novalidate>

              <!-- Nombre del Taller -->
              <div class="mb-3">
                <label for="nombre" class="form-label">📘 Nombre del Taller</label>

                <input type="text" class="form-control" id="nombre" name="nombre" style="text-transform: uppercase;"
                  pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ0-9 ]{3,100}" minlength="3" maxlength="100"
                  oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÑáéíóúñ ]/g,'')" required>
                <div class="invalid-feedback">
                  Por favor ingresa un nombre válido (3–100 caracteres, letras y números).
                </div>
              </div>

              <!-- Descripción -->
              <div class="mb-3">
                <label for="descripcion" class="form-label">📝 Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3" maxlength="500"
                  required></textarea>
                <div class="invalid-feedback">
                  La descripción no puede estar vacía (máx. 500 caracteres).
                </div>
              </div>

              <div class="row">
                <!-- Duración (meses) -->
                <div class="col-md-4 mb-3">
                  <label for="duracion" class="form-label">⏳ Duración (meses)</label>
                  <input type="number" class="form-control" id="duracion" name="duracion" min="1" max="60" required>
                  <div class="invalid-feedback">
                    Ingresa una duración válida (entre 1 y 60 meses).
                  </div>
                </div>

                <!-- Profesor asignado -->
                <div class="col-md-4 mb-3">
                  <label for="profesorID" class="form-label">👨‍🏫 Profesor Asignado</label>
                  <div class="input-group">
                    <select name="profesorID" id="profesorID" class="form-select" required>
                    <option value="">-- Selecciona Profesor --</option>
                    <?php foreach ($profesores as $p): ?>
                      <option value="<?= $p['idProfesor'] ?>">
                        <?= htmlspecialchars($p['nombreprof'] . ' ' . $p['apellidoprof']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                  </div>
                  <div class="invalid-feedback">
                    Debes seleccionar un profesor.
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary w-50">✅ Registrar</button>
                <a href="<?= APP_URL ?>/views/talleres/" class="btn btn-secondary w-25">
                  Cancelar
                </a>
              </div>
            </form>

            <!-- Script para activar las validaciones de Bootstrap -->
            <script>
              // Al cargar la página, prevenimos el envío si hay campos inválidos
              (function () {
                'use strict';
                const forms = document.querySelectorAll('.needs-validation');
                Array.from(forms).forEach(form => {
                  form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                      event.preventDefault();
                      event.stopPropagation();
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
</body>

</html>


