<?php
include('../../config/db.php');

$id = $_GET['id'] ?? null;
if (!$id) exit('ID no válido.');

$stmt = $pdo->prepare("SELECT estado FROM tb_inscripcion WHERE idInscripcion = ?");
$stmt->execute([$id]);
$estado = $stmt->fetchColumn();
?>

<form method="post" action="guardar_estado.php">
  <input type="hidden" name="id" value="<?= $id ?>">

  <div class="mb-3">
    <label class="form-label">Estado actual:</label>
    <select name="estado" class="form-select">
      <option value="APROBADO" <?= $estado == 'APROBADO' ? 'selected' : '' ?>>Aprobado</option>
      <option value="DESAPROBADO" <?= $estado == 'DESAPROBADO' ? 'selected' : '' ?>>Desaprobado</option>
    </select>
  </div>

  <button type="submit" class="btn btn-success">Guardar Cambios</button>
</form>
