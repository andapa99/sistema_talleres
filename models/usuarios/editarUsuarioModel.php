<?php
require_once(__DIR__ . '/../../config/db.php');

class EditarUsuarioModel
{
  public static function obtenerUsuarioPorID($id){
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM tb_usuario WHERE idUsuario = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }

  public static function actualizarUsuario($id, $rolID, $nombre, $apellido, $telefono){
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tb_usuario SET rolID = ?, nombreUsu = ?, apellidoUsu = ?, telefono = ? WHERE idUsuario = ?");
    return $stmt->execute([$rolID, $nombre, $apellido, $telefono, $id]);
  }

  public static function actualizarConClave($id, $rolID, $nombre, $apellido, $telefono, $claveHash){
    global $pdo;
    $stmt = $pdo->prepare("UPDATE tb_usuario SET rolID = ?, nombreUsu = ?, apellidoUsu = ?, telefono = ?, clave = ? WHERE idUsuario = ?");
    return $stmt->execute([$rolID, $nombre, $apellido, $telefono, $claveHash, $id]);
  }


}
