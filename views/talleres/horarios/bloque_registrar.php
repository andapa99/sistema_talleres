<?php
include('../../../config/db.php');
include('../../../includes/auth.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $tallerID = $_POST['tallerID'] ?? '';
  $turno = $_POST['turno'] ?? '';
  $aula = $_POST['aula'] ?? '';
  $dias = $_POST['dias'] ?? [];

  if ($tallerID && $turno && $aula && !empty($dias)) {
    try {
      $stmt = $pdo->prepare("INSERT INTO tb_bloque_horario (tallerID, turno, aula) VALUES (?, ?, ?)");
      $stmt->execute([$tallerID, $turno, $aula]);
      $bloqueID = $pdo->lastInsertId();

      $stmtDia = $pdo->prepare("INSERT INTO tb_dias_bloque (bloqueID, dia, horaInicio, horaFin) VALUES (?, ?, ?, ?)");

      foreach ($dias as $dia => $horas) {
        if (!isset($horas['activo']))
          continue;

        $horaInicio = $horas['inicio'] ?? '';
        $horaFin = $horas['fin'] ?? '';

        if ($horaInicio && $horaFin) {
          if ($horaInicio >= $horaFin) {
            $_SESSION['mensaje'] = "⛔ La hora de inicio debe ser menor que la hora de fin para el día $dia.";
            $_SESSION['icono'] = "error";
            header("Location: crear.php"); // o "index.php" si quieres volver al listado
            exit;
          }

          $stmtDia->execute([$bloqueID, $dia, $horaInicio, $horaFin]);
        }
      }

      if (!isset($error)) {
        $_SESSION['mensaje'] = '🕒 Bloque de horario registrado con éxito';
        $_SESSION['icono'] = 'success';
        header("Location: index.php");
        exit;
      }
    } catch (PDOException $e) {
      $_SESSION['mensaje'] = "⛔ Error de BD: " . $e->getMessage();
      $_SESSION['icono'] = "error";
      header("Location: crear.php");
      exit;
    }
  } else {
    $_SESSION['mensaje'] = "⚠️ Todos los campos son obligatorios y al menos un día debe tener horas.";
    $_SESSION['icono'] = "warning";
    header("Location: crear.php");
    exit;
  }
}


$talleres = $pdo->query("SELECT idTaller, nombre FROM tb_taller ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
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
              <h1 class="m-0"><small>🧩 Registrar Bloque de Horario</small></h1>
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
          <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= $error ?></div>
          <?php endif; ?>
          <div class="card shadow p-4">
            <form method="POST">
              <div class="mb-3">
                <label class="form-label">Taller</label>
                <select name="tallerID" class="form-select" required>
                  <option value="">-- Selecciona taller --</option>
                  <?php foreach ($talleres as $t): ?>
                    <option value="<?= $t['idTaller'] ?>"><?= htmlspecialchars($t['nombre']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Turno</label>
                <select name="turno" class="form-select" required>
                  <option value="">-- Selecciona turno --</option>
                  <option value="Mañana">Mañana</option>
                  <option value="Tarde">Tarde</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Aula</label>
                <input type="text" name="aula" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Días y Horarios</label>
                <div class="row">
                  <?php foreach (["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"] as $dia): ?>
                    <div class="col-md-6 mb-3">
                      <div class="form-check">
                        <input class="form-check-input dia-check" type="checkbox" value="1" id="dia<?= $dia ?>"
                          name="dias[<?= $dia ?>][activo]">
                        <label class="form-check-label" for="dia<?= $dia ?>"> <?= $dia ?> </label>
                      </div>
                      <div class="row ms-3">
                        <div class="col">
                          <input type="time" name="dias[<?= $dia ?>][inicio]" class="form-control hora-inicio"
                            placeholder="Inicio" disabled>
                        </div>
                        <div class="col">
                          <input type="time" name="dias[<?= $dia ?>][fin]" class="form-control hora-fin" placeholder="Fin"
                            disabled>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>

              <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary w-50">Registrar</button>
                <a href="index.php" class="btn btn-secondary w-25">Cancelar</a>
              </div>
            </form>
          </div>

        </div>
      </div>


    </div>
  </div>
  <?php include('../../../includes/copy.php'); ?>
  <?php include('../../../includes/footer.php'); ?>
  <script>
    // Habilita/deshabilita horas al hacer click en checkbox
    document.querySelectorAll('.dia-check').forEach(checkbox => {
      checkbox.addEventListener('change', function () {
        const container = this.closest('.mb-3');
        const inputs = container.querySelectorAll('input[type="time"]');
        inputs.forEach(input => input.disabled = !this.checked);
      });
    });

    // Validación al enviar formulario
    document.querySelector('form').addEventListener('submit', function (e) {
      const errores = [];
      document.querySelectorAll('.dia-check').forEach(check => {
        if (check.checked) {
          const container = check.closest('.mb-3');
          const horaInicio = container.querySelector('input[name^="dias"][name$="[inicio]"]').value;
          const horaFin = container.querySelector('input[name^="dias"][name$="[fin]"]').value;

          if (!horaInicio || !horaFin) {
            errores.push(`Debes ingresar la hora de inicio y fin para ${check.id.replace('dia', '')}`);
          } else if (horaInicio >= horaFin) {
            errores.push(`La hora de inicio debe ser menor que la hora de fin para ${check.id.replace('dia', '')}`);
          }
        }
      });

      if (errores.length > 0) {
        e.preventDefault(); // evita envío
        Swal.fire({
          icon: 'warning',
          title: 'Corrige los siguientes errores',
          html: errores.join('<br>')
        });
      }
    });
  </script>
</body>

</html>