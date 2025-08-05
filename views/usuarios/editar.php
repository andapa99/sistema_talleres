<?php
require_once('../../controllers/usuarios/EditarUsuarioController.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR'); 

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: index.php");
  exit;
}

$usuario = EditarUsuarioModel::obtenerUsuarioPorID($id);
if (!$usuario) {
  $_SESSION['mensaje'] = 'Usuario no encontrado.';
  $_SESSION['icono'] = 'error';
  header("Location: index.php");
  exit;
}

$roles = $pdo->query("SELECT * FROM tb_rol")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $resultado = EditarUsuarioController::procesarFormulario($id, $_POST);
  if (isset($resultado['error'])) {
    $_SESSION['mensaje'] = $resultado['error'];
    $_SESSION['icono'] = 'error';
  } else {
    $_SESSION['mensaje'] = 'Usuario actualizado correctamente.';
    $_SESSION['icono'] = 'success';
    header("Location: index.php");
    exit;
  }
}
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
              <h1 class="m-0"><small>✏️ Editar Usuario</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#"></a></li>
                <li class="breadcrumb-item active">Editar los datos con cuidado</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="card shadow p-4">
            <form method="POST">
            <div class="row mb-3">
              <div class="col-md-6">
                <label>Rol</label>
                <select name="rolID" class="form-select" required>
                  <?php foreach ($roles as $rol): ?>
                    <option value="<?= $rol['idRol'] ?>" <?= $rol['idRol'] == $usuario['rolID'] ? 'selected' : '' ?>>
                      <?= $rol['nombreRol'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="row mb-3">
              <div class="col-md-6">
                <label>Nombres</label>
                <input type="text" name="nombreUsu" class="form-control text-uppercase"
                  value="<?= htmlspecialchars($usuario['nombreUsu']) ?>" required>
              </div>
              <div class="col-md-6">
                <label>Apellidos</label>
                <input type="text" name="apellidoUsu" class="form-control text-uppercase"
                  value="<?= htmlspecialchars($usuario['apellidoUsu']) ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label>Teléfono</label>
              <input type="text" name="telefono" class="form-control" maxlength="9"
                value="<?= htmlspecialchars($usuario['telefono']) ?>">
            </div>

            <div class="row mb-3">
              <div class="col-md-6">
                <label>Nueva Contraseña (opcional)</label>
                <input type="password" name="clave" class="form-control">
              </div>
              <div class="col-md-6">
                <label>Confirmar Contraseña</label>
                <input type="password" name="confirmar_clave" class="form-control">
                <div id="errorClave" class="text-danger mt-1" style="font-size: 0.9em;"></div>
              </div>
            </div>

            <div class="text-end">
              <a href="index.php" class="btn btn-secondary">Cancelar</a>
              <button type="submit" class="btn btn-success">Guardar Cambios</button>
            </div>
          </form>
          </div>
          
        </div>
      </div>
    </div>
    <?php include('../../includes/copy.php'); ?>
  </div>

<?php include('../../includes/footer.php'); ?>
<?php include('../../includes/mensajes.php'); ?>
</body>

</html>