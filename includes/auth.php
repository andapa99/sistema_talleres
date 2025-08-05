<?php
session_start();

if (!isset($_SESSION['idUsuario'])) {
    header("Location: " . APP_URL . "/login/login.php");

    exit;
}

// Solo ADMINISTRADOR, SECRETARIO
function requireRol($rol) {
    if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== $rol) {
        header("Location: ../no_permitido.php"); // Puedes personalizar la página
        exit;
    }
}

// Para permitir acceso a varios roles
function requireRoles($roles = []) {
    if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], $roles)) {
        header("Location: ../no_permitido.php");
        exit;
    }
}
