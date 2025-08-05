<?php
include('../../../config/db.php');
include('../../../includes/auth.php');
require_once '../../../controllers/profesor/ProfesorController.php';

$result = ProfesorController::handleCrear();
$errors = $result['errors'];
$data = $result['data'];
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
              <h1 class="m-0"><small>➕ Registrar Nuevo Profesor</small></h1>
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
      <?php if (isset($mensaje)): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
      <?php elseif (isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php endif; ?>
      <div class="content">
        <div class="container">
          <div class="card shadow p-4">
            <form method="POST">
              <div class="row">
                <div class="col-md-3 mb-3">
                  <label for="dni" class="form-label">DNI</label>
                  <div class="input-group">
                    <input type="text" name="dni" id="dni" class="form-control" maxlength="8" required pattern="\d{8}"
                      inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')"
                      value="<?= htmlspecialchars($data['dni']) ?>" title="Ingrese 8 dígitos numéricos" />
                    <button type="button" class="btn btn-outline-secondary" id="btnBuscarDni">
                      <i class="fas fa-search"></i>
                    </button>
                    <script>
                      document.getElementById('btnBuscarDni').addEventListener('click', function () {
                        const dniInput = document.getElementById('dni');
                        const feedback = document.getElementById('dni-feedback');
                        const btn = this;
                        const dni = dniInput.value.trim();

                        feedback.textContent = '';
                        dniInput.classList.remove('is-invalid');

                        if (!/^\d{8}$/.test(dni)) {
                          feedback.textContent = 'El DNI debe tener 8 dígitos';
                          dniInput.classList.add('is-invalid');
                          return;
                        }

                        btn.disabled = true;
                        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

                        fetch('<?= APP_URL ?>/controllers/profesor/busquedaDNI.php?dni=' + dni)
                          .then(res => {
                            if (!res.ok) throw new Error('Status ' + res.status);
                            return res.json();
                          })
                          .then(json => {
                            if (json.error) {
                              feedback.textContent = json.error;
                              dniInput.classList.add('is-invalid');
                              // limpiar campos
                              document.getElementById('nombreprof').value = '';
                              document.getElementById('apellidoprof').value = '';
                            } else {
                              document.getElementById('nombreprof').value = json.nombre;
                              document.getElementById('apellidoprof').value = json.apellido;
                            }
                          })
                          .catch(err => {
                            console.error(err);
                            feedback.textContent = 'Error al consultar RENIEC';
                            dniInput.classList.add('is-invalid');
                          })
                          .finally(() => {
                            btn.disabled = false;
                            btn.innerHTML = '<i class="fas fa-search"></i>';
                          });
                      });

                    </script>
                  </div>
                  <div id="dni-feedback" class="invalid-feedback"></div>
                </div>


                <div class="col-md-3 mb-3">
                  <label for="nombreprof" class="form-label" value="<?= htmlspecialchars($data['nombre']) ?>">
                    Nombres</label>
                  <input type="text" class="form-control" name="nombreprof" id="nombreprof" minlength="2" required
                    pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ ]+" style="text-transform: uppercase;"
                    oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÑáéíóúñ ]/g,'').toUpperCase();"
                    value="<?= htmlspecialchars($data['nombre'] ?? '') ?>"
                    title="Sólo letras y espacios. Se transformará a mayúsculas automáticamente.">
                  <div class="invalid-feedback">Por favor ingresa un nombre válido.</div>
                </div>

                <div class="col-md-3 mb-3">
                  <label for="apellidoprof" class="form-label"> Apellidos</label>
                  <input type="text" class="form-control" name="apellidoprof" id="apellidoprof" minlength="2" required
                    pattern="[A-Za-zÁÉÍÓÚÑáéíóúñ ]+" style="text-transform: uppercase;" oninput="
      this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÑáéíóúñ ]/g,'').toUpperCase();
    " value="<?= htmlspecialchars($data['apellido'] ?? '') ?>"
                    title="Sólo letras y espacios. Se transformará a mayúsculas automáticamente.">
                  <div class="invalid-feedback">Por favor ingresa un apellido válido.</div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="direccion" class="form-label"> Dirección</label>
                  <input type="text" class="form-control" name="direccion" id="direccion"
                    value="<?= htmlspecialchars($data['direccion']) ?>" placeholder="Ej. Jr. Los Cedros 123">
                </div>

                <div class="col-md-3 mb-3">
                  <label for="telefono" class="form-label">📞 Teléfono</label>

                  <input type="text" class="form-control" name="telefono" id="telefono" maxlength="9"
                    value="<?= htmlspecialchars($data['telefono']) ?>" inputmode="numeric" pattern="[0-9]{9}"
                    title="Ingrese exactamente 9 dígitos" oninput="this.value = this.value.replace(/[^0-9]/g, '')" />

                </div>
              </div>

              <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="btn btn-primary w-50">✅ Registrar</button>
                <a href="<?= APP_URL ?>/views/talleres/profesor/" class="btn btn-outline-secondary w-25">Cancelar</a>
              </div>

            </form>


          </div>
        </div>
      </div>

    </div>
  </div>


  <?php include('../../../includes/copy.php'); ?>
  </div>

  <?php include('../../../includes/mensajes.php'); ?>
  <?php include('../../../includes/footer.php'); ?>
</body>

</html>