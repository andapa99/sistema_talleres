<?php
include('../../../config/db.php');

$idTaller = $_GET['id'] ?? 0;

$stmt = $pdo->prepare("SELECT duracion FROM tb_taller WHERE idTaller = ?");
$stmt->execute([$idTaller]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode($data);
