<?php
include('../../config/db.php');
include('../../includes/auth.php');

session_start();

$id = $_POST['id'] ?? null;
$estado = $_POST['estado'] ?? '';

if (!$id || !in_array($estado, ['APROBADO', 'DESAPROBADO'])) {
    $_SESSION['mensaje'] = "Datos inválidos para actualizar el estado.";
    $_SESSION['icono'] = "error";
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE tb_inscripcion SET estado = ? WHERE idInscripcion = ?");
$stmt->execute([$estado, $id]);

$_SESSION['mensaje'] = "Estado actualizado correctamente.";
$_SESSION['icono'] = "success";
header('Location: index.php');
exit;
