<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

// Obtener talleres
$stmt = $pdo->query("SELECT idTaller, nombre FROM tb_taller ORDER BY nombre");
$talleres = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Inicializar variables
$tallerID = $dia = $horarioInicio = $horarioFin = $turno = '';
$mensaje = $error = '';

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tallerID = $_POST['tallerID'] ?? '';
    $dia = $_POST['dia'] ?? '';
    $horarioInicio = $_POST['horarioInicio'] ?? '';
    $horarioFin = $_POST['horarioFin'] ?? '';
    $turno = $_POST['turno'] ?? '';

    if ($tallerID && $dia && $horarioInicio && $horarioFin && $turno) {
        $stmt = $pdo->prepare("INSERT INTO tb_horarios (dia, horarioInicio, horarioFin, turno, tallerID) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$dia, $horarioInicio, $horarioFin, $turno, $tallerID]);

        // $mensaje = "✅ Horario registrado correctamente.";
         header("Location: index.php?msg=ok");
        // Limpiar campos
        $tallerID = $dia = $horarioInicio = $horarioFin = $turno = '';
    } else {
        $error = "❌ Todos los campos son obligatorios.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <?php include('../../../includes/head.php'); ?>
</head>
<body class="bg-light">
<?php include('../../../includes/navbar.php'); ?>

<div class="container py-5">
  <h3 class="mb-4">🕒 Registrar Horario de Taller</h3>

  <?php if ($mensaje): ?>
    <div class="alert alert-success"><?= $mensaje ?></div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" class="card p-4 shadow-sm bg-white border rounded-4 needs-validation" novalidate>
    <div class="mb-3">
      <label class="form-label">Taller</label>
      <select name="tallerID" class="form-select" required>
        <option value="">-- Selecciona un taller --</option>
        <?php foreach ($talleres as $t): ?>
          <option value="<?= $t['idTaller'] ?>" <?= $t['idTaller'] == $tallerID ? 'selected' : '' ?>>
            <?= htmlspecialchars($t['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="row">
      <div class="col-md-4 mb-3">
        <label class="form-label">Día</label>
        <select name="dia" class="form-select" required>
          <option value="">-- Día de la semana --</option>
          <?php
          $dias = ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'];
          foreach ($dias as $d): ?>
            <option value="<?= $d ?>" <?= $d == $dia ? 'selected' : '' ?>><?= $d ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-4 mb-3">
        <label class="form-label">Hora de inicio</label>
        <input type="time" name="horarioInicio" class="form-control" value="<?= $horarioInicio ?>" required>
      </div>

      <div class="col-md-4 mb-3">
        <label class="form-label">Hora de fin</label>
        <input type="time" name="horarioFin" class="form-control" value="<?= $horarioFin ?>" required>
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Turno</label>
      <select name="turno" class="form-select" required>
        <option value="">-- Selecciona turno --</option>
        <option value="Mañana" <?= $turno == 'Mañana' ? 'selected' : '' ?>>Mañana</option>
        <option value="Tarde" <?= $turno == 'Tarde' ? 'selected' : '' ?>>Tarde</option>
        <option value="Noche" <?= $turno == 'Noche' ? 'selected' : '' ?>>Noche</option>
      </select>
    </div>

    <div class="d-flex justify-content-between mt-3">
      <button type="submit" class="btn btn-primary w-50">Registrar Horario</button>
      <a href="<?= APP_URL ?>/views/talleres/" class="btn btn-secondary w-25">Cancelar</a>
    </div>
  </form>
</div>

</body>
</html>
