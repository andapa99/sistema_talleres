<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);


$idEstudiante = $_GET['id_estudiante'] ?? null;
if (!$idEstudiante) {
  header('Location: ../estudiantes/');
  exit;
}

// Obtener datos del estudiante
$stmt = $pdo->prepare("SELECT * FROM tb_estudiante WHERE idEstudiante = ?");
$stmt->execute([$idEstudiante]);
$estudiante = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$estudiante) {
  echo "<div class='alert alert-danger'>Estudiante no encontrado.</div>";
  exit;
}

// Obtener talleres
$talleres = $pdo->query("SELECT idTaller, nombre FROM tb_taller ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);

// Registrar inscripción
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $bloqueID = $_POST['bloqueID'] ?? null;
  $usuarioID = $_SESSION['idUsuario']; // asegúrate que esté bien seteado en login

  if ($idEstudiante && $bloqueID) {
    $stmt = $pdo->prepare("INSERT INTO tb_inscripcion (estudianteID, bloqueID, usuarioID) VALUES (?, ?, ?)");
    $stmt->execute([$idEstudiante, $bloqueID, $usuarioID]);

    $inscripcionID = $pdo->lastInsertId(); // obtenemos el ID de inscripción
    header("Location: ../pagos/crear.php?inscripcionID=$inscripcionID");
    exit;
  }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
  <?php include('../../includes/head.php') ?>
</head>

<body class="hold-transition layout-top-nav"></body>
<div class="wrapper">
  <?php include('../../includes/navbar.php'); ?>
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><small>📝 Inscribir a Taller</small></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#"></a></li>
              <li class="breadcrumb-item active">Seleccione el taller correcto con el horario</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="container">
        <div class="card shadow p-4">
          <div class="alert alert-info">
            Estudiante: <strong><?= htmlspecialchars($estudiante['nombre'] . ' ' . $estudiante['apellido']) ?></strong>
            (DNI:
            <?= $estudiante['dni'] ?>)
          </div>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Taller</label>
              <select name="tallerID" id="tallerID" class="form-select" required>
                <option value="">-- Selecciona taller --</option>
                <?php foreach ($talleres as $t): ?>
                  <option value="<?= $t['idTaller'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Turno</label>
              <select name="turno" id="turno" class="form-select" required>
                <option value="">-- Selecciona turno --</option>
                <option value="Mañana">Mañana</option>
                <option value="Tarde">Tarde</option>
              </select>
            </div>

            <div class="mb-3" id="bloquesContainer">
              <label class="form-label">Horarios Disponibles</label>
              <div class="text-muted">Selecciona taller y turno para ver opciones</div>
            </div>

            <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-success w-50">Finalizar con el pago</button>
              <a href="<?= APP_URL ?>/views/inscripcion/index.php" class="btn btn-secondary w-25">Cancelar</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('../../includes/copy.php'); ?>
<?php include('../../includes/footer.php'); ?>

<script>
  document.querySelector('#tallerID').addEventListener('change', cargarBloques);
  document.querySelector('#turno').addEventListener('change', cargarBloques);

  function cargarBloques() {
    const tallerID = document.querySelector('#tallerID').value;
    const turno = document.querySelector('#turno').value;
    const contenedor = document.querySelector('#bloquesContainer');

    if (!tallerID || !turno) {
      contenedor.innerHTML = '<div class="text-muted">Selecciona taller y turno para ver opciones</div>';
      return;
    }

    fetch(`horarios/api_horarios.php?tallerID=${tallerID}&turno=${turno}&idEstudiante=<?= $idEstudiante ?>`)
      .then(res => res.json())
      .then(data => {
        if (data.error) {
          contenedor.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
          return;
        }

        if (!data.length) {
          contenedor.innerHTML = '<div class="alert alert-warning">No hay bloques disponibles para este turno.</div>';
          return;
        }

        let html = '';
        data.forEach(b => {
          html += `
        <div class="form-check mb-2">
          <input class="form-check-input" type="radio" name="bloqueID" value="${b.idBloque}" required>
          <label class="form-check-label">
            <strong>${b.dias}</strong> | Aula: ${b.aula}
          </label>
        </div>`;
        });
        contenedor.innerHTML = html;
      });
  }
</script>

</body>

</html>