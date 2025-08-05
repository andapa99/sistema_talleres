<?php
session_start();
include('../config/db.php');

$usuario = $_POST['usuario'];
$clave = $_POST['clave'];

// Hacemos un JOIN con la tabla de roles
$stmt = $pdo->prepare("
    SELECT u.*, r.nombreRol 
    FROM tb_usuario u
    JOIN tb_rol r ON u.rolID = r.idRol
    WHERE u.usuario = ? AND u.estadoUsu = 1
");
$stmt->execute([$usuario]);
$user = $stmt->fetch();

if ($user && password_verify($clave, $user['clave'])) {
    $_SESSION['idUsuario'] = $user['idUsuario']; 

    $_SESSION['usuario'] = $user['usuario'];
    $_SESSION['nombre'] = $user['nombreUsu'] . ' ' . $user['apellidoUsu'];
    $_SESSION['rol'] = $user['nombreRol'];  // Aquí usamos el nombre del rol
    // Redirige según el rol
    if ($_SESSION['rol'] === 'ADMINISTRADOR') {
        header("Location: ../views/dashboard_admin.php");
        exit;
    } elseif ($_SESSION['rol'] === 'SECRETARIO') {
        header("Location: ../views/dashboard_secretario.php");
        exit;
    } else {
        header("Location: ../views/index.php"); // Default o dashboard genérico
        exit;
    }
} else {
    header("Location: login.php?error=Credenciales inválidas");
    exit;
}
