<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("UPDATE tb_usuario SET estadoUsu = 1 WHERE idUsuario = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
