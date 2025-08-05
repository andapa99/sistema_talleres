<?php
include('../../../config/db.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE tb_profesor SET estadoProf = 0 WHERE idProfesor = ?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
