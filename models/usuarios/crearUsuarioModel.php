<?php
require_once(__DIR__ . '/../../config/db.php');
// models/usuarios/crearUsuarioModel.php
class CrearUsuarioModel {
    public static function registrar($rolID, $dni, $nombre, $apellido, $clave) {
        global $pdo;

        try {
            $usuario = 'jlo' . $dni;
            $claveHash = password_hash($clave, PASSWORD_BCRYPT);
            $fechaActual = date('Y-m-d H:i:s');
            $estadoActivo = 1; // Cambiado a INT

            // Verificar si ya existe el usuario por DNI
            $stmt = $pdo->prepare("SELECT idUsuario FROM tb_usuario WHERE dni = ?");
            $stmt->execute([$dni]);
            if ($stmt->fetch()) {
                return ['error' => "El DNI ingresado ya está registrado."];
            }

            $stmt = $pdo->prepare("INSERT INTO tb_usuario 
                (rolID, dni, usuario, clave, nombreUsu, apellidoUsu, fyh_creacion, estadoUsu) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$rolID, $dni, $usuario, $claveHash, $nombre, $apellido, $fechaActual, $estadoActivo]);

            return ['exito' => true];
        } catch (PDOException $e) {
            return ['error' => "Error en la base de datos: " . $e->getMessage()];
        }
    }
}

