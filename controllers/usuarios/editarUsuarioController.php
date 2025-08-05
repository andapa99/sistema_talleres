<?php
require_once(__DIR__ . '/../../models/usuarios/EditarUsuarioModel.php');

class EditarUsuarioController {
    public static function procesarFormulario($id, $post) {
    $rolID = $post['rolID'];
    $nombre = $post['nombreUsu'];
    $apellido = $post['apellidoUsu'];
    $telefono = $post['telefono'];
    $clave = $post['clave'] ?? '';
    $confirmarClave = $post['confirmar_clave'] ?? '';

    // Validaciones básicas
    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $nombre)) {
        return ['error' => "El nombre solo debe contener letras y espacios."];
    }

    if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $apellido)) {
        return ['error' => "El apellido solo debe contener letras y espacios."];
    }

    // Si se completó el campo contraseña
    if (!empty($clave)) {
        if (strlen($clave) < 6) {
            return ['error' => "La contraseña debe tener al menos 6 caracteres."];
        }
        if ($clave !== $confirmarClave) {
            return ['error' => "Las contraseñas no coinciden."];
        }

        $claveHash = password_hash($clave, PASSWORD_BCRYPT);
        $actualizado = EditarUsuarioModel::actualizarConClave($id, $rolID, $nombre, $apellido, $telefono, $claveHash);
    } else {
        // Sin actualizar contraseña
        $actualizado = EditarUsuarioModel::actualizarUsuario($id, $rolID, $nombre, $apellido, $telefono);
    }

    return $actualizado ? ['exito' => true] : ['error' => "No se pudo actualizar el usuario."];
}

}
