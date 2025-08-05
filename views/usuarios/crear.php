<?php
require_once('../../controllers/usuarios/crearUsuarioController.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');

$respuesta = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $respuesta = CrearUsuarioController::procesarFormulario($_POST);
    extract($respuesta); // Esto crea $error o $exito si existen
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
              <h1 class="m-0"><small>➕ Registrar Nuevo Usuario</small></h1>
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
            <form method="POST">
              <div class="row g-3">
                <div class="col-md-6">

                  <label for="dni" class="form-label">DNI</label>
                  <input type="text" id="dni" class="form-control" name="dni" id="dni" required inputmode="numeric"
                  pattern="\d{8}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                  title="Ingrese solo 8 dígitos numéricos" maxlength="8">
                </div>
                <div class="col-md-6">
                  <label for="rolID" class="form-label">Rol</label>
                  <select name="rolID" id="rolID" class="form-select" required>
                    <option value="">Seleccione...</option>
                    <?php
                    $roles = $pdo->query("SELECT * FROM tb_rol")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($roles as $rol) {
                      echo "<option value='{$rol['idRol']}'>{$rol['nombreRol']}</option>";
                    }
                    ?>
                  </select>
                </div>

                <div class="col-md-6">
                  <label for="nombreUsu" class="form-label">Nombres</label>
                  <input type="text" class="form-control" id="nombreUsu" name="nombreUsu" required>
                </div>
                <div class="col-md-6">
                  <label for="apellidoUsu" class="form-label">Apellidos</label>
                  <input type="text" class="form-control" id="apellidoUsu" name="apellidoUsu" required>
                </div>

                <div class="col-md-6">
                  <label for="clave" class="form-label">Contraseña</label>
                  <input type="password" class="form-control" id="clave" name="clave" id="clave" required>
                </div>
                <div class="col-md-6">
                  <label for="confirmar_clave" class="form-label">Confirmar Contraseña</label>
                  <input type="password" class="form-control" id="confirmar_clave" name="confirmar_clave" id="confirmar_clave" required>
                </div>
              </div>

              <div class="text-end mt-4">
                <a href="index.php" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar Usuario</button>
              </div>
            </form>
          </div>

        </div>
      </div>

    </div>
    <?php include('../../includes/copy.php'); ?>
  </div>

  <?php include('../../includes/footer.php'); ?>  
</body>

</html>