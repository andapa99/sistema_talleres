<?php
require_once(__DIR__ . '/../../models/usuarios/crearUsuarioModel.php');
// controllers/usuarios/crearUsuarioController.php
class CrearUsuarioController {
    public static function procesarFormulario($post) {
        $rolID          = $post['rolID'];
        $dni            = $post['dni'];
        $nombreUsu      = trim($post['nombreUsu']);
        $apellidoUsu    = trim($post['apellidoUsu']);
        $clave          = $post['clave'];
        $confirmarClave = $post['confirmar_clave'];

        // Validaciones
        if (!preg_match('/^\d{8}$/', $dni)) {
            return ['error' => "El DNI debe tener 8 dígitos."];
        }

        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $nombreUsu)) {
            return ['error' => "El nombre solo debe contener letras y espacios."];
        }

        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $apellidoUsu)) {
            return ['error' => "El apellido solo debe contener letras y espacios."];
        }

        if (strlen($clave) < 6) {
            return ['error' => "La contraseña debe tener al menos 6 caracteres."];
        }

        if ($clave !== $confirmarClave) {
            return ['error' => "Las contraseñas no coinciden."];
        }

        // Intentar registrar
         $resultado = CrearUsuarioModel::registrar($rolID, $dni, $nombreUsu, $apellidoUsu, $clave);
    if (isset($resultado['exito'])) {
        $_SESSION['mensaje'] = "Usuario creado correctamente";
        $_SESSION['icono'] = "success";
        header('Location: index.php');
        exit;
    }
    return $resultado;
}
    }

