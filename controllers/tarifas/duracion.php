<?php
// controllers/tarifas/duracion.php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../config/db.php';

// Validar el parámetro
$bloqueID = isset($_GET['id']) && ctype_digit($_GET['id'])
          ? (int)$_GET['id']
          : 0;

// Si no hay ID, devolvemos error
if ($bloqueID <= 0) {
    echo json_encode(['error' => 'ID de bloque inválido']);
    exit;
}

// Consultamos la duración (en meses) del taller asociado
$stmt = $pdo->prepare("
  SELECT t.duracion
    FROM tb_bloque_horario bh
    JOIN tb_taller t ON bh.tallerID = t.idTaller
   WHERE bh.idBloque = ?
");
$stmt->execute([$bloqueID]);
$duracion = (int)$stmt->fetchColumn();

// Devolvemos sólo JSON
echo json_encode(['duracion' => $duracion]);
exit;
