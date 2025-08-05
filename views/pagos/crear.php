<?php
include('../../config/db.php');
include('../../includes/auth.php');
require_once('../../models/pagos/CrearPagoModel.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);

// === FUNCION PARA CORRELATIVO AUTOMATICO POR AÑO ===
function generarCorrelativoRecibo($pdo) {
    $anio = date('Y');
    $sql = "SELECT correlativo FROM tb_recibo_pago WHERE correlativo LIKE ? ORDER BY correlativo DESC LIMIT 1";
    $like = "$anio-%";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$like]);
    $ultimo = $stmt->fetchColumn();

    if ($ultimo) {
        // Extraer el número, sumarle 1
        $num = intval(substr($ultimo, 5));
        $nuevoNum = $num + 1;
    } else {
        $nuevoNum = 1;
    }
    return $anio . '-' . str_pad($nuevoNum, 6, '0', STR_PAD_LEFT);
}

$inscripcionID = $_GET['inscripcionID'] ?? null;
if (!$inscripcionID) {
  header('Location: ../talleres/');
  exit;
}

// Usando el modelo para obtener los datos de la inscripción
$datos = CrearPagoModel::obtenerDatosInscripcion($inscripcionID);
if (!$datos) {
  echo "<div class='alert alert-danger'>No se encontró inscripción válida o tarifa activa.</div>";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $conceptos = $_POST['conceptos'] ?? [];
  $metodo = $_POST['metodoPago'] ?? '';
  $fecha = date('Y-m-d');
  $usuarioID = $_SESSION['idUsuario'] ?? null;

  if (!$usuarioID) {
    $_SESSION['mensaje'] = "Error: Usuario no identificado para registrar el pago.";
    $_SESSION['icono'] = "error";
    header("Location: " . APP_URL . "/views/index.php");
    exit;
  }
  if (isset($conceptos['MATRICULA']) && $conceptos['MATRICULA'] > 1) {
    $_SESSION['mensaje'] = "La matrícula solo puede pagarse una vez.";
    $_SESSION['icono'] = "warning";
    header("Location: " . APP_URL . "/views/index.php");
    exit;
  }
  if (isset($conceptos['PENSION']) && $conceptos['PENSION'] > $datos['duracion']) {
    $_SESSION['mensaje'] = "No puede pagar más pensiones que la duración del taller.";
    $_SESSION['icono'] = "warning";
    header("Location: " . APP_URL . "/views/index.php");
    exit;
  }
  require_once('../../includes/conversionLetra.php');

  $conceptosPagados = [];
  $montosPagados = [];
  $metodosPagados = [];
  $montoTotal = 0;

  foreach ($conceptos as $concepto => $cantidad) {
    if ($concepto === 'MATRICULA') {
      if (CrearPagoModel::yaPagoMatricula(
        $datos['idEstudiante'],
        $datos['tallerID'],
        $datos['fechaInicio'],
        $datos['fechaTermino']
      )) {
        $_SESSION['mensaje'] = "⚠️ Ya se registró matrícula para este estudiante en este taller durante esta vigencia.";
        $_SESSION['icono'] = "warning";
        header("Location: " . APP_URL . "/views/index.php");
        exit;
      }
    }
    $monto = $concepto === 'MATRICULA' ? $datos['matricula'] : $datos['pension'];
    for ($i = 0; $i < $cantidad; $i++) {
      CrearPagoModel::registrarPago($inscripcionID, $fecha, $monto, $concepto, $metodo, $usuarioID);
      $conceptosPagados[] = $concepto;
      $montosPagados[] = $monto;
      $metodosPagados[] = $metodo;
      $montoTotal += $monto;
    }
  }

  // Snapshot de alumno y taller desde la inscripción
  $sql = "SELECT 
            e.nombre AS nombreAlumno,
            e.apellido AS apellidoAlumno,
            t.nombre AS taller
          FROM tb_inscripcion i
          JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
          JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
          JOIN tb_taller t ON b.tallerID = t.idTaller
          WHERE i.idInscripcion = ?";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([$inscripcionID]);
  $snap = $stmt->fetch(PDO::FETCH_ASSOC);

  $nombreAlumno = $snap['nombreAlumno'];
  $apellidoAlumno = $snap['apellidoAlumno'];
  $taller = $snap['taller'];

  // === Correlativo automático y registro del recibo ===
  $correlativo = generarCorrelativoRecibo($pdo);
  $fechaRecibo = date('Y-m-d H:i:s');
  $montoLetras = strtoupper(numtoletras($montoTotal));
  $fechaInscripcion = $datos['fechaInicio'] ?? date('Y-m-d');
  $observacion = "";

  $sql = "INSERT INTO tb_recibo_pago 
    (correlativo, fechaRecibo, inscripcionID, conceptos, montos, metodos, montoTotal, montoLetras, observacion, nombreAlumno, apellidoAlumno, taller)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    $correlativo,
    $fechaRecibo,
    $inscripcionID,
    implode(",", $conceptosPagados),
    implode(",", $montosPagados),
    implode(",", $metodosPagados),
    $montoTotal,
    $montoLetras,
    $observacion,
    $nombreAlumno,
    $apellidoAlumno,
    $taller
  ]);
  $idRecibo = $pdo->lastInsertId();

  header("Location: pago_exito.php?idRecibo=$idRecibo");
  exit;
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
              <h1 class="m-0"><small>💳 Registrar Pago</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Pago a realizar</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="card shadow p-4">
            <div class="alert alert-info">
              Estudiante: <strong><?= htmlspecialchars($datos['estudiante'] . ' ' . $datos['apellido']) ?></strong><br>
              DNI: <?= $datos['dni'] ?><br>
              Taller: <strong><?= $datos['taller'] ?></strong> | Turno: <?= $datos['turno'] ?> | Aula:
              <?= $datos['aula'] ?><br>
              Duración del taller: <?= (int) $datos['duracion'] ?> meses<br>
              Vigencia: <?= $datos['fechaInicio'] ?> a <?= $datos['fechaTermino'] ?>
            </div>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Conceptos a pagar</label><br>
                <div class="form-check">
                  <input type="number" name="conceptos[MATRICULA]" value="1" class="form-control w-25 d-inline" min="1"
                    max="1" readonly>
                  Matrícula (S/ <?= $datos['matricula'] ?>)
                </div>
                <div class="form-check mt-2">
                  <input type="number" name="conceptos[PENSION]" value="1" class="form-control w-25 d-inline" min="0"
                    max="<?= (int) $datos['duracion'] ?>">
                  Pensiones (S/ <?= $datos['pension'] ?> c/u)
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Método de pago</label>
                <select name="metodoPago" class="form-select" required>
                  <option value="">-- Seleccionar método --</option>
                  <option value="EFECTIVO">Efectivo</option>
                  <option value="YAPE">Yape</option>
                  <option value="TRANSFERENCIA">Transferencia</option>
                </select>
              </div>

              <button type="submit" class="btn btn-success">Registrar Pago</button>
              <a href="<?= APP_URL ?>/views/inscripcion/" class="btn btn-secondary ms-2">Cancelar</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
</body>

</html>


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
              <h1 class="m-0"><small>💳 Registrar Pago</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item active">Pago a realizar</li>
              </ol>
            </div>
          </div>
        </div>
      </div>

      <div class="content">
        <div class="container">
          <div class="card shadow p-4">
            <div class="alert alert-info">
              Estudiante: <strong><?= htmlspecialchars($datos['estudiante'] . ' ' . $datos['apellido']) ?></strong><br>
              DNI: <?= $datos['dni'] ?><br>
              Taller: <strong><?= $datos['taller'] ?></strong> | Turno: <?= $datos['turno'] ?> | Aula:
              <?= $datos['aula'] ?><br>
              Duración del taller: <?= (int) $datos['duracion'] ?> meses<br>
              Vigencia: <?= $datos['fechaInicio'] ?> a <?= $datos['fechaTermino'] ?>
            </div>

            <form method="post">
              <div class="mb-3">
                <label class="form-label">Conceptos a pagar</label><br>
                <div class="form-check">
                  <input type="number" name="conceptos[MATRICULA]" value="1" class="form-control w-25 d-inline" min="1"
                    max="1" readonly>
                  Matrícula (S/ <?= $datos['matricula'] ?>)
                </div>
                <div class="form-check mt-2">
                  <input type="number" name="conceptos[PENSION]" value="1" class="form-control w-25 d-inline" min="0"
                    max="<?= (int) $datos['duracion'] ?>">
                  Pensiones (S/ <?= $datos['pension'] ?> c/u)
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label">Método de pago</label>
                <select name="metodoPago" class="form-select" required>
                  <option value="">-- Seleccionar método --</option>
                  <option value="EFECTIVO">Efectivo</option>
                  <option value="YAPE">Yape</option>
                  <option value="TRANSFERENCIA">Transferencia</option>
                </select>
              </div>

              <button type="submit" class="btn btn-success">Registrar Pago</button>
              <a href="<?= APP_URL ?>/views/talleres/" class="btn btn-secondary ms-2">Cancelar</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('../../includes/copy.php'); ?>
  <?php include('../../includes/footer.php'); ?>
</body>

</html>