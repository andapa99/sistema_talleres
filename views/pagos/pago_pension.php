<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRoles(['ADMINISTRADOR', 'SECRETARIO']);

$inscripcionID = $_GET['id'] ?? null;
if (!$inscripcionID) {
  header('Location: index.php');
  exit;
}

// Obtener datos del estudiante y taller para mostrar en pantalla
$stmt = $pdo->prepare("SELECT e.nombre AS estudiante, e.apellido, e.dni, t.nombre AS taller, b.turno, b.aula,
           tf.pension
    FROM tb_inscripcion i
    JOIN tb_estudiante e ON i.estudianteID = e.idEstudiante
    JOIN tb_bloque_horario b ON i.bloqueID = b.idBloque
    JOIN tb_taller t ON b.tallerID = t.idTaller
    JOIN tb_tarifa tf ON tf.bloqueID = b.idBloque
    WHERE i.idInscripcion = ?
    LIMIT 1
");

$stmt->execute([$inscripcionID]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$datos) {
  echo "<div class='alert alert-danger'>No se encontró inscripción válida.</div>";
  exit;
}

// Registro de pago
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $cantidad = intval($_POST['cantidad'] ?? 1);
  $metodo = $_POST['metodoPago'] ?? '';
  $fecha = date('Y-m-d');
  $usuarioID = $_SESSION['idUsuario'];

  // --- Guarda cada pago individual ---
  $conceptosArr = [];
  $montosArr = [];
  $metodosArr = [];
  $montoTotal = 0;
  for ($i = 0; $i < $cantidad; $i++) {
    $stmtPago = $pdo->prepare("
      INSERT INTO tb_pago (inscripcionID, fechaPago, monto, conceptoPago, metodoPago, usuarioID)
      VALUES (?, ?, ?, 'PENSION', ?, ?)
    ");
    $stmtPago->execute([$inscripcionID, $fecha, $datos['pension'], $metodo, $usuarioID]);

    require_once('../../includes/conversionLetra.php');

    // Para el recibo (snapshot)
    $conceptosArr[] = "PENSION";
    $montosArr[] = $datos['pension'];
    $metodosArr[] = $metodo;
    $montoTotal += $datos['pension'];
  }

  // --- Correlativo automático (ejemplo simple, puedes mejorarlo) ---
  $year = date('Y');
  $stmt = $pdo->query("SELECT MAX(idRecibo) as maxid FROM tb_recibo_pago");
  $maxid = ($stmt->fetchColumn() ?: 0) + 1;
  $correlativo = $year . '-' . str_pad($maxid, 6, "0", STR_PAD_LEFT);

  // --- Guardar recibo en tb_recibo_pago ---
  $stmtRecibo = $pdo->prepare("INSERT INTO tb_recibo_pago 
    (correlativo, nombreAlumno, apellidoAlumno, taller, conceptos, montos, metodos, montoTotal, montoLetras, fechaRecibo)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
  $stmtRecibo->execute([
    $correlativo,
    $datos['estudiante'],
    $datos['apellido'],
    $datos['taller'],
    implode(',', $conceptosArr),
    implode(',', $montosArr),
    implode(',', $metodosArr),
    $montoTotal,
    numtoletras($montoTotal) // Puedes usar tu propia función para convertir número a letras
  ]);
  $idRecibo = $pdo->lastInsertId();

  // Redirige al éxito
  $_SESSION['mensaje'] = "Pago de pension registrada.";
    $_SESSION['icono'] = "success";
  header("Location: pago_exito.php?idRecibo=" . $idRecibo);
  exit;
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
              <h1 class="m-0"><small>💰 Registrar Pago de Pensión</small></h1>
            </div>
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="#"></a></li>
                <li class="breadcrumb-item active">Registre la pension </li>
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
              Costo por pensión: <strong>S/ <?= $datos['pension'] ?></strong>
            </div>
            <form method="post">
              <div class="lg-3">
                <label class="form-label">Cantidad de meses a pagar</label>
                <input type="number" name="cantidad" value="1" min="1" class="form-control" required>
              </div>

              <div class="mb-3">
                <label class="form-label">Método de pago</label>
                <select name="metodoPago" class="form-select" required>
                  <option value="">-- Selecciona método --</option>
                  <option value="EFECTIVO">Efectivo</option>
                  <option value="YAPE">Yape</option>
                  <option value="TRANSFERENCIA">Transferencia</option>
                </select>
              </div>

              <button type="submit" class="btn btn-success">Registrar Pago</button>
              <a href="index.php" class="btn btn-secondary ms-2">Cancelar</a>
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