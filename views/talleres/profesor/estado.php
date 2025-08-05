<?php
// controllers/profesor/toggleEstadoProfesor.php
include __DIR__ . '/../../../config/db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : null;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Primero obtenemos el estado actual
$stmt = $pdo->prepare("SELECT estadoProf FROM tb_profesor WHERE idProfesor = ?");
$stmt->execute([$id]);
$current = $stmt->fetchColumn();

if ($current === false) {
    // Profesor no existe
    header('Location: index.php');
    exit;
}

// Invertimos: si estaba 1 lo ponemos 0, si 0 lo ponemos 1
$newEstado = $current == 1 ? 0 : 1;

$update = $pdo->prepare("UPDATE tb_profesor SET estadoProf = ? WHERE idProfesor = ?");
$update->execute([$newEstado, $id]);

header('Location: index.php');
exit;
