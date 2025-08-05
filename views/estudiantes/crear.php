<?php
include('../../includes/auth.php');
require_once('../../controllers/estudiantes/RegistroEstudianteController.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);
$alumno = null;
$dni = $_POST['dni'] ?? '';
$modo = $_POST['modo'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $alumno = RegistroEstudianteController::procesarFormulario($_POST, $_FILES);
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
              <h1 class="m-0"><small>➕ Registrar Nuevo Estudiante</small></h1>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="card shadow p-4">
            <!-- FORMULARIO DE BÚSQUEDA, ahora solo AJAX -->
            <form method="post" class="row g-3" id="busca-dni-form" autocomplete="off" onsubmit="return false;">
              <div class="col-md-4">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" name="dni" id="dni" class="form-control" maxlength="8" required inputmode="numeric"
                  pattern="\d{8}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                  title="Ingrese solo 8 dígitos numéricos" autocomplete="off">
              </div>
              <div class="col-md-2 d-flex align-items-end">
                <button type="button" id="buscar-dni-btn" class="btn btn-primary">Buscar</button>
              </div>
            </form>

            <div id="resultado-busqueda"></div>
          </div>

          <script>
            document.getElementById('buscar-dni-btn').onclick = function () {
              let dni = document.getElementById('dni').value.trim();
              if (!/^\d{8}$/.test(dni)) {
                alert('Ingrese un DNI válido de 8 dígitos');
                return;
              }

              fetch('../../controllers/estudiantes/buscar.php?dni=' + dni)
                .then(r => r.json())
                .then(data => {
                  if (data.encontrado) {
                    document.getElementById('resultado-busqueda').innerHTML = `
                      <hr>
                      <h5>Estudiante Encontrado</h5>
                      <p><strong>${data.nombre} ${data.apellido}</strong> (DNI: ${data.dni})</p>
                      <form method="post">
                        <input type="hidden" name="modo" value="continuar">
                        <input type="hidden" name="id_estudiante" value="${data.idEstudiante}">
                        <button type="submit" class="btn btn-success">Continuar con Inscripción</button>
                      </form>
                    `;
                  } else {
                    // No está en la BD, llama a la API RENIEC
                    fetch('../../controllers/estudiantes/busquedaDNI.php?dni=' + dni)
                      .then(r => r.json())
                      .then(dataApi => {
                        let nombre = dataApi.nombre || '';
                        let apellido = dataApi.apellido || '';
                        document.getElementById('resultado-busqueda').innerHTML = `
              <hr>
              <h5>Nuevo Estudiante</h5>
              <form method="post" enctype="multipart/form-data" class="row g-3">
                <input type="hidden" name="modo" value="registrar">
                <input type="hidden" name="dni" value="${dni}">
                <div class="col-md-6">
                  <label for="nombre" class="form-label">Nombres</label>
                  <input type="text" style="text-transform: uppercase;" name="nombre" id="nombre" class="form-control" required value="${nombre}">
                </div>
                <div class="col-md-6">
                  <label for="apellido" class="form-label">Apellidos</label>
                  <input type="text" style="text-transform: uppercase;" name="apellido" id="apellido" class="form-control" required value="${apellido}">
                </div>
                <div class="col-md-6">
                  <label for="telefono" class="form-label">Teléfono</label>
                  <input type="text" name="telefono" class="form-control" maxlength="9"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" pattern="\\d{9}" title="Ingrese 9 dígitos numéricos" required>
                </div>
                <div class="col-md-6">
                  <label for="correo" class="form-label">Correo</label>
                  <input type="email" name="correo" class="form-control">
                </div>
                <div class="col-md-6">
                  <label for="direccion" class="form-label">Dirección</label>
                  <input type="text" name="direccion" class="form-control">
                </div>
                <div class="col-md-6">
                  <label for="fechaNac" class="form-label">Fecha de Nacimiento</label>
                  <input type="date" name="fechaNac" class="form-control">
                </div>
                <div class="col-md-6">
                  <label for="file" class="form-label">Foto del Estudiante</label>
                  <input type="file" id="file" name="file" accept="image/*" class="form-control">
                </div>
                <div class="col-md-6 d-flex align-items-center justify-content-center">
                  <output id="list" style="max-width: 35mm; max-height: 45mm;"></output>
                </div>
                <div class="col-12">
                  <button type="submit" class="btn btn-primary">Registrar y Continuar</button>
                </div>
              </form>
            `;
                      });
                  }
                });
            };
          </script>



        </div>
      </div>
    </div>
  </div>

  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>

  <script>
    function archivo(evt) {
      const files = evt.target.files;
      for (let i = 0, f; f = files[i]; i++) {
        if (!f.type.match('image.*')) continue;
        const reader = new FileReader();
        reader.onload = (function (theFile) {
          return function (e) {
            document.getElementById("list").innerHTML =
              `<img class="thumb thumbnail" src="${e.target.result}" style="width: 100%; max-width: 90px; border-radius: 8px;" title="${theFile.name}" />`;
          };
        })(f);
        reader.readAsDataURL(f);
      }
    }
    document.getElementById('file')?.addEventListener('change', archivo, false);
  </script>
</body>

</html>