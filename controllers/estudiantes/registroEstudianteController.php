<?php
require_once(__DIR__ . '/../../models/estudiantes/RegistroEstudianteModel.php');

class RegistroEstudianteController
{

    public static function procesarFormulario()
    {
        $modo = $_POST['modo'] ?? '';
        $dni = $_POST['dni'] ?? '';

        if ($modo === 'buscar') {
            $estudiante = RegistroEstudianteModel::buscarPorDNI($dni);
            return $estudiante;
        }

        if ($modo === 'registrar') {
            $nombre = trim($_POST['nombre']);
            $apellido = trim($_POST['apellido']);
            $telefono = trim($_POST['telefono']);
            $correo = trim($_POST['correo']);
            $direccion = trim($_POST['direccion']);
            $fechaNac = $_POST['fechaNac'];

            // Convertir a mayúsculas
            $nombre = mb_strtoupper($nombre, 'UTF-8');
            $apellido = mb_strtoupper($apellido, 'UTF-8');

            // Validaciones
            if (!preg_match('/^\d{8}$/', $dni)) {
                self::redirError("El DNI debe tener exactamente 8 dígitos numéricos.");
            }

            if (!empty($telefono) && !preg_match('/^\d{9}$/', $telefono)) {
                self::redirError("El teléfono debe tener exactamente 9 dígitos numéricos.");
            }

            if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                self::redirError("Correo electrónico no válido.");
            }

            if (empty($fechaNac)) {
                self::redirError("Debe ingresar la fecha de nacimiento.");
            }

            if (RegistroEstudianteModel::existeDNI($dni)) {
                self::redirError("El estudiante con ese DNI ya está registrado.", "warning");
            }

            // PASO CLAVE: Sobrescribimos los campos con las versiones en mayúscula
            $data = $_POST;
            $data['nombre'] = $nombre;
            $data['apellido'] = $apellido;

            // Procesar y registrar estudiante
            RegistroEstudianteModel::registrarEstudiante($data, $_FILES);
        }

        if ($modo === 'continuar') {
            $id = $_POST['id_estudiante'];
            header("Location: " . APP_URL . "/views/talleres/seleccionar_taller.php?id_estudiante=$id");
            exit;
        }

        return null;
    }

    private static function redirError($mensaje, $icono = 'error')
    {
        $_SESSION['mensaje'] = $mensaje;
        $_SESSION['icono'] = $icono;
        header("Location: crear.php");
        exit;
    }
}
