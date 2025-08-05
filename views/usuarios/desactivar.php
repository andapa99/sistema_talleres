<?php
include('../../config/db.php');
include('../../includes/auth.php');
requireRol('ADMINISTRADOR');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Cambiar estadoUsu a 0 (inactivo)
    $stmt = $pdo->prepare("UPDATE tb_usuario SET estadoUsu = 0 WHERE idUsuario = ?");
    $stmt->execute([$id]);

    header('Location: index.php');
    exit;
} else {
    echo "ID de usuario no proporcionado.";
}
