<?php
require_once(__DIR__ . '/../../config/db.php');

class RegistroEstudianteModel
{
    public static function buscarPorDNI($dni)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM tb_estudiante WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public static function existeDNI($dni)
    {
        global $pdo;
        $stmt = $pdo->prepare("SELECT idEstudiante FROM tb_estudiante WHERE dni = ?");
        $stmt->execute([$dni]);
        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public static function registrarEstudiante($data, $files)
    {
        global $pdo;

        $nombre = trim($data['nombre']);
        $apellido = trim($data['apellido']);
        $telefono = trim($data['telefono']);
        $correo = trim($data['correo']);
        $direccion = trim($data['direccion']);
        $fecha_nac = $data['fechaNac'];
        $dni = $data['dni'];

        // Validaciones
        if (!preg_match('/^\d{8}$/', $dni)) {
            self::redirError("El DNI debe tener exactamente 8 dígitos.");
        }

        if (!empty($telefono) && !preg_match('/^\d{9}$/', $telefono)) {
            self::redirError("El teléfono debe tener exactamente 9 dígitos.");
        }

        if (!empty($correo) && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            self::redirError("Correo electrónico no válido.");
        }

        if (empty($fecha_nac)) {
            self::redirError("Debe ingresar la fecha de nacimiento.");
        }

        if (self::existeDNI($dni)) {
            $_SESSION['mensaje'] = "El estudiante con ese DNI ya está registrado.";
            $_SESSION['icono'] = "warning";
            header("Location: crear.php");
            exit;
        }

        // Manejo de foto
        $foto = '';
        if (!empty($files['file']['name'])) {
            $nombreArchivo = date('YmdHis') . '_' . $files['file']['name'];
            $ext = strtolower(pathinfo($nombreArchivo, PATHINFO_EXTENSION));
            $permitidos = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($ext, $permitidos)) {
                $ruta = __DIR__ . '/../../public/img/fotoEstu/' . $nombreArchivo;
                move_uploaded_file($files['file']['tmp_name'], $ruta);
                $foto = $nombreArchivo;
            }
        }

        // 1. Crear apoderado vacío (sin datos)
        $stmt = $pdo->prepare("INSERT INTO tb_apoderado (apoderado_dni, apoderado_nombre, apoderado_apellido, apoderado_telefono) VALUES (?, ?, ?, ?)");
        $stmt->execute(['', '', '', '']);
        $apoderadoID = $pdo->lastInsertId();



        // Insertar estudiante
        $stmt = $pdo->prepare("INSERT INTO tb_estudiante 
            (nombre, apellido, dni, telefono, correo, direccion, fechaNac, foto, apoderadoID) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $apellido, $dni, $telefono, $correo, $direccion, $fecha_nac, $foto, $apoderadoID]);

        $id = $pdo->lastInsertId();
        $_SESSION['mensaje'] = "Estudiante matriculado";
        $_SESSION['icono'] = "success";
        header("Location: " . APP_URL . "/views/talleres/seleccionar_taller.php?id_estudiante=$id");
        exit;
    }

    private static function redirError($mensaje)
    {
        $_SESSION['mensaje'] = $mensaje;
        $_SESSION['icono'] = "error";
        header("Location: crear.php");
        exit;
    }
}
