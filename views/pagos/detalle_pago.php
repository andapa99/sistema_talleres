<?php
include('../../config/db.php');
include('../../includes/auth.php');
require_once('../../models/pagos/CrearPagoModel.php');

$inscripcionID = $_GET['id'] ?? null;
if (!$inscripcionID) {
  echo "<div class='alert alert-danger'>ID de inscripción no proporcionado.</div>";
  exit;
}

$datos = CrearPagoModel::obtenerDatosInscripcion($inscripcionID);
if (!$datos) {
  echo "<div class='alert alert-danger'>No se encontró inscripción válida o tarifa activa.</div>";
  exit;
}

// Obtener historial de pagos de esta inscripción
$stmtPagos = $pdo->prepare("
  SELECT 
    p.fechaPago, 
    p.conceptoPago, 
    p.monto, 
    p.metodoPago, 
    u.nombreUsu AS pagado_por
  FROM tb_pago p
  LEFT JOIN tb_usuario u ON p.usuarioID = u.idUsuario
  WHERE p.inscripcionID = ?
  ORDER BY p.fechaPago ASC
");
$stmtPagos->execute([$inscripcionID]);
$pagos = $stmtPagos->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- DATOS GENERALES -->
<div>
  <p><strong>Estudiante:</strong> <?= htmlspecialchars($datos['estudiante'] . ' ' . $datos['apellido']) ?></p>
  <p><strong>DNI:</strong> <?= htmlspecialchars($datos['dni']) ?></p>
  <p><strong>Taller:</strong> <?= htmlspecialchars($datos['taller']) ?></p>
  <p><strong>Turno:</strong> <?= htmlspecialchars($datos['turno']) ?></p>
  <p><strong>Aula:</strong> <?= htmlspecialchars($datos['aula']) ?></p>
  <p><strong>Duración:</strong> <?= htmlspecialchars($datos['duracion']) ?> meses</p>
</div>

<!-- HISTORIAL DE PAGOS -->
<hr>
<h6 class="mt-4">📄 Historial de Pagos</h6>
<?php if (count($pagos) > 0): ?>
  <div class="table-responsive">
    <table class="table table-sm table-bordered">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Fecha</th>
          <th>Concepto</th>
          <th>Monto (S/)</th>
          <th>Método</th>
          <th>Registrado por</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pagos as $i => $p): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= date('d/m/Y', strtotime($p['fechaPago'])) ?></td>
            <td><?= htmlspecialchars($p['conceptoPago']) ?></td>
            <td><?= number_format($p['monto'], 2) ?></td>
            <td>
              <?php
                $metodo = strtoupper($p['metodoPago']);
                $color = 'secondary';
                if ($metodo === 'YAPE') $color = 'purple';
                elseif ($metodo === 'EFECTIVO') $color = 'success';
                elseif ($metodo === 'TRANSFERENCIA') $color = 'primary';
              ?>
              <span class="badge bg-<?= $color ?>"><?= $metodo ?></span>
            </td>
            <td><?= htmlspecialchars($p['pagado_por']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php else: ?>
  <p class="text-muted"><em>No hay pagos registrados aún.</em></p>
<?php endif; ?>
